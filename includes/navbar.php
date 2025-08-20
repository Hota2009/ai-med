<?php
// Get current user data if logged in
$currentUser = isLoggedIn() ? getCurrentUser() : null;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo SITE_URL; ?>">
            <span class="logo-icon me-2">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="32" height="32" rx="6" fill="#1e88e5"/>
                    <path d="M16 8L20 12H12L16 8Z" fill="white"/>
                    <path d="M16 24L12 20H20L16 24Z" fill="white"/>
                    <rect x="15" y="12" width="2" height="8" fill="#43a047"/>
                </svg>
            </span>
            <span class="fw-bold text-primary"><?php echo SITE_NAME; ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>">
                        <i class="fas fa-home me-1"></i> الرئيسية
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/health/') !== false ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/pages/health/tracking.php">
                        <i class="fas fa-chart-line me-1"></i> المتابعة اليومية
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/user/medical-history.php') !== false ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/pages/user/medical-history.php">
                        <i class="fas fa-notes-medical me-1"></i> السجل الطبي
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/emergency/') !== false ? 'active' : ''; ?>" 
                       href="<?php echo SITE_URL; ?>/pages/emergency/guide.php">
                        <i class="fas fa-first-aid me-1"></i> الإسعافات الأولية
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($currentUser['name']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/user/profile.php">
                                <i class="fas fa-user-cog me-1"></i> الملف الشخصي
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/pages/auth/logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج
                            </a>
                        </li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>/pages/auth/login.php">
                        <i class="fas fa-sign-in-alt me-1"></i> تسجيل الدخول
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>/pages/auth/register.php">
                        <i class="fas fa-user-plus me-1"></i> إنشاء حساب
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
