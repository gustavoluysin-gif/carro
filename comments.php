<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'] ?? null;
$post_id = $_POST['post_id'] ?? null;
$comment = $_POST['comment'] ?? null;

if(!$user_id || !$post_id || !$comment){
    die("Dados inválidos");
}

$stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
$stmt->execute([$post_id, $user_id, $comment]);

header("Location: ../post.html?id=$post_id");
exit;
?>
