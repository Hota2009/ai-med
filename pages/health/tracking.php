<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';
requireLogin();

$user = getCurrentUser();
$userId = $user['id'];
$today = date('Y-m-d');

// Initialize variables with Egyptian health metrics
$trackingData = [
    'date' => $today,
    'weight' => '',
    'height' => '',
    'bmi' => '',
    'blood_pressure_systolic' => '',
    'blood_pressure_diastolic' => '',
    'blood_sugar_fasting' => '',
    'blood_sugar_postprandial' => '',
    'hba1c' => '',
    'temperature' => '',
    'heart_rate' => '',
    'oxygen_level' => '',
    'sleep_hours' => '',
    'water_intake' => '',
    'steps' => '',
    'mood' => 'good',
    'notes' => '',
    'symptoms' => [],
    'medication_taken' => false,
    'medication_notes' => '',
    'doctor_visit' => false,
    'doctor_notes' => ''
];

// Mood options
$moodOptions = [
    'very_good' => [
        'text' => 'ممتاز',
        'icon' => 'fa-laugh-beam',
        'color' => '#28a745',
        'emoji' => '😊'
    ],
    'good' => [
        'text' => 'جيد',
        'icon' => 'fa-smile',
        'color' => '#20c997',
        'emoji' => '🙂'
    ],
    'neutral' => [
        'text' => 'متوسط',
        'icon' => 'fa-meh',
        'color' => '#ffc107',
        'emoji' => '😐'
    ],
    'bad' => [
        'text' => 'سيء',
        'icon' => 'fa-frown',
        'color' => '#fd7e14',
        'emoji' => '😕'
    ],
    'very_bad' => [
        'text' => 'سيء جداً',
        'icon' => 'fa-sad-tear',
        'color' => '#dc3545',
        'emoji' => '😫'
    ]
];

// Available symptoms
// Common symptoms in Egypt with Arabic translations
$allSymptoms = [
    // Common symptoms
    'fever' => 'ارتفاع درجة الحرارة',
    'cough' => 'سعال',
    'fatigue' => 'إرهاق وضعف عام',
    'headache' => 'صداع',
    'dizziness' => 'دوار ودوخة',
    'nausea' => 'غثيان',
    'vomiting' => 'قيء',
    'diarrhea' => 'إسهال',
    'constipation' => 'إمساك',
    'heartburn' => 'حموضة',
    
    // Common in Egypt
    'heat_exhaustion' => 'إجهاد حراري',
    'dehydration' => 'جفاف',
    'allergies' => 'حساسية',
    'runny_nose' => 'سيلان الأنف',
    'sore_throat' => 'احتقان الحلق',
    'body_ache' => 'آلام في الجسم',
    'chest_pain' => 'ألم في الصدر',
    'shortness_of_breath' => 'ضيق في التنفس',
    'palpitations' => 'خفقان القلب',
    'joint_pain' => 'آلام المفاصل',
    'back_pain' => 'آلام الظهر',
    'abdominal_pain' => 'آلام البطن',
    'indigestion' => 'عسر الهضم',
    'loss_of_appetite' => 'فقدان الشهية',
    'excessive_thirst' => 'عطش شديد',
    'frequent_urination' => 'كثرة التبول',
    'blurred_vision' => 'زغللة في العين',
    'numbness' => 'تنميل في الأطراف',
    'swelling' => 'تورم',
    'rash' => 'طفح جلدي',
    'insomnia' => 'أرق',
    'anxiety' => 'قلق وتوتر'
];

// Create tracking directory if it doesn't exist
$trackingDir = dirname(dirname(dirname(__DIR__))) . "/data/tracking";
if (!file_exists($trackingDir)) {
    mkdir($trackingDir, 0755, true);
}

// Load existing tracking data if available
$trackingFile = $trackingDir . "/{$userId}.json";
$allTrackingData = [];

// Load existing data
if (file_exists($trackingFile)) {
    $jsonData = file_get_contents($trackingFile);
    if (!empty($jsonData)) {
        $allTrackingData = json_decode($jsonData, true) ?: [];
    }
}

