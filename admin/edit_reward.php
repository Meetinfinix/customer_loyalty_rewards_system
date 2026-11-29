
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$message = "";
$reward_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($reward_id <= 0) {
    header("Location: rewards.php");
    exit;
}

// Update reward
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $points = (int)$_POST['points_required'];

    if ($name == "" || $description == "" || $points <= 0) {
        $message = "Please enter valid reward details.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE rewards
             SET name = ?, description = ?, points_required = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssii",
            $name,
            $description,
            $points,
            $reward_id
        );

        if ($stmt->execute()) {
            header("Location: rewards.php");
            exit;
        } else {
            $message = "Failed to update reward.";
        }

        $stmt->close();
    }
}

// Fetch existing reward
$stmt = $conn->prepare("SELECT * FROM rewards WHERE id = ?");
$stmt->bind_param("i", $reward_id);
$stmt->execute();

$reward = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reward) {
    header("Location: rewards.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Reward</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Edit Reward</h1>

<p>
    <a href="rewards.php">Back to Rewards</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Reward Name:</label><br>

    <input
        type="text"
        name="name"
        value="<?php echo htmlspecialchars($reward['name']); ?>"
        required
    >

    <br><br>

    <label>Description:</label><br>

    <textarea name="description" required><?php
        echo htmlspecialchars($reward['description']);
    ?></textarea>

    <br><br>

    <label>Points Required:</label><br>

    <input
        type="number"
        name="points_required"
        min="1"
        value="<?php echo (int)$reward['points_required']; ?>"
        required
    >

    <br><br>

    <button type="submit">Update Reward</button>

</form>

</body>
</html>
