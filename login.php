<?php
session_start();
include "db.php";

$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

if(!$email || !$password){
    die("Preencha todos os campos");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['password'])){
    $_SESSION['user_id'] = $user['id'];
    header("Location: ../index.html");
    exit;
} else {
    echo "Email ou senha inválidos";
}
?>
