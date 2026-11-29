
<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

startSecureSession();

if (!empty($_SESSION['customer_id'])) {
    redirect('dashboard.php');
}

$error = '';
$name = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please refresh the page.';
    } else {

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($name === '' || strlen($name) > 100) {
            $error = 'Please enter a valid name (maximum 100 characters).';

        } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
            $error = 'Please enter a valid mobile number.';

        } elseif (strlen($password) < 10) {
            $error = 'Password must contain at least 10 characters.';

        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';

        } else {

            try {

                $stmt = db()->prepare(
                    "INSERT INTO customers
                    (name, phone, password_hash)
                    VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $phone,
                    hashPassword($password)
                ]);

                setFlash('success', 'Registration successful. Please log in.');

                redirect('login.php');

            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    $error = 'This mobile number is already registered.';
                } else {
                    error_log('Customer registration error: ' . $e->getMessage());
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'Customer Registration';
$basePath = '../';

require_once __DIR__ . '/../includes/header.php';

?>

<div class="form-card">

    <h1>Create Customer Account</h1>

    <p class="muted">
        Register to start collecting loyalty points.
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

            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                value="<?= e($name) ?>"
                autocomplete="name"
                required
            >

        </div>

        <div class="form-group">

            <label for="phone">Mobile Number</label>

            <input
                type="tel"
                id="phone"
                name="phone"
                maxlength="20"
                value="<?= e($phone) ?>"
                autocomplete="tel"
                placeholder="Enter mobile number"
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
            Register
        </button>

    </form>

    <p style="margin-top: 20px;">
        Already registered?
        <a href="login.php">Login here</a>
    </p>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
