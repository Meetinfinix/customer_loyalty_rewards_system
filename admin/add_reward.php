
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $points = (int) $_POST['points_required'];

    if ($name == "" || $description == "" || $points <= 0) {
        $message = "Please enter valid reward details.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO rewards (name, description, points_required)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("ssi", $name, $description, $points);

        if ($stmt->execute()) {
            $message = "Reward added successfully!";
        } else {
            $message = "Failed to add reward.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Reward</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Add New Reward</h1>

<p>
    <a href="rewards.php">Back to Rewards</a> |
    <a href="dashboard.php">Dashboard</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Reward Name:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea>
    <br><br>

    <label>Points Required:</label><br>
    <input type="number" name="points_required" min="1" required>
    <br><br>

    <button type="submit">Add Reward</button>

</form>

</body>
</html>
