<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaming Boole</title>
    <link rel="icon" href="assets/images/faccion-32x32.png">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="manifest" href="assets/manifest.json">
</head>
<body>
<header>
    <div class="logo">
        <img src="assets/images/logo-400x400.png" alt="Gaming Boole">
        <h1>Gaming Boole</h1>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="posts.php">Posts</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php">Perfil</a></li>
                <li><a href="logout.php">Cerrar sesión</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Registro</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main>