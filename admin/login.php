
<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

startSecureSession();

if (!empty($_SESSION['admin_id'])) {
    redirect('admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please refresh the page.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Please enter your username and password.';
        } else {

            $stmt = db()->prepare(
                "SELECT id, username, password_hash
                 FROM admins
                 WHERE username = ?
                 LIMIT 1"
            );

            $stmt->execute([$username]);

            $admin = $stmt->fetch();

            if (
                $admin &&
                verifyPassword($password, $admin['password_hash'])
            ) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                redirect('admin/dashboard.php');

            } else {
                $error = 'Invalid username or password.';
            }
        }
    }
}

$pageTitle = 'Administrator Login';
$basePath = '';

require_once __DIR__ . '/includes/header.php';

?>

<div class="form-card">

    <h1>Administrator Login</h1>

    <p class="muted">
        Log in to manage the customer loyalty program.
    </p>

    <?php if ($error !== ''): ?>
        <div class="alert error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" data-prevent-double-submit>

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <div class="form-group">

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                autocomplete="username"
                required
            >

        </div>

        <div class="form-group">

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

        </div>

        <button type="submit" class="btn">
            Login
        </button>

    </form>

    <p style="margin-top: 20px;">
        <a href="index.php">Back to Homepage</a>
    </p>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
