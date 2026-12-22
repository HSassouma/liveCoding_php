
<?php

$host = "localhost";
$dbname = "meta_admin";
$username = "root";
$password = "1234";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

