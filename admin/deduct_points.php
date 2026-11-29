
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$message = "";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request.");
    }

    $customer_id = (int)$_POST['customer_id'];
    $points = (int)$_POST['points'];

    if ($customer_id <= 0 || $points <= 0) {
        $message = "Please enter valid customer ID and points.";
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

            if (!$customer) {
                throw new Exception("Customer not found.");
            }

            $current_points = (int)$customer['loyalty_points'];

            if ($current_points < $points) {
                throw new Exception("Customer does not have enough points.");
            }

            // Deduct points
            $stmt = $conn->prepare(
                "UPDATE customers
                 SET loyalty_points = loyalty_points - ?
                 WHERE id = ?"
            );

            $stmt->bind_param("ii", $points, $customer_id);
            $stmt->execute();
            $stmt->close();

            // Record transaction
            $type = "deducted";

            $stmt = $conn->prepare(
                "INSERT INTO transactions
                 (customer_id, type, points)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param("isi", $customer_id, $type, $points);
            $stmt->execute();
            $stmt->close();

            $conn->commit();

            $message = "Points deducted successfully!";

        } catch (Exception $e) {

            $conn->rollback();
            $message = $e->getMessage();
        }
    }
}

// Fetch customers
$customers = $conn->query(
    "SELECT id, name, email FROM customers ORDER BY name ASC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deduct Customer Points</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Deduct Loyalty Points</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="customers.php">Customers</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

    <label>Select Customer:</label><br>

    <select name="customer_id" required>
        <option value="">Select Customer</option>

        <?php while ($customer = $customers->fetch_assoc()): ?>

            <option value="<?php echo $customer['id']; ?>">
                <?php
                echo htmlspecialchars(
                    $customer['name'] . " (" . $customer['email'] . ")"
                );
                ?>
            </option>

        <?php endwhile; ?>

    </select>

    <br><br>

    <label>Points to Deduct:</label><br>

    <input type="number" name="points" min="1" required>

    <br><br>

    <button type="submit">Deduct Points</button>

</form>

</body>
</html>
