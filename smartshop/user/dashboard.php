<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$user_email = $_SESSION['user'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $user_email]);
$user_data = $stmt->fetch();
$user_id = $user_data['id'];

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['desc'];

    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, status) VALUES (:user_id, :title, :desc, 'Pending')");
    $stmt->execute([
        'user_id' => $user_id,
        'title' => $title,
        'desc' => $desc
    ]);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $stmt = $pdo->prepare("UPDATE tasks SET status = 'Done' WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$tasks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="../assets/script.js"></script>
</head>
<body>

<h2>Dashboard</h2>
<a href="/smartshop/auth/logout.php">Logout</a> |
<a href="/smartshop/user/profile.php">Profile</a>

<form method="POST" onsubmit="return validateForm()">
    <input type="text" name="title" id="title" placeholder="Task title"><br><br>
    <input type="text" name="desc" placeholder="Description"><br><br>
    <button name="add" type="submit">Add Task</button>
</form>

<table border="1">
    <tr><th>Title</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($tasks as $row) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo $row['status']; ?></td>
        <td>
            <a href="?done=<?php echo $row['id']; ?>">Done</a>
            <a href="../product/edit.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>