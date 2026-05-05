<?php
session_start();
include '../config/db.php';

$error = '';

if (isset($_POST['register'])) {
    $username = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);
        header("Location: /smartshop/index.php");
        exit();
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - SmartShop</title>
    <link rel="stylesheet" href="/smartshop/assets/style.css">
</head>
<body>

<div class="auth-box">
    <h2>🛒 Register</h2>
    <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register" type="submit">Register</button>
    </form>
    <br>
    <p>Already have account? <a href="/smartshop/index.php">Login</a></p>
</div>

</body>
</html>