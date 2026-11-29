
<?php
session_start();

require_once "../config/db.php";

// Check customer login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer details
$stmt = $conn->prepare(
    "SELECT * FROM customers WHERE id = ?"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$result = $stmt->get_result();
$customer = $result->fetch_assoc();

$stmt->close();

if (!$customer) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Customer Loyalty Dashboard</h1>

<p>
    Welcome,
    <strong>
        <?php echo htmlspecialchars($customer['name']); ?>
    </strong>
</p>

<hr>

<h2>Your Account</h2>

<p>
    Email:
    <?php echo htmlspecialchars($customer['email']); ?>
</p>

<h2>Your Loyalty Points</h2>

<h1>
    <?php echo (int)$customer['loyalty_points']; ?> Points
</h1>

<hr>

<h2>Customer Services</h2>

<ul>
    <li><a href="rewards.php">View Rewards</a></li>
    <li><a href="transactions.php">Transaction History</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
