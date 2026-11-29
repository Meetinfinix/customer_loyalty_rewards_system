
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Fetch all transactions with customer details
$sql = "SELECT transactions.*, customers.name, customers.email
        FROM transactions
        INNER JOIN customers
        ON transactions.customer_id = customers.id
        ORDER BY transactions.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Transactions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Customer Transactions</h1>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="../admin_logout.php">Logout</a>
</p>

<hr>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Transaction ID</th>
        <th>Customer Name</th>
        <th>Email</th>
        <th>Transaction Type</th>
        <th>Points</th>
        <th>Date</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($transaction = $result->fetch_assoc()): ?>

            <tr>
                <td><?php echo $transaction['id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($transaction['name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($transaction['email']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($transaction['type']); ?>
                </td>

                <td>
                    <?php echo $transaction['points']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($transaction['created_at'] ?? 'N/A'); ?>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="6">No transactions found.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>
