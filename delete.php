<?php
// Registered Email: aryan748003@gmail.com

require 'db.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = "DELETE FROM products WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);
}

header("Location: index.php");
exit;
?>