
<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Escape HTML Output
|--------------------------------------------------------------------------
| Prevents user-provided text from being interpreted as HTML or JavaScript.
*/

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/*
|--------------------------------------------------------------------------
| Start Secure Session
|--------------------------------------------------------------------------
*/

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| CSRF Token
|--------------------------------------------------------------------------
| Protects forms against unwanted cross-site submissions.
*/

function csrfToken(): string
{
    startSecureSession();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    startSecureSession();

    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/*
|--------------------------------------------------------------------------
| Flash Messages
|--------------------------------------------------------------------------
| Stores a one-time message for the next page request.
*/

function setFlash(string $type, string $message): void
{
    startSecureSession();

    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    startSecureSession();

    $message = $_SESSION['flash_message'] ?? null;

    unset($_SESSION['flash_message']);

    return $message;
}

/*
|--------------------------------------------------------------------------
| Authentication Helpers
|--------------------------------------------------------------------------
*/

function requireCustomerLogin(): void
{
    startSecureSession();

    if (empty($_SESSION['customer_id'])) {
        header('Location: ../customer/login.php');
        exit;
    }
}

function requireAdminLogin(): void
{
    startSecureSession();

    if (empty($_SESSION['admin_id'])) {
        header('Location: ../admin_login.php');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Password Helpers
|--------------------------------------------------------------------------
*/

function hashPassword(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

/*
|--------------------------------------------------------------------------
| Redirect Helper
|--------------------------------------------------------------------------
*/

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}
