<?php
require_once 'config/config.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . '/pages/auth/login.php');
}

// Get current user data
$user = getCurrentUser();
$medicalHistory = $user['medical_history'] ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Dashboard Section -->
    <section class="hero-section" style="padding: 3rem 0;">
        <div class="hero-content">
            <div class="container">
                <?php displayFlash(); ?>
                
                <div class="text-center fade-in-up">
                    <div class="floating-animation">
                        <i class="fas fa-user-circle" style="font-size: 3rem; margin-bottom: 1rem; color: rgba(255,255,255,0.9);"></i>
                    </div>
                    <h1 class="display-5 mb-3 fw-bold">مرحباً بك، <?php echo htmlspecialchars($user['name']); ?></h1>
                    <p class="lead mb-4" style="color: rgba(255,255,255,0.8);">لوحة التحكم الشخصية لإدارة صحتك</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="<?php echo SITE_URL; ?>" class="btn btn-glass">
                            <i class="fas fa-home me-1"></i> الصفحة الرئيسية
                        </a>
                        <a href="<?php echo SITE_URL; ?>/pages/health/tracking.php" class="btn btn-glass">
                            <i class="fas fa-chart-line me-1"></i> المتابعة اليومية
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container my-5">

        <!-- Quick Stats -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6 slide-in-left">
                <div class="card border-0 h-100 hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #4361ee, #3a56d4); width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h6 class="text-muted mb-2">آخر تحديث طبي</h6>
                        <h4 class="gradient-text fw-bold">
                            <?php 
                            if (!empty($medicalHistory['last_updated'])) {
                                echo date('Y/m/d', strtotime($medicalHistory['last_updated']));
                            } else {
                                echo 'غير متوفر';
                            }
                            ?>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="card border-0 h-100 hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-tint"></i>
                        </div>
                        <h6 class="text-muted mb-2">فصيلة الدم</h6>
                        <h4 class="gradient-text fw-bold">
                            <?php echo !empty($medicalHistory['blood_type']) ? htmlspecialchars($medicalHistory['blood_type']) : 'غير معروفة'; ?>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 slide-in-right">
                <div class="card border-0 h-100 hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #26de81, #20bf6b); width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h6 class="text-muted mb-2">حالة الحساب</h6>
                        <h4 class="mb-0">
                            <span class="badge" style="background: linear-gradient(135deg, #26de81, #20bf6b); color: white; padding: 0.5rem 1rem; border-radius: 50px;">نشط</span>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="card border-0 h-100 hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #f093fb, #f5576c); width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h6 class="text-muted mb-2">الحالة الصحية</h6>
                        <h4 class="mb-0">
                            <span class="badge" style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white; padding: 0.5rem 1rem; border-radius: 50px;">جيدة</span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6 slide-in-left">
                <a href="<?php echo SITE_URL; ?>/pages/user/medical-history.php" class="text-decoration-none">
                    <div class="card border-0 h-100 hover-effect">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto mb-3">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                            <h5 class="fw-bold mb-3">السجل الطبي</h5>
                            <p class="text-muted mb-3">عرض وتعديل معلوماتك الطبية والتاريخ الصحي</p>
                            <div class="mt-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">مهم</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-up">
                <a href="<?php echo SITE_URL; ?>/pages/emergency/guide.php" class="text-decoration-none">
                    <div class="card border-0 h-100 hover-effect">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24);">
                                <i class="fas fa-first-aid"></i>
                            </div>
                            <h5 class="fw-bold mb-3">دليل الإسعافات الأولية</h5>
                            <p class="text-muted mb-3">تعلم كيفية التعامل مع الحالات الطارئة</p>
                            <div class="mt-3">
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">طوارئ</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 slide-in-right">
                <a href="<?php echo SITE_URL; ?>/pages/emergency/sos.php" class="text-decoration-none">
                    <div class="card border-0 h-100 hover-effect">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #ff4757, #c44569);">
                                <i class="fas fa-ambulance"></i>
                            </div>
                            <h5 class="fw-bold mb-3">طلب مساعدة طارئة</h5>
                            <p class="text-muted mb-3">اتصل بالطوارئ أو أرسل موقعك فوراً</p>
                            <div class="mt-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">عاجل</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Additional Services -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo SITE_URL; ?>/pages/health/tracking.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-chart-line fa-2x text-primary mb-3"></i>
                            <h6 class="fw-bold">المتابعة اليومية</h6>
                            <small class="text-muted">تتبع صحتك</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo SITE_URL; ?>/pages/services/chat.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-comment-medical fa-2x text-success mb-3"></i>
                            <h6 class="fw-bold">المساعد الصحي</h6>
                            <small class="text-muted">استشارة ذكية</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo SITE_URL; ?>/pages/services/nearby.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-map-marker-alt fa-2x text-info mb-3"></i>
                            <h6 class="fw-bold">الخدمات القريبة</h6>
                            <small class="text-muted">مستشفيات وصيدليات</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo SITE_URL; ?>/pages/user/profile.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-user-cog fa-2x text-warning mb-3"></i>
                            <h6 class="fw-bold">الملف الشخصي</h6>
                            <small class="text-muted">إعدادات الحساب</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card border-0 hover-effect">
            <div class="card-header text-white" style="background: var(--gradient-primary);">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i> النشاطات الأخيرة</h5>
            </div>
            <div class="card-body p-4">
                <div class="timeline">
                    <div class="timeline-item mb-4">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem; background: linear-gradient(135deg, #4361ee, #3a56d4);">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">تم تسجيل الدخول بنجاح</h6>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i><?php echo date('Y/m/d H:i'); ?></small>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($medicalHistory['last_updated'])): ?>
                    <div class="timeline-item mb-4">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem; background: linear-gradient(135deg, #26de81, #20bf6b);">
                                <i class="fas fa-save"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">تم تحديث السجل الطبي</h6>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i><?php echo date('Y/m/d H:i', strtotime($medicalHistory['last_updated'])); ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="timeline-item">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem; background: linear-gradient(135deg, #f093fb, #f5576c);">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">تم إنشاء الحساب</h6>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i>منذ عدة أيام</small>
                            </div>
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
</body>
</html>
