
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$message = "";
$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($customer_id <= 0) {
    header("Location: customers.php");
    exit;
}

// Fetch customer details
$stmt = $conn->prepare(
    "SELECT * FROM customers WHERE id = ?"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    header("Location: customers.php");
    exit;
}

// Update customer
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter valid customer details.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE customers
             SET name = ?, email = ?, phone = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssi",
            $name,
            $email,
            $phone,
            $customer_id
        );

        if ($stmt->execute()) {
            $stmt->close();

            header("Location: customers.php");
            exit;

        } else {
            $message = "Failed to update customer. Email may already exist.";
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Edit Customer</h1>

<p>
    <a href="customers.php">Back to Customers</a> |
    <a href="dashboard.php">Dashboard</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Customer Name:</label><br>

    <input type="text" name="name"
        value="<?php echo htmlspecialchars($customer['name']); ?>"
        required>

    <br><br>

    <label>Email:</label><br>

    <input type="email" name="email"
        value="<?php echo htmlspecialchars($customer['email']); ?>"
        required>

    <br><br>

    <label>Phone:</label><br>

    <input type="text" name="phone"
        value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>">

    <br><br>

    <button type="submit">Update Customer</button>

</form>

</body>
</html>
