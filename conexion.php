<?php
$host = "127.0.0.1";
$db = "campo";
$user = "phpuser";
$pass = "Password123,";
 
//Se crea la conexión entre PHP y la base de datos
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}    
