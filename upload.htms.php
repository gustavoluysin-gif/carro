<?php
session_start();
include "includes/db.php";

if(isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $desc = $_POST['description'];
    $tags = $_POST['tags'];
    $file = $_FILES['image'];

    $filename = time() . "_" . $file['name'];
    move_uploaded_file($file['tmp_name'], "uploads/" . $filename);

    $stmt = $pdo->prepare("INSERT INTO posts (user_id, image, description, tags) VALUES (?,?,?,?)");
    $stmt->execute([$user_id, $filename, $desc, $tags]);
    header("Location: index.php");
}
?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <input type="text" name="description" placeholder="Descrição">
    <input type="text" name="tags" placeholder="Tags separadas por vírgula">
    <button type="submit" name="submit">Postar</button>
</form>
