
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Total customers
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM customers"
);
$totalCustomers = $result->fetch_assoc()['total'];

// Total rewards
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM rewards"
);
$totalRewards = $result->fetch_assoc()['total'];

// Total points earned
$result = $conn->query(
    "SELECT COALESCE(SUM(points), 0) AS total
     FROM transactions
     WHERE type = 'earned'"
);
$totalEarned = $result->fetch_assoc()['total'];

// Total points redeemed
$result = $conn->query(
    "SELECT COALESCE(SUM(points), 0) AS total
     FROM transactions
     WHERE type = 'redeemed'"
);
$totalRedeemed = $result->fetch_assoc()['total'];

// Total transactions
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM transactions"
);
$totalTransactions = $result->fetch_assoc()['total'];

// Top customers
$topCustomers = $conn->query(
    "SELECT name, email, loyalty_points
     FROM customers
     ORDER BY loyalty_points DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loyalty Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Loyalty Program Reports</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="customers.php">Customers</a> |
    <a href="rewards.php">Rewards</a> |
    <a href="../admin_logout.php">Logout</a>
</p>

<hr>

<h2>System Statistics</h2>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Report</th>
        <th>Total</th>
    </tr>

    <tr>
        <td>Total Customers</td>
        <td><?php echo $totalCustomers; ?></td>
    </tr>

    <tr>
        <td>Total Rewards</td>
        <td><?php echo $totalRewards; ?></td>
    </tr>

    <tr>
        <td>Total Transactions</td>
        <td><?php echo $totalTransactions; ?></td>
    </tr>

    <tr>
        <td>Points Earned</td>
        <td><?php echo $totalEarned; ?></td>
    </tr>

    <tr>
        <td>Points Redeemed</td>
        <td><?php echo $totalRedeemed; ?></td>
    </tr>

</table>

<hr>

<h2>Top 5 Customers</h2>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Loyalty Points</th>
    </tr>

    <?php if ($topCustomers && $topCustomers->num_rows > 0): ?>

        <?php while ($customer = $topCustomers->fetch_assoc()): ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($customer['name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($customer['email']); ?>
                </td>

                <td>
                    <?php echo (int)$customer['loyalty_points']; ?>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="3">No customers available.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>
