<?php
// Registered Email: aryan748003@gmail.com
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $price = htmlspecialchars(trim($_POST['price']));
    $quantity = htmlspecialchars(trim($_POST['quantity']));
    $category = htmlspecialchars(trim($_POST['category']));

    $sql = "UPDATE products
            SET name = :name,
                price = :price,
                quantity = :quantity,
                category = :category
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':quantity' => $quantity,
        ':category' => $category,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Product</h1>

    <form method="POST">

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($product['name']) ?>"
            required
        >

        <input
            type="number"
            step="0.01"
            name="price"
            value="<?= htmlspecialchars($product['price']) ?>"
            required
        >

        <input
            type="number"
            name="quantity"
            value="<?= htmlspecialchars($product['quantity']) ?>"
            required
        >

        <input
            type="text"
            name="category"
            value="<?= htmlspecialchars($product['category']) ?>"
            required
        >

        <button type="submit">Update Product</button>

    </form>

    <br>

    <a href="index.php" class="btn">←