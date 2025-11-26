<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    die("Usuário não logado");
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'] ?? null;
$comment = $_POST['comment'] ?? null;

if(!$post_id || !$comment){
    die("Dados inválidos");
}

$stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
$stmt->execute([$post_id, $user_id, $comment]);

echo "Comentário adicionado!";
?>
