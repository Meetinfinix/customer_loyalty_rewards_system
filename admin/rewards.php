
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Fetch all rewards
$result = $conn->query("SELECT * FROM rewards ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Rewards</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Manage Rewards</h1>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="../admin_logout.php">Logout</a>
</p>

<hr>

<h2>Available Rewards</h2>

<p>
    <a href="add_reward.php">Add New Reward</a>
</p>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Reward Name</th>
        <th>Description</th>
        <th>Points Required</th>
        <th>Created Date</th>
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
                    <?php echo $reward['points_required']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($reward['created_at'] ?? 'N/A'); ?>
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
