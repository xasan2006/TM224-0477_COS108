<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /smartshop/index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: /smartshop/product/list.php");
exit();
?>