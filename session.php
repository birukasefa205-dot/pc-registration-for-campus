<?php
// session.php - centralized secure session handling
if (session_status() === PHP_SESSION_NONE) {
    // Set secure session cookie params
    $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookieParams['path'],
        'domain' => $cookieParams['domain'],
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Inactivity timeout (seconds)
define('SESSION_TIMEOUT', 1800); // 30 minutes

function secure_session_start()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    // Enforce timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        // expired
        session_unset();
        session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function require_login($role = 'admin')
{
    // role: 'admin' or 'security'
    if ($role === 'admin') {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: admin.html?error=1');
            exit;
        }
    } elseif ($role === 'security') {
        if (!isset($_SESSION['security_id'])) {
            header('Location: security.html?error=1');
            exit;
        }
    }
}

function end_session_and_redirect($location = 'home.html')
{
    // Clear session data and cookies
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_unset();
        session_destroy();
    }
    header('Location: ' . $location);
    exit;
}
