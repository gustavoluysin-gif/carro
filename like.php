<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'] ?? null;
$post_id = $_POST['post_id'] ?? null;

if(!$user_id || !$post_id){
    die("Erro");
}

// Atualiza likes
$stmt = $pdo->prepare("UPDATE posts SET likes = likes + 1 WHERE id = ?");
$stmt->execute([$post_id]);

header("Location: ../index.html");
exit;
?>
