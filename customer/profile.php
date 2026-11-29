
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

// Fetch customer details
$stmt = $conn->prepare(
    "SELECT name, email, phone FROM customers WHERE id = ?"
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

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($name == "" || $email == "" || $phone == "") {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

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

            $message = "Profile updated successfully!";

            // Update displayed customer details
            $customer['name'] = $name;
            $customer['email'] = $email;
            $customer['phone'] = $phone;

        } else {
            $message = "Failed to update profile. Email may already exist.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>My Profile</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="rewards.php">Rewards</a> |
    <a href="transactions.php">Transactions</a> |
    <a href="logout.php">Logout</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Name:</label><br>
    <input
        type="text"
        name="name"
        value="<?php echo htmlspecialchars($customer['name']); ?>"
        required
    >

    <br><br>

    <label>Email:</label><br>
    <input
        type="email"
        name="email"
        value="<?php echo htmlspecialchars($customer['email']); ?>"
        required
    >

    <br><br>

    <label>Phone:</label><br>
    <input
        type="text"
        name="phone"
        value="<?php echo htmlspecialchars($customer['phone']); ?>"
        required
    >

    <br><br>

    <button type="submit">Update Profile</button>

</form>

</body>
</html>
