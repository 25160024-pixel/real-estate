<?php
// Secure session cookie parameters
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$cookieParams = session_get_cookie_params();
// Only set session cookie params if a session has NOT yet been started
if (session_status() === PHP_SESSION_NONE) {
    // PHP 7.3+ supports samesite in session_set_cookie_params
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => $cookieParams['lifetime'],
            'path' => '/',
            'domain' => $cookieParams['domain'],
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    } else {
        // Fallback for older PHP: set HttpOnly and Secure flags where possible
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', $secure ? 1 : 0);
        // Note: session.cookie_samesite may not be available on older PHP
        session_set_cookie_params($cookieParams['lifetime'], '/', $cookieParams['domain'], $secure, true);
    }

    session_start();
} else {
    // Session already active — cannot modify session.* ini settings after session start on some PHP versions.
    // Avoid calling ini_set for session.* -> this prevents runtime warnings when a session is active.
    // If needed in the future we could refresh the session cookie using setcookie(), but avoid ini_set here.
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'real_estate');

// Create database connection

// User authentication helpers
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireUserAuth() {
    if (!isUserLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    // Additional check: ensure user is active
    if (isset($_SESSION['user_id'])) {
        global $pdo;
        try {
            $s = $pdo->prepare('SELECT is_active FROM users WHERE id = ? LIMIT 1');
            $s->execute([$_SESSION['user_id']]);
            $r = $s->fetch(PDO::FETCH_ASSOC);
            if (!$r || $r['is_active'] == 0) {
                // Invalidate session and redirect
                session_unset(); session_destroy();
                header('Location: login.php');
                exit;
            }
        } catch (Exception $e) {
            // ignore DB errors here
        }
    }
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}



// Get admin username
function getAdminUsername() {
    return $_SESSION['admin_username'] ?? 'Admin';
}

// Securely set cookies with options (supports PHP >= 7.3)
function set_secure_cookie($name, $value, $expiry) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    if (PHP_VERSION_ID >= 70300) {
        setcookie($name, $value, [
            'expires' => $expiry,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    } else {
        // Fallback without samesite
        setcookie($name, $value, $expiry, '/', '', $secure, true);
    }
}

// CSRF helpers
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}
function verify_csrf($token) {
    if (empty($token)) return false;
    if (!isset($_SESSION['csrf_token'])) return false;
    $ok = hash_equals($_SESSION['csrf_token'], $token);
    // Optionally regenerate token after successful check to prevent replay
    if ($ok) {
        unset($_SESSION['csrf_token']);
    }
    return $ok;
}

// Admin role check
function isAdmin() {
    if (!isset($_SESSION['admin_id'])) return false;
    global $pdo;
    try {
        $stmt = $pdo->prepare('SELECT user_role, is_active FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$_SESSION['admin_id']]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return $r && $r['user_role'] === 'admin' && $r['is_active'] == 1;
    } catch (Exception $e) {
        return false;
    }
}

// Require admin authentication
function requireAuth() {
    if (!isAdmin()) {
        header('Location: login.php');
        exit;
    }
}
?>