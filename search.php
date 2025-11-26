<?php
include "db.php";

$tags = $_GET['tags'] ?? '';
$tags = trim($tags);

if($tags){
    // Busca posts que contenham qualquer tag
    $stmt = $pdo->prepare("
        SELECT posts.id, posts.image, posts.description, posts.tags, posts.likes, users.username
        FROM posts
        JOIN users ON posts.user_id = users.id
        WHERE posts.tags LIKE ?
        ORDER BY posts.created_at DESC
    ");
    $stmt->execute(["%$tags%"]);
} else {
    // Retorna todos os posts se nenhum filtro
    $stmt = $pdo->prepare("
        SELECT posts.id, posts.image, posts.description, posts.tags, posts.likes, users.username
        FROM posts
        JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
    ");
    $stmt->execute();
}

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($posts);
?>
