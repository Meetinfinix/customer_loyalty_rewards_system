
<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Database Connection
|--------------------------------------------------------------------------
| Loads database settings from the .env file in the project root.
*/

$envFile = dirname(__DIR__) . '/.env';

if (!file_exists($envFile)) {
    throw new RuntimeException(
        '.env file not found. Copy .env.example to .env first.'
    );
}

$settings = parse_ini_file($envFile, false, INI_SCANNER_RAW);

if ($settings === false) {
    throw new RuntimeException('Unable to read the .env file.');
}

$host = $settings['DB_HOST'] ?? '127.0.0.1';
$port = $settings['DB_PORT'] ?? '3306';
$name = $settings['DB_NAME'] ?? 'customer_loyalty';
$user = $settings['DB_USER'] ?? 'root';
$password = $settings['DB_PASS'] ?? '';

$dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Keep technical database details out of public error messages.
    error_log('Database connection failed: ' . $e->getMessage());

    throw new RuntimeException(
        'Database connection failed. Check your WAMP and .env settings.'
    );
}

/*
|--------------------------------------------------------------------------
| Reusable database connection
|--------------------------------------------------------------------------
*/

function db(): PDO
{
    global $pdo;

    return $pdo;
}
