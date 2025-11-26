<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    die("Usuário não logado");
}

$user_id = $_SESSION['user_id'];

$username = $_POST['username'] ?? null;
$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

// Atualiza foto de perfil se enviada
if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
    $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
    $filename = time()."_profile.".$ext;
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../uploads/".$filename);
    $stmt = $pdo->prepare("UPDATE users SET profile_pic=? WHERE id=?");
    $stmt->execute([$filename, $user_id]);
}

// Atualiza username e email
if($username && $email){
    $stmt = $pdo->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $stmt->execute([$username, $email, $user_id]);
}

// Atualiza senha se preenchida
if($password){
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->execute([$hash, $user_id]);
}

echo "Perfil atualizado com sucesso!";
?>
