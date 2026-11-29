
<?php
session_start();

require_once "../config/db.php";

// Check customer login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer transactions
$stmt = $conn->prepare(
    "SELECT * FROM transactions
     WHERE customer_id = ?
     ORDER BY id DESC"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction History</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>My Transaction History</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="rewards.php">Rewards</a> |
    <a href="logout.php">Logout</a>
</p>

<hr>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Transaction ID</th>
        <th>Transaction Type</th>
        <th>Points</th>
        <th>Date</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($transaction = $result->fetch_assoc()): ?>

            <tr>
                <td><?php echo $transaction['id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($transaction['type']); ?>
                </td>

                <td>
                    <?php echo (int)$transaction['points']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($transaction['created_at'] ?? 'N/A'); ?>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="4">No transactions found.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>
