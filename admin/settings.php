
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Create settings table if it does not exist
$conn->query("
    CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_name VARCHAR(100) NOT NULL UNIQUE,
        setting_value VARCHAR(255) NOT NULL
    )
");

// Default settings
$defaults = [
    'program_name' => 'Customer Loyalty Rewards',
    'points_per_purchase' => '1'
];

foreach ($defaults as $name => $value) {
    $stmt = $conn->prepare(
        "INSERT IGNORE INTO settings (setting_name, setting_value)
         VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $name, $value);
    $stmt->execute();
    $stmt->close();
}

$message = "";

// Update settings
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $program_name = trim($_POST['program_name']);
    $points_per_purchase = (int)$_POST['points_per_purchase'];

    if ($program_name == "" || $points_per_purchase <= 0) {

        $message = "Please enter valid settings.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE settings SET setting_value = ?
             WHERE setting_name = 'program_name'"
        );

        $stmt->bind_param("s", $program_name);
        $stmt->execute();
        $stmt->close();

        $points_value = (string)$points_per_purchase;

        $stmt = $conn->prepare(
            "UPDATE settings SET setting_value = ?
             WHERE setting_name = 'points_per_purchase'"
        );

        $stmt->bind_param("s", $points_value);
        $stmt->execute();
        $stmt->close();

        $message = "Settings updated successfully!";
    }
}

// Fetch settings
$result = $conn->query("SELECT * FROM settings");

$settings = [];

while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_name']] = $row['setting_value'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Settings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Loyalty Program Settings</h1>

<p>
    <a href="dashboard.php">Dashboard</a> |
    <a href="../admin_logout.php">Logout</a>
</p>

<hr>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Program Name:</label><br>

    <input
        type="text"
        name="program_name"
        value="<?php echo htmlspecialchars($settings['program_name']); ?>"
        required
    >

    <br><br>

    <label>Points Per Purchase Unit:</label><br>

    <input
        type="number"
        name="points_per_purchase"
        min="1"
        value="<?php echo htmlspecialchars($settings['points_per_purchase']); ?>"
        required
    >

    <br><br>

    <button type="submit">Save Settings</button>

</form>

</body>
</html>
