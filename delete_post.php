<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    die("Usuário não logado");
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'] ?? null;

if(!$post_id){
    die("Post inválido");
}

// Verifica se o post pertence ao usuário
$stmt = $pdo->prepare("SELECT image FROM posts WHERE id=? AND user_id=?");
$stmt->execute([$post_id, $user_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$post){
    die("Post não encontrado ou não pertence a você");
}

// Remove arquivo do servidor
if(file_exists("../uploads/".$post['image'])){
    unlink("../uploads/".$post['image']);
}

// Exclui do banco
$stmt = $pdo->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
$stmt->execute([$post_id, $user_id]);

echo "Post excluído com sucesso!";
?>
