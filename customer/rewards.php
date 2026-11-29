
<?php
session_start();

require_once "../config/db.php";

// Check customer login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer points
$stmt = $conn->prepare(
    "SELECT loyalty_points FROM customers WHERE id = ?"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$points = (int)$customer['loyalty_points'];

// Fetch rewards
$result = $conn->query(
    "SELECT * FROM rewards ORDER BY points_required ASC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Rewards</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Available Rewards</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="transactions.php">Transactions</a> |
    <a href="logout.php">Logout</a>
</p>

<hr>

<h2>Your Points: <?php echo $points; ?></h2>

<h2>Reward List</h2>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Reward Name</th>
        <th>Description</th>
        <th>Points Required</th>
        <th>Status</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($reward = $result->fetch_assoc()): ?>

            <tr>
                <td><?php echo $reward['id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($reward['name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($reward['description']); ?>
                </td>

                <td>
                    <?php echo (int)$reward['points_required']; ?>
                </td>

                <td>
                    <?php
                    if ($points >= $reward['points_required']) {
                        echo "Eligible";
                    } else {
                        echo "Not Enough Points";
                    }
                    ?>
                </td>
                <td>
                    <?php if ($points >= $reward['points_required']): ?>

                        <form action="redeem_reward.php" method="POST">

                            <input type="hidden" name="reward_id"
                                value="<?php echo $reward['id']; ?>">

                            <input type="hidden" name="csrf_token"
                                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                            <button type="submit">Redeem</button>

                        </form>

                    <?php else: ?>

                        Not Enough Points

                    <?php endif; ?>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">No rewards available.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>
