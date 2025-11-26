<?php
include "db.php";

// Puxa todos os posts com o username do autor
$stmt = $pdo->prepare("
    SELECT posts.id, posts.image, posts.description, posts.tags, posts.likes, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
");
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($posts);
?>

