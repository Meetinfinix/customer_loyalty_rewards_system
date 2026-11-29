
<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

startSecureSession();

$error = '';
$success = '';

$stmt = db()->query("SELECT COUNT(*) FROM admins");
$adminExists = (int) $stmt->fetchColumn() > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$adminExists) {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please refresh the page.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!preg_match('/^[a-zA-Z0-9_]{4,50}$/', $username)) {
            $error = 'Username must be 4–50 characters and contain only letters, numbers, or underscores.';
        } elseif (strlen($password) < 10) {
            $error = 'Password must contain at least 10 characters.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {

            try {
                $stmt = db()->prepare(
                    "INSERT INTO admins (username, password_hash)
                     VALUES (?, ?)"
                );

                $stmt->execute([
                    $username,
                    hashPassword($password)
                ]);

                $success = 'Administrator account created. Delete setup_admin.php now, then log in.';

                $adminExists = true;

            } catch (PDOException $e) {
                error_log('Admin setup failed: ' . $e->getMessage());
                $error = 'Unable to create administrator. The username may already exist.';
            }
        }
    }
}

$pageTitle = 'Create Administrator';
$basePath = '';

require_once __DIR__ . '/includes/header.php';

?>

<div class="form-card">

    <h1>Create Administrator</h1>

    <p class="muted">
        Use this page to create the first administrator account.
    </p>

    <?php if ($adminExists): ?>

        <div class="alert info">
            An administrator account already exists, or setup has completed.
            This page cannot create another account.
        </div>

        <?php if ($success !== ''): ?>
            <div class="alert success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <a href="admin_login.php" class="btn">
            Go to Administrator Login
        </a>

    <?php else: ?>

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
                <label for="username">Administrator Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    minlength="4"
                    maxlength="50"
                    pattern="[a-zA-Z0-9_]+"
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
                    minlength="10"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    minlength="10"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn">
                Create Administrator
            </button>

        </form>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
