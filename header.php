<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pinterest Clone</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Pinterest Clone</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="explore.php">Explorar</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="upload.php">Postar</a>
            <a href="profile.php">Perfil</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Registrar</a>
        <?php endif; ?>
    </nav>
</header>
<main>
