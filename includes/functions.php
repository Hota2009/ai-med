<?php
/**
 * Helper functions for AI-Med platform
 */

/**
 * Redirect to a specific URL
 * @param string $url URL to redirect to
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if user is logged in
 * @return bool True if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in
 * Redirects to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        redirect(SITE_URL . '/pages/auth/login.php');
    }
}

/**
 * Sanitize user input
 * @param string $data Input data to sanitize
 * @return string Sanitized data
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Get user data by ID
 * @param int $userId User ID
 * @return array|false User data or false if not found
 */
function getUserById($userId) {
    $userFile = USERS_DIR . $userId . '.json';
    if (file_exists($userFile)) {
        return json_decode(file_get_contents($userFile), true);
    }
    return false;
}

/**
 * Get current user data
 * @return array|false Current user data or false if not logged in
 */
function getCurrentUser() {
    if (isset($_SESSION['user_id'])) {
        return getUserById($_SESSION['user_id']);
    }
    return false;
}

/**
 * Save user data
 * @param array $userData User data to save
 * @return bool True on success, false on failure
 */
function saveUser($userData) {
    if (!isset($userData['id'])) {
        return false;
    }
    
    $userFile = USERS_DIR . $userData['id'] . '.json';
    return file_put_contents($userFile, json_encode($userData, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Generate a unique ID
 * @return string Unique ID
 */
function generateUniqueId() {
    return uniqid('', true);
}

/**
 * Hash password
 * @param string $password Password to hash
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 * @param string $password Password to verify
 * @param string $hash Hash to verify against
 * @return bool True if password matches hash, false otherwise
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Set flash message
 * @param string $type Message type (success, error, warning, info)
 * @param string $message Message content
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 * @return array|null Flash message or null if none exists
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message if exists
 */
function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        echo '<div class="alert alert-' . htmlspecialchars($flash['type']) . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
    }
}

/**
 * Create a new user
 * @param array $userData User data
 * @return array|false New user data or false on failure
 */
function createUser($userData) {
    $userId = generateUniqueId();
    
    $user = [
        'id' => $userId,
        'name' => $userData['name'],
        'email' => $userData['email'],
        'phone' => $userData['phone'] ?? '',
        'password' => hashPassword($userData['password']),
        'created_at' => date('Y-m-d H:i:s'),
        'medical_history' => [],
        'daily_tracking' => [],
        'reminders' => []
    ];
    
    if (saveUser($user)) {
        return $user;
    }
    
    return false;
}

/**
 * Authenticate user
 * @param string $email User email
 * @param string $password User password
 * @return array|false User data if authenticated, false otherwise
 */
function authenticate($email, $password) {
    // In a real application, you would search for the user by email
    // For now, we'll just check if the user exists and the password is correct
    $users = glob(USERS_DIR . '*.json');
    
    foreach ($users as $userFile) {
        $user = json_decode(file_get_contents($userFile), true);
        if ($user && $user['email'] === $email && verifyPassword($password, $user['password'])) {
            return $user;
        }
    }
    
    return false;
}
?>
