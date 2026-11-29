
<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

startSecureSession();

// Redirect logged-in customers to their dashboard.
if (isset($_SESSION['customer_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } else {
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($phone === '' || $password === '') {
            $error = 'Please enter your phone number and password.';
        } else {
            $stmt = db()->prepare(
                'SELECT id, name, password_hash
                 FROM customers
                 WHERE phone = ?
                 LIMIT 1'
            );

            $stmt->execute([$phone]);
            $customer = $stmt->fetch();

            if ($customer && verifyPassword($password, $customer['password_hash'])) {
                session_regenerate_id(true);

                $_SESSION['customer_id'] = (int) $customer['id'];
                $_SESSION['customer_name'] = $customer['name'];

                redirect('dashboard.php');
            } else {
                $error = 'Invalid phone number or password.';
            }
        }
    }
}

$pageTitle = 'Customer Login';
$basePath = '../';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="form-container">
    <div class="card">
        <h1>Customer Login</h1>
        <p>Log in to check your loyalty points and rewards.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" data-prevent-double-submit>
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter your registered phone number"
                    required
                    autocomplete="tel"
                    value="<?= e($_POST['phone'] ?? '') ?>"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Login
            </button>
        </form>

        <p class="form-footer">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
