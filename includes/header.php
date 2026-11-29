
<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Customer Loyalty Rewards';
$basePath = $basePath ?? '';

startSecureSession();

$customerLoggedIn = !empty($_SESSION['customer_id']);
$adminLoggedIn = !empty($_SESSION['admin_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>

    <link rel="stylesheet"
          href="<?= e($basePath) ?>assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container navbar">

        <a class="brand"
           href="<?= e($basePath) ?>index.php">
            Loyalty Rewards
        </a>

        <nav class="nav-links">

            <?php if ($customerLoggedIn): ?>

                <a href="<?= e($basePath) ?>customer/dashboard.php">
                    Dashboard
                </a>

                <a href="<?= e($basePath) ?>customer/redeem.php">
                    Redeem Code
                </a>

                <a href="<?= e($basePath) ?>customer/rewards.php">
                    Rewards
                </a>

                <a href="<?= e($basePath) ?>customer/logout.php">
                    Logout
                </a>

            <?php elseif ($adminLoggedIn): ?>

                <a href="<?= e($basePath) ?>admin/dashboard.php">
                    Admin Dashboard
                </a>

                <a href="<?= e($basePath) ?>admin/logout.php">
                    Logout
                </a>

            <?php else: ?>

                <a href="<?= e($basePath) ?>index.php">
                    Home
                </a>

                <a href="<?= e($basePath) ?>customer/login.php">
                    Customer Login
                </a>

                <a href="<?= e($basePath) ?>customer/register.php">
                    Register
                </a>

                <a href="<?= e($basePath) ?>admin_login.php">
                    Admin
                </a>

            <?php endif; ?>

        </nav>

    </div>
</header>

<main class="container main-content">

<?php

$flash = getFlash();

if ($flash !== null):
?>

    <div class="alert <?= e($flash['type']) ?>">
        <?= e($flash['message']) ?>
    </div>

<?php endif; ?>
