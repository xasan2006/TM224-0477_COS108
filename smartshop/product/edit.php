<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /smartshop/index.php");
    exit();
}

$id = $_GET['id'];
$error = '';

// Get product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: /smartshop/product/list.php");
    exit();
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    try {
        $stmt = $pdo->prepare("UPDATE products SET name = :name, description = :description, price = :price WHERE id = :id");
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'id' => $id
        ]);
        header("Location: /smartshop/product/list.php");
        exit();
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:30px; text-align:center;">

<h2>Edit Product</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required><br><br>
    <textarea name="description" rows="4" cols="30"><?php echo htmlspecialchars($product['description']); ?></textarea><br><br>
    <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required><br><br>
    <button name="update" type="submit">Update Product</button>
    <br><br>
    <a href="/smartshop/product/list.php">Cancel</a>
</form>

</body>
</html>