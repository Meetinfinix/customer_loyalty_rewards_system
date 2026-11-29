
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$message = "";

// Fetch admin details
$stmt = $conn->prepare(
    "SELECT * FROM admins WHERE id = ?"
);

$stmt->bind_param("i", $admin_id);
$stmt->execute();

$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$admin) {
    session_destroy();
    header("Location: ../admin_login.php");
    exit;
}

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter valid details.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE admins SET name = ?, email = ?
             WHERE id = ?"
        );

        $stmt->bind_param("ssi", $name, $email, $admin_id);

        if ($stmt->execute()) {
            $message = "Profile updated successfully!";

            $_SESSION['admin_name'] = $name;

            $admin['name'] = $name;
            $admin['email'] = $email;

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
    <title>Admin Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Admin Profile</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="../admin_logout.php">Logout</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Admin Name:</label><br>

    <input
        type="text"
        name="name"
        value="<?php echo htmlspecialchars($admin['name']); ?>"
        required
    >

    <br><br>

    <label>Email:</label><br>

    <input
        type="email"
        name="email"
        value="<?php echo htmlspecialchars($admin['email']); ?>"
        required
    >

    <br><br>

    <button type="submit">Update Profile</button>

</form>

</body>
</html>
