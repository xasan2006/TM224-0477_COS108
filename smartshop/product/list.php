<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /smartshop/index.php");
    exit();
}

// Search functionality
$search = '';
$where = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $where = "WHERE name LIKE :search OR description LIKE :search";
}

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :search1 OR description LIKE :search2");
    $stmt->execute([
        'search1' => '%' . $search . '%',
        'search2' => '%' . $search . '%'
    ]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products");
    $stmt->execute();
}
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products - SmartShop</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:30px;">

<h2>Products</h2>

<a href="/smartshop/user/dashboard.php">Dashboard</a> |
<a href="/smartshop/product/add.php">Add Product</a> |
<a href="/smartshop/auth/logout.php">Logout</a>

<br><br>

<form method="GET">
    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products...">
    <button type="submit">Search</button>
    <a href="/smartshop/product/list.php">Clear</a>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Action</th>
    </tr>
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $row): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td>$<?php echo $row['price']; ?></td>
            <td>
                <a href="/smartshop/product/edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                <a href="/smartshop/product/delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4">No products found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>