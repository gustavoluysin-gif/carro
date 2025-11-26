<?php
include "includes/db.php";

$posts = $pdo->query("SELECT posts.*, users.username, users.profile_pic FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");

$data = [];
while($post = $posts->fetch(PDO::FETCH_ASSOC)){
    $data[] = $post;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
