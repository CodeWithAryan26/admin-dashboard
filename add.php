<?php
// Registered Email: aryan748003@gmail.com
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $price = htmlspecialchars(trim($_POST['price']));
    $quantity = htmlspecialchars(trim($_POST['quantity']));
    $category = htmlspecialchars(trim($_POST['category']));

    $sql = "INSERT INTO products (name, price, quantity, category)
            VALUES (:name, :price, :quantity, :category)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':quantity' => $quantity,
        ':category' => $category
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
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Add Product</h1>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Product Name"
            required
        >

        <input
            type="number"
            step="0.01"
            name="price"
            placeholder="Price"
            required
        >

        <input
            type="number"
            name="quantity"
            placeholder="Quantity"
            required
        >

        <input
            type="text"
            name="category"
            placeholder="Category"
            required
        >

        <button type="submit">Add Product</button>

    </form>

    <br>

    <a href="index.php" class="btn">← Back to Dashboard</a>

</div>

</body>
</html>