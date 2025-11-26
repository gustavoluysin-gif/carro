<?php
include "db.php";

$post_id = $_GET['post_id'] ?? null;
if(!$post_id){
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT c.id, c.comment, c.created_at, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id=? ORDER BY c.id ASC");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($comments);
?>
