
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Fetch total customers
$result = $conn->query("SELECT COUNT(*) AS total FROM customers");
$totalCustomers = $result->fetch_assoc()['total'];

// Fetch total rewards
$result = $conn->query("SELECT COUNT(*) AS total FROM rewards");
$totalRewards = $result->fetch_assoc()['total'];

// Fetch total transactions
$result = $conn->query("SELECT COUNT(*) AS total FROM transactions");
$totalTransactions = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Customer Loyalty Admin Dashboard</h1>

<p>Welcome, Admin!</p>

<div>
    <h3>Total Customers: <?php echo $totalCustomers; ?></h3>
    <h3>Total Rewards: <?php echo $totalRewards; ?></h3>
    <h3>Total Transactions: <?php echo $totalTransactions; ?></h3>
</div>

<hr>

<h2>Manage System</h2>

<ul>
    <li><a href="customers.php">Manage Customers</a></li>
    <li><a href="rewards.php">Manage Rewards</a></li>
    <li><a href="transactions.php">View Transactions</a></li>
    <li><a href="../admin_logout.php">Logout</a></li>
</ul>

</body>
</html>
