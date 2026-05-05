<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /smartshop/index.php");
    exit();
}

$error = '';

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    if (empty($name) || empty($price)) {
        $error = "Name and price are required!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price) VALUES (:name, :description, :price)");
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'price' => $price
            ]);
            header("Location: /smartshop/product/list.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:30px; text-align:center;">

<h2>Add Product</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Product name" required><br><br>
    <textarea name="description" placeholder="Description" rows="4" cols="30"></textarea><br><br>
    <input type="number" name="price" placeholder="Price" step="0.01" required><br><br>
    <button name="add" type="submit">Add Product</button>
    <br><br>
    <a href="/smartshop/product/list.php">Back to Products</a>
</form>

</body>
</html>