// Initialize today's data
$trackingData = [
    'date' => $today,
    'weight' => '',
    'height' => '',
    'bmi' => '',
    'blood_pressure_systolic' => '',
    'blood_pressure_diastolic' => '',
    'blood_sugar_fasting' => '',
    'blood_sugar_postprandial' => '',
    'hba1c' => '',
    'temperature' => '',
    'heart_rate' => '',
    'oxygen_level' => '',
    'sleep_hours' => '',
    'water_intake' => '',
    'steps' => '',
    'mood' => 'good',
    'notes' => '',
    'symptoms' => [],
    'medication_taken' => false,
    'medication_notes' => '',
    'doctor_visit' => false,
    'doctor_notes' => ''
];

// Find today's data if it exists
foreach ($allTrackingData as $data) {
    if (isset($data['date']) && $data['date'] === $today) {
        $trackingData = array_merge($trackingData, $data);
        break;
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $newData = [
        'date' => $today,
        'weight' => filter_input(INPUT_POST, 'weight', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'height' => filter_input(INPUT_POST, 'height', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'bmi' => filter_input(INPUT_POST, 'bmi', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'blood_pressure_systolic' => filter_input(INPUT_POST, 'blood_pressure_systolic', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: '',
        'blood_pressure_diastolic' => filter_input(INPUT_POST, 'blood_pressure_diastolic', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: '',
        'blood_sugar_fasting' => filter_input(INPUT_POST, 'blood_sugar_fasting', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'blood_sugar_postprandial' => filter_input(INPUT_POST, 'blood_sugar_postprandial', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'hba1c' => filter_input(INPUT_POST, 'hba1c', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'temperature' => filter_input(INPUT_POST, 'temperature', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'heart_rate' => filter_input(INPUT_POST, 'heart_rate', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: '',
        'oxygen_level' => filter_input(INPUT_POST, 'oxygen_level', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]) ?: '',
        'sleep_hours' => filter_input(INPUT_POST, 'sleep_hours', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0, 'max_range' => 24]]) ?: '',
        'water_intake' => filter_input(INPUT_POST, 'water_intake', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: '',
        'steps' => filter_input(INPUT_POST, 'steps', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: '',
        'mood' => filter_input(INPUT_POST, 'mood', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'good',
        'notes' => filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '',
        'medication_taken' => isset($_POST['medication_taken']) ? true : false,
        'medication_notes' => filter_input(INPUT_POST, 'medication_notes', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '',
        'doctor_visit' => isset($_POST['doctor_visit']) ? true : false,
        'doctor_notes' => filter_input(INPUT_POST, 'doctor_notes', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '',
        'symptoms' => isset($_POST['symptoms']) && is_array($_POST['symptoms']) ? 
            array_map('sanitize', $_POST['symptoms']) : []
    ];
    
    // Update tracking data
    $trackingData = array_merge($trackingData, $newData);
    
    // Find and update existing entry or add new one
    $found = false;
    foreach ($allTrackingData as &$data) {
        if ($data['date'] === $today) {
            $data = $trackingData;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $allTrackingData[] = $trackingData;
    }
    
    // Sort by date (newest first)
    usort($allTrackingData, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    // Save to file
    file_put_contents($trackingFile, json_encode($allTrackingData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    setFlash('success', 'تم حفظ بياناتك اليومية بنجاح.');
    redirect('tracking.php');
}

// Get data for charts (last 30 days)
$chartData = [
    'dates' => [],
    'weight' => [],
    'blood_pressure_systolic' => [],
    'blood_pressure_diastolic' => [],
    'blood_sugar' => [],
    'heart_rate' => [],
    'sleep_hours' => [],
    'mood' => []
];

$last30Days = array_slice($allTrackingData, 0, 30);
foreach ($last30Days as $data) {
    $chartData['dates'][] = date('d M', strtotime($data['date']));
    $chartData['weight'][] = $data['weight'] ?? null;
    $chartData['blood_pressure_systolic'][] = $data['blood_pressure_systolic'] ?? null;
    $chartData['blood_pressure_diastolic'][] = $data['blood_pressure_diastolic'] ?? null;
    $chartData['blood_sugar'][] = $data['blood_sugar'] ?? null;
    $chartData['heart_rate'][] = $data['heart_rate'] ?? null;
    $chartData['sleep_hours'][] = $data['sleep_hours'] ?? null;
    $chartData['mood'][] = $data['mood'] ?? null;
}

// Keep the original mood options that match the form
// (Remove duplicate mood options definition)
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المتابعة اليومية - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
        // Make the addSymptom function available globally for inline event handlers
        window.addSymptom = function(key, name) {
            const event = new CustomEvent('addSymptom', { 
                detail: { key, name } 
            });
            document.dispatchEvent(event);
        };
        
        // Listen for the custom event
        document.addEventListener('addSymptom', function(e) {
            const { key, name } = e.detail;
            const selectedSymptoms = new Set(JSON.parse(document.getElementById('symptoms').value || '[]'));
            
            if (!selectedSymptoms.has(key)) {
                selectedSymptoms.add(key);
                document.getElementById('symptoms').value = JSON.stringify(Array.from(selectedSymptoms));
                
                // Trigger a custom event to update the UI
                const updateEvent = new CustomEvent('symptomsUpdated', { 
                    detail: { symptoms: Array.from(selectedSymptoms) } 
                });
                document.dispatchEvent(updateEvent);
            }
        });
    </script>
    <style>
        /* Custom styles for tracking page */
        .mood-option {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .mood-option:hover {
            transform: scale(1.1);
        }
        .mood-option input[type="radio"]:checked + .mood-option {
            border-color: var(--bs-primary) !important;
            box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.25);
        }
        .symptom-tag {
            display: inline-flex;
            align-items: center;
            background-color: #e9ecef;
            border-radius: 50rem;
            padding: 0.25rem 0.75rem;
            margin: 0.25rem;
            font-size: 0.875rem;
        }
        .symptom-tag .remove-symptom {
            margin-right: 0.25rem;
            cursor: pointer;
            font-size: 1.25rem;
            line-height: 1;
            color: #6c757d;
        }
        .symptom-tag .remove-symptom:hover {
            color: #dc3545;
        }
        .metric-card {
            border-left: 4px solid var(--bs-primary);
            transition: transform 0.2s;
        }
        .metric-card:hover {
            transform: translateY(-3px);
        }
        .metric-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--bs-primary);
        }
        .metric-label {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 0;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #adb5bd;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6c757d;
        }
        .mood-option {
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
        }
        .mood-option:hover, .mood-option.active {
            background-color: #f8f9fa;
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .mood-option.active {
            border-color: #0d6efd;
        }
        .mood-option i {
            font-size: 2rem;
            margin-bottom: 5px;
        }
        .chart-container {
            position: relative;
            height: 300px;
            margin-bottom: 30px;
        }
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            font-weight: bold;
            border-bottom: 3px solid #0d6efd;
        }
        .symptom-tag {
            display: inline-block;
            background-color: #e9ecef;
            border-radius: 50px;
            padding: 2px 12px;
            margin: 2px;
            font-size: 0.85rem;
        }
        .symptom-tag .remove-symptom {
            cursor: pointer;
            margin-right: 5px;
        }
        .metric-card {
            border-radius: 10px;
            border-left: 4px solid #0d6efd;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .metric-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .metric-card .card-body {
            padding: 1rem;
        }
        .metric-card .metric-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #0d6efd;
        }
        .metric-card .metric-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0;
        }
        .btn-add-symptom {
            border: 1px dashed #dee2e6;
            background-color: #f8f9fa;
            color: #6c757d;
        }
        .btn-add-symptom:hover {
            background-color: #e9ecef;
            color: #0d6efd;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <?php include dirname(dirname(dirname(__FILE__))) . '/includes/navbar.php'; ?>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-chart-line text-primary me-2"></i> المتابعة اليومية
            </h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="showHistoryBtn">
                        <i class="fas fa-history me-1"></i> السجل السابق
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="document.getElementById('trackingForm').submit()">
                        <i class="fas fa-save me-1"></i> حفظ البيانات
                    </button>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    
        <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>تتبع الصحة اليومي</h5>
                    <span class="badge bg-white text-primary">
                        <i class="far fa-calendar-alt me-1"></i> 
                        <?php echo date('Y/m/d'); ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="display-4 fw-bold text-primary">
                            <?php echo date('d'); ?>
                        </div>
                        <div class="text-muted">
                            <?php echo date('F Y'); ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Vital Signs -->
                        <div class="col-md-6 mb-3">
                            <h5 class="mb-3"><i class="fas fa-heartbeat text-danger me-2"></i> العلامات الحيوية</h5>
                            
                            <form id="trackingForm" method="post" class="needs-validation" novalidate>
                                <div class="row g-3">
                                    <!-- Basic Measurements -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="weight" class="form-label">الوزن <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" step="0.1" class="form-control" id="weight" name="weight" 
                                                       value="<?php echo htmlspecialchars($trackingData['weight']); ?>" required
                                                       placeholder="مثال: 75.5">
                                                <span class="input-group-text">كجم</span>
                                            </div>
                                            <div class="form-text small">الوزن بالكيلوجرام</div>
                                            <div class="invalid-feedback">
                                                الرجاء إدخال الوزن
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="height" class="form-label">الطول</label>
                                            <div class="input-group">
                                                <input type="number" step="0.1" class="form-control" id="height" name="height" 
                                                       value="<?php echo htmlspecialchars($trackingData['height']); ?>"
                                                       placeholder="مثال: 170">
                                                <span class="input-group-text">سم</span>
                                            </div>
                                            <div class="form-text small">الطول بالسنتيمتر</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">مؤشر كتلة الجسم</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="bmi" readonly>
                                                <span class="input-group-text">كجم/م²</span>
                                            </div>
                                            <div id="bmiCategory" class="form-text small">سيتم الحساب تلقائياً</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Blood Pressure -->
                                    <div class="col-md-6">
                                        <div class="card bg-light mb-3">
                                            <div class="card-header bg-light">
                                                <i class="fas fa-heartbeat text-danger me-2"></i> ضغط الدم
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <label for="blood_pressure_systolic" class="form-label small">الانقباضي (العلوي)</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" class="form-control form-control-sm" id="blood_pressure_systolic" 
                                                                   name="blood_pressure_systolic" 
                                                                   value="<?php echo htmlspecialchars($trackingData['blood_pressure_systolic'] ?? ''); ?>"
                                                                   placeholder="120" min="0">
                                                            <span class="input-group-text">مم زئبق</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="blood_sugar" class="form-label">سكر الدم</label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.1" class="form-control" id="blood_sugar" name="blood_sugar" 
                                                               value="<?php echo htmlspecialchars($trackingData['blood_sugar'] ?? ''); ?>" min="0">
                                                        <span class="input-group-text">ملجم/ديسيلتر</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="temperature" class="form-label">درجة الحرارة</label>
                                                            <div class="input-group">
                                                                <input type="number" step="0.1" class="form-control" id="temperature" 
                                                                       name="temperature" 
                                                                       value="<?php echo htmlspecialchars($trackingData['temperature'] ?? ''); ?>" min="0">
                                                                <span class="input-group-text">°م</span>
                                                            </div>
                                                        <label for="heart_rate" class="form-label">معدل ضربات القلب</label>
                                                        <div class="input-group">
                                                            <input type="number" class="form-control" id="heart_rate" 
                                                                   name="heart_rate" 
                                                                   value="<?php echo htmlspecialchars($trackingData['heart_rate']); ?>" min="0">
                                                            <span class="input-group-text">/دقيقة</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Mood & Sleep -->
                                        <div class="col-md-6 mb-3">
                                            <h5 class="mb-3"><i class="fas fa-moon text-primary me-2"></i> النوم والمزاج</h5>
                                            
                                            <div class="mb-4">
                                                <label class="form-label d-block">مزاجي اليوم</label>
                                                <div class="d-flex justify-content-between">
                                                    <?php foreach ($moodOptions as $key => $option): ?>
                                                        <div class="mood-option text-center <?php echo ($trackingData['mood'] === $key) ? 'active' : ''; ?>" 
                                                             data-mood="<?php echo $key; ?>">
                                                            <i class="fas <?php echo $option['icon']; ?> mb-1" 
                                                               style="color: <?php echo $option['color']; ?>;"></i>
                                                            <div class="small"><?php echo $option['text']; ?></div>
                                                            <input type="radio" name="mood" value="<?php echo $key; ?>" 
                                                                   <?php echo ($trackingData['mood'] === $key) ? 'checked' : ''; ?> 
                                                                   style="display: none;">
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="sleep_hours" class="form-label">ساعات النوم الليلة الماضية</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="sleep_hours" 
                                                           name="sleep_hours" 
                                                           value="<?php echo htmlspecialchars($trackingData['sleep_hours'] ?? ''); ?>"
                                                           min="0" max="24" step="0.5" placeholder="عدد الساعات">
                                                    <span class="input-group-text">ساعة</span>
                                                </div>
                                            </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="medication_taken" 
                                                       name="medication_taken" value="1" 
                                                       <?php echo ($trackingData['medication_taken'] ?? false) ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="medication_taken">
                                                    تناولت الأدوية الموصوفة اليوم
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">الأعراض (اختر الأعراض التي تشعر بها)</label>
                                            <div id="symptomsContainer" class="mb-2">
                                                <?php 
                                                if (!empty($trackingData['symptoms'])) {
                                                    foreach ($trackingData['symptoms'] as $symptom) {
                                                        if (isset($allSymptoms[$symptom])) {
                                                            echo '<span class="badge bg-primary me-2 mb-2">';
                                                            echo htmlspecialchars($allSymptoms[$symptom]);
                                                            echo '<input type="hidden" name="symptoms[]" value="' . htmlspecialchars($symptom) . '">';
                                                            echo '<span class="remove-symptom" style="cursor: pointer; margin-right: 5px;">&times;</span>';
                                                            echo '</span>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#symptomsModal">
                                                <i class="fas fa-plus me-1"></i> إضافة عرض
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="notes" class="form-label">ملاحظات إضافية</label>
                                        <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($trackingData['notes']); ?></textarea>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i> حفظ البيانات
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Progress Tab -->
                            <div class="tab-pane fade" id="progress" role="tabpanel" aria-labelledby="progress-tab">
                                <ul class="nav nav-pills mb-3" id="progressTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="weight-tab" data-bs-toggle="pill" data-bs-target="#weight-chart" type="button">
                                            <i class="fas fa-weight-scale me-1"></i> الوزن
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pressure-tab" data-bs-toggle="pill" data-bs-target="#pressure-chart" type="button">
                                            <i class="fas fa-heart-pulse me-1"></i> ضغط الدم
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="sugar-tab" data-bs-toggle="pill" data-bs-target="#sugar-chart" type="button">
                                            <i class="fas fa-syringe me-1"></i> سكر الدم
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="sleep-tab" data-bs-toggle="pill" data-bs-target="#sleep-chart" type="button">
                                            <i class="fas fa-moon me-1"></i> النوم
                                        </button>
                                    </li>
                                </ul>
                                
                                <div class="tab-content" id="progressTabsContent">
                                    <div class="tab-pane fade show active" id="weight-chart" role="tabpanel">
                                        <div class="chart-container">
                                            <canvas id="weightChart"></canvas>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pressure-chart" role="tabpanel">
                                        <div class="chart-container">
                                            <canvas id="pressureChart"></canvas>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="sugar-chart" role="tabpanel">
                                        <div class="chart-container">
                                            <canvas id="sugarChart"></canvas>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="sleep-chart" role="tabpanel">
                                        <div class="chart-container">
                                            <canvas id="sleepChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Symptoms Modal -->
            <div class="modal fade" id="symptomsModal" tabindex="-1" aria-labelledby="symptomsModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="symptomsModalLabel">إضافة أعراض</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <input type="text" id="symptomSearch" class="form-control" placeholder="ابحث عن عرض...">
                            </div>
                            <div class="symptoms-list" style="max-height: 300px; overflow-y: auto;">
                                <?php foreach (array_chunk($allSymptoms, 3, true) as $symptomChunk): ?>
                                    <div class="row mb-2">
                                        <?php foreach ($symptomChunk as $key => $symptom): ?>
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input symptom-checkbox" type="checkbox" 
                                                           value="<?php echo htmlspecialchars($key); ?>" 
                                                           id="symptom_<?php echo htmlspecialchars($key); ?>"
                                                           <?php echo (in_array($key, $trackingData['symptoms'] ?? [])) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="symptom_<?php echo htmlspecialchars($key); ?>">
                                                        <?php echo htmlspecialchars($symptom); ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                            <button type="button" class="btn btn-primary" id="saveSymptoms">حفظ الأعراض</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- JavaScript for Symptoms and Mood -->
            <script>
            // Simple mood selection handler
            function setupMoodSelection() {
                // Get all mood options
                const moods = document.querySelectorAll('.mood-option');
                
                // Add click handler to each mood option
                moods.forEach(mood => {
                    // Make it look clickable
                    mood.style.cursor = 'pointer';
                    mood.style.padding = '5px';
                    mood.style.border = '2px solid #ddd';
                    mood.style.borderRadius = '5px';
                    mood.style.margin = '2px';
                    
                    // Add click event
                    mood.onclick = function() {
                        // Remove border from all moods
                        moods.forEach(m => {
                            m.style.border = '2px solid #ddd';
                        });
                        
                        // Add border to clicked mood
                        this.style.border = '2px solid blue';
                        
                        // Find and check the radio input
                        const radio = this.querySelector('input[type="radio"]');
                        if (radio) {
                            radio.checked = true;
                            console.log('Selected mood:', radio.value);
                        }
                    };
                    
                    // Initialize selected mood
                    const radio = mood.querySelector('input[type="radio"]');
                    if (radio && radio.checked) {
                        mood.style.border = '2px solid blue';
                    }
                });
            }

            // Symptoms management
            function setupSymptoms() {
                const symptomsContainer = document.getElementById('symptomsContainer');
                const symptomSearch = document.getElementById('symptomSearch');
                const symptomCheckboxes = document.querySelectorAll('.symptom-checkbox');
                
                // Search functionality
                if (symptomSearch) {
                    symptomSearch.addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase();
                        document.querySelectorAll('.symptoms-list .form-check').forEach(item => {
                            const text = item.textContent.toLowerCase();
                            item.style.display = text.includes(searchTerm) ? 'block' : 'none';
                        });
                    });
                }
                
                // Save symptoms
                const saveSymptomsBtn = document.getElementById('saveSymptoms');
                if (saveSymptomsBtn) {
                    saveSymptomsBtn.addEventListener('click', function() {
                        const selectedSymptoms = [];
                        symptomCheckboxes.forEach(checkbox => {
                            if (checkbox.checked) {
                                selectedSymptoms.push({
                                    id: checkbox.value,
                                    name: checkbox.nextElementSibling.textContent.trim()
                                });
                            }
                        });
                        
                        // Update symptoms display
                        symptomsContainer.innerHTML = '';
                        selectedSymptoms.forEach(symptom => {
                            const symptomTag = document.createElement('span');
                            symptomTag.className = 'badge bg-primary me-2 mb-2';
                            symptomTag.innerHTML = `
                                ${symptom.name}
                                <input type="hidden" name="symptoms[]" value="${symptom.id}">
                                <span class="remove-symptom" style="cursor: pointer; margin-right: 5px;">&times;</span>
                            `;
                            symptomsContainer.appendChild(symptomTag);
                        });
                        
                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('symptomsModal'));
                        if (modal) modal.hide();
                    });
                }
                
                // Remove symptom
                symptomsContainer.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-symptom')) {
                        e.target.closest('.badge').remove();
                    }
                });
            }
            
            // Debug function
            function logDebug(message, data = '') {
                console.log('[DEBUG] ' + message, data);
            }
            
            // Initialize when DOM is ready
            function initializePage() {
                console.log('Initializing tracking page...');
                setupMoodSelection();
                setupSymptoms();
                setupHistoryButton();
                
                // Set default mood to 'good' if not set
                if (!document.querySelector('.mood-option.active')) {
                    const defaultMood = document.querySelector('.mood-option[data-mood="good"]');
                    if (defaultMood) {
                        defaultMood.classList.add('active');
                        const moodInput = document.getElementById('mood');
                        if (moodInput) moodInput.value = 'good';
                    }
                }
            }

            // Run when DOM is loaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializePage);
            } else {
                initializePage();
            }
            
            // Setup history button functionality
            function setupHistoryButton() {
                const historyBtn = document.getElementById('showHistoryBtn');
                if (!historyBtn) {
                    console.error('History button not found!');
                    return;
                }
                
                console.log('Setting up history button');
                
                // Remove any existing click handlers to prevent duplicates
                const newBtn = historyBtn.cloneNode(true);
                historyBtn.parentNode.replaceChild(newBtn, historyBtn);
                
                // Add new click handler
                newBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('History button clicked');
                    
                    // Show loading
                    const tbody = document.getElementById('historyTableBody');
                    if (tbody) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">جاري التحميل...</span></div></td></tr>';
                    }
                    
                    // Show modal
                    const historyModal = new bootstrap.Modal(document.getElementById('historyModal'));
                    historyModal.show();
                    
                    // Load history data
                    loadHistoryData();
                });
                
                console.log('History button setup complete');
            }
            
            // Handle history button click
            function handleHistoryButtonClick(e) {
                e.preventDefault();
                console.log('History button clicked');
                
                // Show loading
                const tbody = document.getElementById('historyTableBody');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">جاري التحميل...</span></div></td></tr>';
                }
                
                // Show modal
                const historyModal = new bootstrap.Modal(document.getElementById('historyModal'));
                historyModal.show();
                
                // Load history data
                loadHistoryData();
            }
            
            // Load history data via AJAX
            function loadHistoryData() {
                logDebug('Loading history data...');
                
                fetch('get_history.php')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        logDebug('History data loaded:', data);
                        updateHistoryTable(data);
                    })
                    .catch(error => {
                        console.error('Error loading history:', error);
                        const tbody = document.getElementById('historyTableBody');
                        if (tbody) {
                            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">حدث خطأ أثناء تحميل السجل. الرجاء المحاولة مرة أخرى.</td></tr>';
                        }
                    });
            }
            
            // Update history table with data
            function updateHistoryTable(data) {
                const tbody = document.getElementById('historyTableBody');
                if (!tbody) return;
                
                tbody.innerHTML = '';
                
                if (!data || data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center">لا توجد سجلات سابقة</td></tr>';
                    return;
                }
                
                data.forEach(record => {
                    const date = new Date(record.date);
                    const formattedDate = date.toLocaleDateString('ar-EG');
                    const bloodPressure = record.blood_pressure_systolic && record.blood_pressure_diastolic 
                        ? `${record.blood_pressure_systolic}/${record.blood_pressure_diastolic}` 
                        : 'N/A';
                    
                    const moodOption = {
                        'very_good': '😊 ممتاز',
                        'good': '🙂 جيد',
                        'neutral': '😐 متوسط',
                        'bad': '😟 سيء',
                        'very_bad': '😣 سيء جداً'
                    }[record.mood] || 'غير محدد';
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${formattedDate}</td>
                        <td>${record.weight || 'N/A'} كجم</td>
                        <td>${bloodPressure}</td>
                        <td>${record.blood_sugar || 'N/A'}</td>
                        <td>${record.heart_rate || 'N/A'}</td>
                        <td>${moodOption}</td>
                        <td>
                            <button class="btn btn-sm btn-info view-record" data-date="${record.date}">
                                <i class="fas fa-eye"></i> عرض
                            </button>
                        </td>
                    `;
                    
                    tbody.appendChild(row);
                });
                
                // Add click handlers for view buttons
                document.querySelectorAll('.view-record').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const recordDate = this.getAttribute('data-date');
                        viewRecordDetails(recordDate);
                    });
                });
            }
            </div>
            
            <!-- History Modal -->
            <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="historyModalLabel"><i class="fas fa-history me-2"></i>السجل السابق</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="historyTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>التاريخ</th>
                                            <th>الوزن</th>
                                            <th>ضغط الدم</th>
                                            <th>السكر</th>
                                            <th>النبض</th>
                                            <th>الحالة</th>
                                            <th>خيارات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historyTableBody">
                                        <!-- History data will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- View Record Modal -->
            <div class="modal fade" id="viewRecordModal" tabindex="-1" aria-labelledby="viewRecordModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="viewRecordModalLabel">تفاصيل السجل</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="recordDetails">
                            <!-- Record details will be loaded here -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- jQuery (required for AJAX) -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            
            <!-- Bootstrap Bundle with Popper -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            
            <!-- Font Awesome -->
            <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
            
            <!-- Custom JavaScript for Mood Selection and History -->
            <script>
            $(document).ready(function() {
                // Mood Selection Functionality
                $('.mood-option').on('click', function() {
                    console.log('Mood option clicked:', $(this).data('mood'));
                    
                    // Remove active class from all mood options
                    $('.mood-option').removeClass('active').css('border', '2px solid transparent');
                    
                    // Add active class to clicked option
                    $(this).addClass('active').css('border', '2px solid #0d6efd');
                    
                    // Check the radio button
                    $(this).find('input[type="radio"]').prop('checked', true);
                    
                    console.log('Mood selected:', $(this).data('mood'));
                });
                
                // History Button Functionality
                $('#showHistoryBtn').on('click', function() {
                    console.log('History button clicked');
                    
                    // Show loading state
                    $(this).html('<i class="fas fa-spinner fa-spin me-1"></i> جاري التحميل...');
                    $(this).prop('disabled', true);
                    
                    // Make AJAX request to get history data
                    $.ajax({
                        url: 'get_history.php',
                        method: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('History data received:', data);
                            updateHistoryTable(data);
                            $('#historyModal').modal('show');
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading history:', error);
                            alert('حدث خطأ في تحميل السجل السابق');
                        },
                        complete: function() {
                            // Reset button state
                            $('#showHistoryBtn').html('<i class="fas fa-history me-1"></i> السجل السابق');
                            $('#showHistoryBtn').prop('disabled', false);
                        }
                    });
                });
                
                // Function to update history table
                function updateHistoryTable(data) {
                    const tbody = $('#historyTableBody');
                    tbody.empty();
                    
                    if (!data || data.length === 0) {
                        tbody.append('<tr><td colspan="5" class="text-center">لا توجد بيانات سابقة</td></tr>');
                        return;
                    }
                    
                    data.forEach(function(record) {
                        const row = `
                            <tr>
                                <td>${record.date || '-'}</td>
                                <td>${record.weight || '-'} كجم</td>
                                <td>${record.blood_pressure_systolic || '-'}/${record.blood_pressure_diastolic || '-'}</td>
                                <td>${getMoodText(record.mood)}</td>
                                <td>
                                    <button class="btn btn-sm btn-info view-record" data-date="${record.date}">
                                        <i class="fas fa-eye"></i> عرض
                                    </button>
                                </td>
                            </tr>
                        `;
                        tbody.append(row);
                    });
                }
                
                // Function to get mood text in Arabic
                function getMoodText(mood) {
                    const moodTexts = {
                        'very_good': 'ممتاز',
                        'good': 'جيد',
                        'neutral': 'متوسط',
                        'bad': 'سيء',
                        'very_bad': 'سيء جداً'
                    };
                    return moodTexts[mood] || mood || '-';
                }
                
                // View record details
                $(document).on('click', '.view-record', function() {
                    const date = $(this).data('date');
                    console.log('Viewing record for date:', date);
                    
                    // Load record details via AJAX
                    $.ajax({
                        url: 'get_record.php',
                        method: 'GET',
                        data: { date: date },
                        dataType: 'json',
                        success: function(record) {
                            if (record) {
                                displayRecordDetails(record);
                                $('#viewRecordModal').modal('show');
                            } else {
                                alert('لم يتم العثور على بيانات لهذا التاريخ');
                            }
                        },
                        error: function() {
                            alert('حدث خطأ في تحميل تفاصيل السجل');
                        }
                    });
                });
                
                // Function to display record details
                function displayRecordDetails(record) {
                    const details = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>المعلومات الأساسية</h6>
                                <p><strong>التاريخ:</strong> ${record.date || '-'}</p>
                                <p><strong>الوزن:</strong> ${record.weight || '-'} كجم</p>
                                <p><strong>الطول:</strong> ${record.height || '-'} سم</p>
                                <p><strong>مؤشر كتلة الجسم:</strong> ${record.bmi || '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>العلامات الحيوية</h6>
                                <p><strong>ضغط الدم:</strong> ${record.blood_pressure_systolic || '-'}/${record.blood_pressure_diastolic || '-'}</p>
                                <p><strong>معدل ضربات القلب:</strong> ${record.heart_rate || '-'} نبضة/دقيقة</p>
                                <p><strong>درجة الحرارة:</strong> ${record.temperature || '-'}°م</p>
                                <p><strong>مستوى الأكسجين:</strong> ${record.oxygen_level || '-'}%</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <h6>المزاج والنوم</h6>
                                <p><strong>المزاج:</strong> ${getMoodText(record.mood)}</p>
                                <p><strong>ساعات النوم:</strong> ${record.sleep_hours || '-'} ساعة</p>
                            </div>
                        </div>
                        ${record.notes ? `<div class="row"><div class="col-12"><h6>الملاحظات</h6><p>${record.notes}</p></div></div>` : ''}
                    `;
                    $('#recordDetails').html(details);
                }
                
                console.log('JavaScript initialized successfully');
            });
            </script>

        </div>
    </div>
</div>

</body>
</html>