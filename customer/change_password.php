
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (
        $current_password == "" ||
        $new_password == "" ||
        $confirm_password == ""
    ) {

        $message = "All fields are required.";

    } elseif ($new_password !== $confirm_password) {

        $message = "New passwords do not match.";

    } elseif (strlen($new_password) < 8) {

        $message = "Password must contain at least 8 characters.";

    } else {

        // Get current password
        $stmt = $conn->prepare(
            "SELECT password FROM customers WHERE id = ?"
        );

        $stmt->bind_param("i", $customer_id);
        $stmt->execute();

        $customer = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (
            !$customer ||
            !password_verify($current_password, $customer['password'])
        ) {

            $message = "Current password is incorrect.";

        } else {

            // Hash new password
            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            // Update password
            $stmt = $conn->prepare(
                "UPDATE customers SET password = ? WHERE id = ?"
            );

            $stmt->bind_param(
                "si",
                $hashed_password,
                $customer_id
            );

            if ($stmt->execute()) {
                $message = "Password changed successfully!";
            } else {
                $message = "Failed to change password.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Customer Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Change Password</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="profile.php">Profile</a> |
    <a href="logout.php">Logout</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Current Password:</label><br>
    <input type="password" name="current_password" required>

    <br><br>

    <label>New Password:</label><br>
    <input type="password" name="new_password" minlength="8" required>

    <br><br>

    <label>Confirm New Password:</label><br>
    <input type="password" name="confirm_password" minlength="8" required>

    <br><br>

    <button type="submit">Change Password</button>

</form>

</body>
</html>
