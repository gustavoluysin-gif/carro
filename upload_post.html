<?php
session_start();
include "db.php";

// Supondo que o usuário esteja logado e tenha id em $_SESSION['user_id']
$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    die("Usuário não logado");
}

if(isset($_FILES['image'])){
    $image = $_FILES['image'];
    $imageName = time() . '_' . $image['name'];
    $target = "../uploads/" . $imageName;

    if(move_uploaded_file($image['tmp_name'], $target)){
        $description = $_POST['description'] ?? '';
        $tags = $_POST['tags'] ?? '';

        $stmt = $pdo->prepare("INSERT INTO posts (user_id, image, description, tags) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $imageName, $description, $tags]);

        header("Location: ../index.html");
        exit;
    } else {
        echo "Erro ao enviar imagem.";
    }
} else {
    echo "Nenhuma imagem selecionada.";
}
?>
