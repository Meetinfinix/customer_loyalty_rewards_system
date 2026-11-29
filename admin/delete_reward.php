
<?php
session_start();

require_once "../config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: rewards.php");
    exit;
}

$reward_id = (int)($_POST['id'] ?? 0);

if ($reward_id > 0) {

    $stmt = $conn->prepare("DELETE FROM rewards WHERE id = ?");
    $stmt->bind_param("i", $reward_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: rewards.php");
exit;
?>
