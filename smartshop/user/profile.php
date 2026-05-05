<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$email = $_SESSION['user'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

$success = '';
$error = '';

if (isset($_POST['update'])) {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $new_password = $_POST['password'];

    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id");
        $stmt->execute([
            'username' => $new_username,
            'email' => $new_email,
            'password' => $hashed,
            'id' => $user['id']
        ]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
        $stmt->execute([
            'username' => $new_username,
            'email' => $new_email,
            'id' => $user['id']
        ]);
    }

    $_SESSION['user'] = $new_email;
    $success = "Profile updated successfully!";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $new_email]);
    $user = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="text-align:center; margin-top:50px;">

<h2>My Profile</h2>

<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>
<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="username" value="<?php echo $user['username']; ?>" placeholder="Name" required><br><br>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="New password (leave blank to keep)"><br><br>
    <button name="update" type="submit">Update Profile</button>
</form>

<br>
<a href="/smartshop/user/dashboard.php">Back to Dashboard</a>

</body>
</html>