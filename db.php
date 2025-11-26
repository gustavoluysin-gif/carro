<?php
$host = "localhost";
$db = "expressa";
$user = "root";
$pass = ""; // Se estiver usando XAMPP padrão, senha é vazia

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erro de conexão: " . $e->getMessage());
}
?>
