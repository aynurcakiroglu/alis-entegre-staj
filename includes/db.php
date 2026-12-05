<?php
$host = "localhost";
$dbname = "alis_entegre_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Sistem şu an geçici olarak hizmet veremiyor. Lütfen daha sonra tekrar deneyin.");
}
?>