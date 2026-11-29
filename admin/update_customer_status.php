
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: customers.php");
    exit;
}

// Validate customer ID and status
$customer_id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (
    $customer_id <= 0 ||
    !in_array($status, ['Active', 'Inactive'], true)
) {
    header("Location: customers.php");
    exit;
}

// Update customer status
$stmt = $conn->prepare(
    "UPDATE customers SET status = ? WHERE id = ?"
);

$stmt->bind_param("si", $status, $customer_id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: customers.php");
    exit;
}

$stmt->close();

echo "Failed to update customer status.";
echo '<br><a href="customers.php">Back to Customers</a>';

?>
