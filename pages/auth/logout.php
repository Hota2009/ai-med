<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page
setFlash('success', 'تم تسجيل الخروج بنجاح');
redirect(SITE_URL . '/pages/auth/login.php');
