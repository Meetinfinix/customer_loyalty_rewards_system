
<?php
session_start();

require_once "../config/db.php";

// Check customer login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$message = "";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request.");
    }

    $reward_id = (int)$_POST['reward_id'];

    if ($reward_id <= 0) {
        $message = "Invalid reward selected.";
    } else {

        try {
            $conn->begin_transaction();

            // Lock customer record
            $stmt = $conn->prepare(
                "SELECT loyalty_points FROM customers
                 WHERE id = ? FOR UPDATE"
            );

            $stmt->bind_param("i", $customer_id);
            $stmt->execute();

            $customer = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // Fetch reward details
            $stmt = $conn->prepare(
                "SELECT points_required FROM rewards WHERE id = ?"
            );

            $stmt->bind_param("i", $reward_id);
            $stmt->execute();

            $reward = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$customer) {
                throw new Exception("Customer account not found.");
            }

            if (!$reward) {
                throw new Exception("Reward not found.");
            }

            $current_points = (int)$customer['loyalty_points'];
            $required_points = (int)$reward['points_required'];

            if ($required_points <= 0) {
                throw new Exception("Invalid reward points.");
            }

            if ($current_points < $required_points) {
                throw new Exception("Not enough loyalty points.");
            }

            // Deduct loyalty points
            $stmt = $conn->prepare(
                "UPDATE customers
                 SET loyalty_points = loyalty_points - ?
                 WHERE id = ?"
            );

            $stmt->bind_param("ii", $required_points, $customer_id);
            $stmt->execute();
            $stmt->close();

            // Record redemption transaction
            $type = "redeemed";

            $stmt = $conn->prepare(
                "INSERT INTO transactions
                 (customer_id, type, points)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "isi",
                $customer_id,
                $type,
                $required_points
            );

            $stmt->execute();
            $stmt->close();

            $conn->commit();

            $message = "Reward redeemed successfully!";

        } catch (Exception $e) {

            $conn->rollback();
            $message = $e->getMessage();

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Redeem Reward</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Redeem Reward</h1>

<p>
    <?php echo htmlspecialchars($message); ?>
</p>

<p>
    <a href="rewards.php">Back to Rewards</a> |
    <a href="dashboard.php">Dashboard</a>
</p>

<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    echo "<p>Select a reward from the rewards page to redeem it.</p>";
}
?>

</body>
</html>
