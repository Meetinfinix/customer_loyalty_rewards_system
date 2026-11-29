
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: customers.php");
    exit;
}

// Validate customer ID
$customer_id = (int)($_POST['id'] ?? 0);

if ($customer_id <= 0) {
    header("Location: customers.php");
    exit;
}

// Delete customer
$stmt = $conn->prepare(
    "DELETE FROM customers WHERE id = ?"
);

$stmt->bind_param("i", $customer_id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: customers.php");
    exit;
}

$stmt->close();

echo "Unable to delete customer. Related transactions may exist.";
echo '<br><a href="customers.php">Back to Customers</a>';

?>
