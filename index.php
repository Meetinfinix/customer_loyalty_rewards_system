
<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home - Customer Loyalty Rewards';
$basePath = '';

require_once __DIR__ . '/includes/header.php';

?>

<section class="hero">

    <h1>Welcome to Customer Loyalty Rewards</h1>

    <p>
        Purchase our products, redeem the unique code printed
        inside each product box, collect loyalty points, and
        exchange your points for exciting rewards.
    </p>

    <div class="hero-actions">

        <a href="customer/register.php" class="btn">
            Create Account
        </a>

        <a href="customer/login.php" class="btn btn-secondary">
            Customer Login
        </a>

    </div>

</section>

<section class="card-grid">

    <div class="card">
        <h2>1. Purchase Products</h2>

        <p>
            Buy eligible products from our factory or authorized sellers.
        </p>
    </div>

    <div class="card">
        <h2>2. Redeem Box Codes</h2>

        <p>
            Enter the unique code printed inside your product box.
        </p>
    </div>

    <div class="card">
        <h2>3. Collect Points</h2>

        <p>
            Earn loyalty points for every valid code you redeem.
        </p>
    </div>

    <div class="card">
        <h2>4. Get Rewards</h2>

        <p>
            Exchange your collected points for available rewards.
        </p>
    </div>

</section>

<section class="card" style="margin-top: 25px; text-align: center;">

    <h2>Administrator?</h2>

    <p class="muted">
        Manage customers, product codes, rewards, and redemption activity.
    </p>

    <a href="admin_login.php" class="btn">
        Administrator Login
    </a>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
