<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /smartshop/index.php");
    exit();
}

// Get stats
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$tasks_count = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();

// Get all users
$stmt = $pdo->prepare("SELECT * FROM users");
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:30px;">

<h2>Admin Dashboard</h2>

<a href="/smartshop/admin/users.php">Manage Users</a> |
<a href="/smartshop/product/list.php">Products</a> |
<a href="/smartshop/auth/logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Total Users</th>
        <th>Total Products</th>
        <th>Total Tasks</th>
    </tr>
    <tr>
        <td><?php echo $users_count; ?></td>
        <td><?php echo $products_count; ?></td>
        <td><?php echo $tasks_count; ?></td>
    </tr>
</table>

<br>

<h3>Recent Users</h3>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?php echo $user['id']; ?></td>
        <td><?php echo htmlspecialchars($user['username']); ?></td>
        <td><?php echo htmlspecialchars($user['email']); ?></td>
        <td>
            <a href="/smartshop/admin/users.php?edit=<?php echo $user['id']; ?>">Edit</a> |
            <a href="/smartshop/admin/users.php?delete=<?php echo $user['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>