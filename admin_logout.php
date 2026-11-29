
<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

startSecureSession();

// Remove administrator session data.
unset(
    $_SESSION['admin_id'],
    $_SESSION['admin_username']
);

// Destroy the session.
$_SESSION = [];

if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ]
    );
}

session_destroy();

// Return to administrator login.
header('Location: admin_login.php');
exit;
