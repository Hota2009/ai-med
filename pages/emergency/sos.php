<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';
requireLogin();

$user = getCurrentUser();
$medicalHistory = $user['medical_history'] ?? [];
$emergencyContacts = $user['emergency_contacts'] ?? [];

// Default emergency numbers - Egypt
$defaultEmergencyNumbers = [
    'الإسعاف' => '123',
    'الشرطة' => '122',
    'الإطفاء' => '180',
    'الدفاع المدني' => '180',
    'الطوارئ الموحد' => '112',
    'النجدة' => '122'
];

// Process SOS request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would send notifications to emergency contacts
    // and emergency services with the user's location and medical information
    
    // For demo purposes, we'll just log the request
    $logMessage = date('Y-m-d H:i:s') . " - SOS Request from " . $user['email'] . "\n";
    $logMessage .= "Location: " . ($_POST['latitude'] ?? 'Unknown') . ", " . ($_POST['longitude'] ?? 'Unknown') . "\n";
    $logMessage .= "Medical Info: " . json_encode($medicalHistory, JSON_UNESCAPED_UNICODE) . "\n\n";
    
    file_put_contents(dirname(dirname(dirname(__DIR__))) . '/logs/sos_requests.log', $logMessage, FILE_APPEND);
    
    setFlash('success', 'تم إرسال طلب المساعدة بنجاح. سيتم إبلاغ جهات الاتصال الطارئة.');
    redirect('sos.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب مساعدة طارئة - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <style>
        .sos-btn {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            font-size: 24px;
            font-weight: bold;
            border: none;
            box-shadow: 0 0 20px rgba(220, 53, 69, 0.5);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            animation: pulse 2s infinite;
        }
        
        .sos-btn:active {
            transform: scale(0.95);
        }
        
        .sos-btn:focus {
            outline: none;
            box-shadow: 0 0 30px rgba(220, 53, 69, 0.8);
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(220, 53, 69, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }
        
        .emergency-card {
            transition: transform 0.2s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .emergency-card:hover {
            transform: translateY(-5px);
        }
        
        .location-info {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .medical-info {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }
        
        .medical-info h5 {
            color: #0d6efd;
            margin-bottom: 15px;
        }
        
        .medical-info p {
            margin-bottom: 5px;
        }
        
        .medical-info .label {
            font-weight: bold;
            color: #495057;
        }
    </style>
</head>
<body>
    <?php include dirname(dirname(dirname(__FILE__))) . '/includes/navbar.php'; ?>

    <div class="container py-5">
        <?php displayFlash(); ?>
        
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-danger">
                <i class="fas fa-exclamation-triangle me-2"></i> طلب مساعدة طارئة
            </h1>
            <p class="lead text-muted">استخدم هذا النموذج في حالة الطوارئ فقط</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-4
                        <form id="sosForm" method="POST" action="">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            
                            <button type="button" id="sosButton" class="sos-btn btn btn-danger mb-4">
                                <i class="fas fa-exclamation-triangle fa-3x mb-2 d-block"></i>
                                اضغط للطوارئ
                            </button>
                            
                            <div class="alert alert-warning" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                سيتم إرسال موقعك الحالي وبياناتك الطبية إلى جهات الاتصال الطارئة
                            </div>
                            
                            <div id="locationInfo" class="location-info mb-4" style="display: none;">
                                <h5 class="text-center mb-3">
                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i> موقعك الحالي
                                </h5>
                                <div class="text-center">
                                    <p id="locationText" class="mb-2">جاري تحديد الموقع...</p>
                                    <p id="locationAccuracy" class="text-muted small"></p>
                                </div>
                            </div>
                            
                            <div class="medical-info mb-4">
                                <h5 class="text-center">
                                    <i class="fas fa-notes-medical me-2 text-primary"></i> معلوماتك الطبية
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <span class="label">فصيلة الدم:</span>
                                            <span id="bloodType"><?php echo !empty($medicalHistory['blood_type']) ? htmlspecialchars($medicalHistory['blood_type']) : 'غير معروفة'; ?></span>
                                        </p>
                                        <p class="mb-2">
                                            <span class="label">الأدوية الحالية:</span>
                                            <span id="medications">
                                                <?php 
                                                if (!empty($medicalHistory['medications']) && is_array($medicalHistory['medications'])) {
                                                    echo htmlspecialchars(implode('، ', $medicalHistory['medications']));
                                                } else {
                                                    echo 'لا توجد أدوية مسجلة';
                                                }
                                                ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <span class="label">الحساسية:</span>
                                            <span id="allergies">
                                                <?php 
                                                if (!empty($medicalHistory['allergies']) && is_array($medicalHistory['allergies'])) {
                                                    echo htmlspecialchars(implode('، ', $medicalHistory['allergies']));
                                                } else {
                                                    echo 'لا توجد حساسيات معروفة';
                                                }
                                                ?>
                                            </span>
                                        </p>
                                        <p class="mb-0">
                                            <span class="label">ملاحظات طبية:</span>
                                            <span id="medicalNotes">
                                                <?php echo !empty($medicalHistory['notes']) ? htmlspecialchars($medicalHistory['notes']) : 'لا توجد ملاحظات إضافية'; ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <button type="submit" id="confirmSOS" class="btn btn-danger btn-lg px-5" disabled>
                                    <i class="fas fa-paper-plane me-2"></i> تأكيد إرسال طلب المساعدة
                                </button>
                                <a href="<?php echo SITE_URL; ?>" class="btn btn-outline-secondary btn-lg me-2">
                                    <i class="fas fa-times me-1"></i> إلغاء
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-phone-alt text-danger me-2"></i> أرقام الطوارئ
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php foreach ($defaultEmergencyNumbers as $name => $number): ?>
                            <div class="col-6 col-md-4">
                                <a href="tel:<?php echo $number; ?>" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-phone-alt me-1"></i> <?php echo $name; ?> (<?php echo $number; ?>)
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0 text-muted">
                &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sosButton = document.getElementById('sosButton');
        const confirmButton = document.getElementById('confirmSOS');
        const locationInfo = document.getElementById('locationInfo');
        const locationText = document.getElementById('locationText');
        const locationAccuracy = document.getElementById('locationAccuracy');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        let locationRetrieved = false;
        
        // Get user's location when SOS button is clicked
        sosButton.addEventListener('click', function() {
            if (navigator.geolocation) {
                sosButton.disabled = true;
                sosButton.innerHTML = '<i class="fas fa-spinner fa-spin fa-3x mb-2 d-block"></i> جاري تحديد الموقع...';
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        // Success callback
                        const latitude = position.coords.latitude;
                        const longitude = position.coords.longitude;
                        const accuracy = position.coords.accuracy;
                        
                        // Update form fields
                        latitudeInput.value = latitude;
                        longitudeInput.value = longitude;
                        
                        // Display location info
                        locationText.textContent = `${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;
                        locationAccuracy.textContent = `دقة الموقع: ${Math.round(accuracy)} متر`;
                        locationInfo.style.display = 'block';
                        
                        // Enable confirm button
                        confirmButton.disabled = false;
                        locationRetrieved = true;
                        
                        // Update button
                        sosButton.innerHTML = '<i class="fas fa-check-circle fa-3x mb-2 d-block"></i> تم تحديد الموقع';
                        sosButton.classList.remove('btn-danger');
                        sosButton.classList.add('btn-success');
                        
                        // Scroll to confirm button
                        confirmButton.scrollIntoView({ behavior: 'smooth' });
                        
                        // Get address from coordinates (reverse geocoding)
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}&accept-language=ar`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.display_name) {
                                    locationText.textContent = data.display_name;
                                }
                            })
                            .catch(error => console.error('Error getting address:', error));
                    },
                    function(error) {
                        // Error callback
                        console.error('Error getting location:', error);
                        locationText.textContent = 'فشل في تحديد الموقع. يرجى المحاولة مرة أخرى.';
                        locationInfo.style.display = 'block';
                        sosButton.innerHTML = '<i class="fas fa-exclamation-triangle fa-3x mb-2 d-block"></i> فشل في تحديد الموقع';
                        sosButton.disabled = false;
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                alert('متصفحك لا يدعم خاصية تحديد الموقع. يرجى استخدام متصفح حديث.');
            }
        });
        
        // Confirm SOS
        document.getElementById('sosForm').addEventListener('submit', function(e) {
            if (!locationRetrieved) {
                e.preventDefault();
                alert('الرجاء تحديد الموقع أولاً');
                return false;
            }
            
            if (confirm('هل أنت متأكد من طلب المساعدة الطارئة؟ سيتم إخطار جهات الاتصال الخاصة بك.')) {
                // Show loading state
                confirmButton.disabled = true;
                confirmButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> جاري الإرسال...';
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        });
    });
    </script>
</body>
</html>
