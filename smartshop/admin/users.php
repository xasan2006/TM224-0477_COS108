<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /smartshop/index.php");
    exit();
}

$error = '';
$success = '';

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $success = "User deleted!";
}

// Add user
if (isset($_POST['add'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);
        $success = "User added!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Edit user
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'id' => $id
    ]);
    $success = "User updated!";
}

// Get edit user
$edit_user = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $_GET['edit']]);
    $edit_user = $stmt->fetch();
}

// Get all users
$stmt = $pdo->prepare("SELECT * FROM users");
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:30px;">

<h2>Manage Users</h2>

<a href="/smartshop/admin/dashboard.php">Back to Admin</a> |
<a href="/smartshop/auth/logout.php">Logout</a>

<br><br>

<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>
<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

<!-- Add User -->
<h3>Add New User</h3>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button name="add" type="submit">Add User</button>
</form>

<br>

<!-- Edit User -->
<?php if ($edit_user): ?>
<h3>Edit User</h3>
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $edit_user['id']; ?>">
    <input type="text" name="username" value="<?php echo htmlspecialchars($edit_user['username']); ?>" required><br><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($edit_user['email']); ?>" required><br><br>
    <button name="update" type="submit">Update User</button>
    <a href="/smartshop/admin/users.php">Cancel</a>
</form>
<br>
<?php endif; ?>

<!-- Users Table -->
<h3>All Users</h3>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php foreach ($users as $row): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td>
            <a href="/smartshop/admin/users.php?edit=<?php echo $row['id']; ?>">Edit</a> |
            <a href="/smartshop/admin/users.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>