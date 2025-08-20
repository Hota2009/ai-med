<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';

// Ensure user is logged in
requireLogin();

// Get current user data
$user = getCurrentUser();
$medicalHistory = $user['medical_history'] ?? [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $medicalData = [
        'blood_type' => sanitize($_POST['blood_type'] ?? ''),
        'height' => filter_var($_POST['height'] ?? null, FILTER_VALIDATE_FLOAT, 
                             ['options' => ['min_range' => 0, 'default' => 0]]),
        'weight' => filter_var($_POST['weight'] ?? null, FILTER_VALIDATE_FLOAT, 
                             ['options' => ['min_range' => 0, 'default' => 0]]),
        'allergies' => array_map('trim', array_filter(explode("\n", $_POST['allergies'] ?? ''))),
        'medications' => array_map('trim', array_filter(explode("\n", $_POST['medications'] ?? ''))),
        'last_updated' => date('Y-m-d H:i:s')
    ];

    // Update user's medical history
    $user['medical_history'] = array_merge($medicalHistory, $medicalData);
    
    // Save user data
    if (saveUser($user)) {
        setFlash('success', 'تم تحديث السجل الطبي بنجاح');
        redirect($_SERVER['PHP_SELF']);
    } else {
        setFlash('error', 'حدث خطأ أثناء حفظ البيانات');
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>السجل الطبي - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include dirname(dirname(dirname(__FILE__))) . '/includes/navbar.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0"><i class="fas fa-notes-medical me-2"></i> السجل الطبي</h2>
                    <div>
                        <button type="submit" form="medicalForm" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> حفظ التغييرات
                        </button>
                    </div>
                </div>
                
                <?php displayFlash(); ?>
                
                <form id="medicalForm" method="POST" action="">
                    <!-- Personal Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i> المعلومات الشخصية</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="blood_type" class="form-label">فصيلة الدم</label>
                                    <select class="form-select" id="blood_type" name="blood_type">
                                        <option value="">اختر فصيلة الدم</option>
                                        <option value="A+" <?php echo ($medicalHistory['blood_type'] ?? '') === 'A+' ? 'selected' : ''; ?>>A+</option>
                                        <option value="A-" <?php echo ($medicalHistory['blood_type'] ?? '') === 'A-' ? 'selected' : ''; ?>>A-</option>
                                        <option value="B+" <?php echo ($medicalHistory['blood_type'] ?? '') === 'B+' ? 'selected' : ''; ?>>B+</option>
                                        <option value="B-" <?php echo ($medicalHistory['blood_type'] ?? '') === 'B-' ? 'selected' : ''; ?>>B-</option>
                                        <option value="AB+" <?php echo ($medicalHistory['blood_type'] ?? '') === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                                        <option value="AB-" <?php echo ($medicalHistory['blood_type'] ?? '') === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                                        <option value="O+" <?php echo ($medicalHistory['blood_type'] ?? '') === 'O+' ? 'selected' : ''; ?>>O+</option>
                                        <option value="O-" <?php echo ($medicalHistory['blood_type'] ?? '') === 'O-' ? 'selected' : ''; ?>>O-</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="height" class="form-label">الطول (سم)</label>
                                    <input type="number" class="form-control" id="height" name="height" 
                                           value="<?php echo htmlspecialchars($medicalHistory['height'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="weight" class="form-label">الوزن (كجم)</label>
                                    <input type="number" step="0.1" class="form-control" id="weight" name="weight"
                                           value="<?php echo htmlspecialchars($medicalHistory['weight'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Allergies -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-allergies me-2"></i> الحساسية</h5>
                        </div>
                        <div class="card-body">
                            <label for="allergies" class="form-label">الحساسيات المعروفة (اكتب كل حساسية في سطر منفصل)</label>
                            <textarea class="form-control" id="allergies" name="allergies" rows="3"><?php 
                                echo isset($medicalHistory['allergies']) ? htmlspecialchars(implode("\n", $medicalHistory['allergies'])) : ''; 
                            ?></textarea>
                        </div>
                    </div>

                    <!-- Medications -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-pills me-2"></i> الأدوية الحالية</h5>
                        </div>
                        <div class="card-body">
                            <label for="medications" class="form-label">الأدوية التي تتناولها حالياً (اكتب كل دواء في سطر منفصل)</label>
                            <textarea class="form-control" id="medications" name="medications" rows="3"><?php 
                                echo isset($medicalHistory['medications']) ? htmlspecialchars(implode("\n", $medicalHistory['medications'])) : ''; 
                            ?></textarea>
                        </div>
                    </div>
                </form>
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
</body>
</html>