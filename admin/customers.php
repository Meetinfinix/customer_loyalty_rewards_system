
<?php
session_start();

require_once "../config/db.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

// Fetch customers
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search != "") {
    $stmt = $conn->prepare(
        "SELECT * FROM customers
         WHERE name LIKE ? OR email LIKE ?
         ORDER BY id DESC"
    );

    $keyword = "%" . $search . "%";
    $stmt->bind_param("ss", $keyword, $keyword);
    $stmt->execute();
    $customers = $stmt->get_result();

} else {
    $customers = $conn->query(
        "SELECT * FROM customers ORDER BY id DESC"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Customers</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Manage Customers</h1>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="../admin_logout.php">Logout</a>
</p>

<hr>

<h2>Customer List</h2>

<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search by name or email"
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit">Search</button>
    <a href="customers.php">Reset</a>
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Loyalty Points</th>
        <th>Status</th>
        <th>Registered Date</th>
        <th>Actions</th>
        <th>Account Status</th>
    </tr>

    <?php if ($customers && $customers->num_rows > 0): ?>

        <?php while ($customer = $customers->fetch_assoc()): ?>

            <tr>
                <td><?php echo $customer['id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($customer['name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($customer['email']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?>
                </td>

                <td>
                    <?php echo $customer['loyalty_points'] ?? 0; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($customer['status'] ?? 'Active'); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($customer['created_at'] ?? 'N/A'); ?>
                </td>
                <td>
                    <a href="edit_customer.php?id=<?php echo $customer['id']; ?>">
                        Edit
                    </a>

                    |

                    <form method="POST" action="delete_customer.php"
                        style="display:inline;"
                        onsubmit="return confirm('Are you sure you want to delete this customer?');">

                        <input type="hidden" name="id"
                            value="<?php echo $customer['id']; ?>">

                        <button type="submit">Delete</button>

                    </form>
                </td>
                <td>
                    <form method="POST" action="update_customer_status.php">

                        <input type="hidden" name="id"
                            value="<?php echo $customer['id']; ?>">

                        <?php if ($customer['status'] == 'Active'): ?>

                            <input type="hidden" name="status" value="Inactive">
                            <button type="submit">Deactivate</button>

                        <?php else: ?>

                            <input type="hidden" name="status" value="Active">
                            <button type="submit">Activate</button>

                        <?php endif; ?>

                    </form>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">No customers found.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>
