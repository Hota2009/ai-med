<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسية - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="container">
                <?php displayFlash(); ?>
                
                <div class="text-center fade-in-up">
                    <div class="floating-animation">
                        <i class="fas fa-heartbeat" style="font-size: 4rem; margin-bottom: 1rem; color: rgba(255,255,255,0.9);"></i>
                    </div>
                    <h1 class="display-3 mb-4 fw-bold">مرحباً بك في <?php echo SITE_NAME; ?></h1>
                    <p class="lead mb-4" style="font-size: 1.3rem; color: rgba(255,255,255,0.9);">منصتك الصحية الشاملة لإدارة صحتك ورفاهيتك</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="<?php echo SITE_URL; ?>/pages/health/tracking.php" class="btn btn-glass btn-lg pulse-animation">
                            <i class="fas fa-chart-line me-2"></i> ابدأ المتابعة
                        </a>
                        <a href="<?php echo SITE_URL; ?>/pages/emergency/sos.php" class="btn btn-danger btn-lg">
                            <i class="fas fa-ambulance me-2"></i> حالة طوارئ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <div class="container my-5">
        
        <div class="row g-4 mb-5">
            <!-- Emergency Guide -->
            <div class="col-lg-4 col-md-6 slide-in-left">
                <a href="<?php echo SITE_URL; ?>/pages/emergency/guide.php" class="text-decoration-none">
                    <div class="card h-100 border-0 hover-effect">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24);">
                                <i class="fas fa-first-aid"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">دليل الإسعافات الأولية</h5>
                            <p class="card-text text-muted">تعرف على كيفية التصرف في حالات الطوارئ والإسعافات الأولية الضرورية</p>
                            <div class="mt-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">طوارئ</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Health Tracking -->
            <div class="col-lg-4 col-md-6 fade-in-up">
                <a href="<?php echo SITE_URL; ?>/pages/health/tracking.php" class="text-decoration-none">
                    <div class="card h-100 border-0 hover-effect">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto mb-3">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">المتابعة اليومية</h5>
                            <p class="card-text text-muted">سجل قياساتك اليومية وتابع تقدمك الصحي مع الرسوم البيانية التفاعلية</p>
                            <div class="mt-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">يومي</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Health Assistant -->
            <div class="col-lg-4 col-md-6 slide-in-right">
                <a href="<?php echo SITE_URL; ?>/pages/services/chat.php" class="text-decoration-none">
                    <div class="card h-100 border-0 hover-effect">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto mb-3" style="background: linear-gradient(135deg, #26de81, #20bf6b);">
                                <i class="fas fa-comment-medical"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-3">المساعد الصحي</h5>
                            <p class="card-text text-muted">احصل على استشارة صحية فورية من خلال الذكاء الاصطناعي المتخصص</p>
                            <div class="mt-3">
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">ذكي</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Additional Services -->
        <div class="row g-4 mb-5">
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
                <a href="<?php echo SITE_URL; ?>/pages/user/medical-history.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-notes-medical fa-2x text-warning mb-3"></i>
                            <h6 class="fw-bold">السجل الطبي</h6>
                            <small class="text-muted">تاريخك الصحي</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo SITE_URL; ?>/pages/services/alternative.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-leaf fa-2x text-success mb-3"></i>
                            <h6 class="fw-bold">الطب البديل</h6>
                            <small class="text-muted">علاجات طبيعية</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo SITE_URL; ?>/pages/health/reports.php" class="text-decoration-none">
                    <div class="card glass h-100 text-center p-3 hover-effect">
                        <div class="card-body">
                            <i class="fas fa-file-medical fa-2x text-purple mb-3"></i>
                            <h6 class="fw-bold">التقارير الطبية</h6>
                            <small class="text-muted">تحاليل ونتائج</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Stats Section -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-sm-6">
                <div class="stats-card text-center">
                    <div class="stats-number gradient-text">24/7</div>
                    <div class="stats-label">خدمة متواصلة</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card text-center">
                    <div class="stats-number gradient-text">100+</div>
                    <div class="stats-label">دليل إسعافات</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card text-center">
                    <div class="stats-number gradient-text">50+</div>
                    <div class="stats-label">مؤشر صحي</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card text-center">
                    <div class="stats-number gradient-text">AI</div>
                    <div class="stats-label">مساعد ذكي</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modern Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5><i class="fas fa-heartbeat me-2"></i><?php echo SITE_NAME; ?></h5>
                    <p class="mb-3" style="color: rgba(255,255,255,0.8);">منصتك الصحية الشاملة لإدارة صحتك ورفاهيتك بأحدث التقنيات والذكاء الاصطناعي.</p>
                    <div class="social-links">
                        <a href="#" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="تويتر"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="إنستغرام"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="لينكدإن"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>الخدمات</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/health/tracking.php"><i class="fas fa-chart-line me-2"></i>المتابعة اليومية</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/emergency/guide.php"><i class="fas fa-first-aid me-2"></i>الإسعافات الأولية</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/services/chat.php"><i class="fas fa-comment-medical me-2"></i>المساعد الصحي</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/services/nearby.php"><i class="fas fa-map-marker-alt me-2"></i>الخدمات القريبة</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>الحساب</h5>
                    <ul class="list-unstyled">
                        <?php if (isLoggedIn()): ?>
                            <li class="mb-2"><a href="<?php echo SITE_URL; ?>/dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم</a></li>
                            <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/user/profile.php"><i class="fas fa-user-cog me-2"></i>الملف الشخصي</a></li>
                            <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/user/medical-history.php"><i class="fas fa-notes-medical me-2"></i>السجل الطبي</a></li>
                        <?php else: ?>
                            <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/auth/login.php"><i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول</a></li>
                            <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/auth/register.php"><i class="fas fa-user-plus me-2"></i>إنشاء حساب</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>تواصل معنا</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>+20 2 123 4567</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i>info@health-tech.com</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>القاهرة، مصر</li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/emergency/sos.php" class="btn btn-danger btn-sm"><i class="fas fa-ambulance me-1"></i>حالة طوارئ</a></li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.2); margin: 2rem 0 1rem;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0" style="color: rgba(255,255,255,0.7);">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small style="color: rgba(255,255,255,0.6);">صُمم بـ <i class="fas fa-heart text-danger"></i> لصحة أفضل</small>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS for animations -->
    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add loading states to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.type === 'submit') {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<span class="loading"></span> جاري التحميل...';
                    this.disabled = true;
                    
                    // Re-enable after 3 seconds (fallback)
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 3000);
                }
            });
        });
        
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe animated elements
        document.querySelectorAll('.fade-in-up, .slide-in-left, .slide-in-right').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            observer.observe(el);
        });
    </script>
</body>
</html>