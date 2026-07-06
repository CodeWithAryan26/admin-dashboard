<?php
// Registered Email: aryan748003@gmail.com

$host = "localhost";
$dbname = "admin_dashboard";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>