<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Palestra</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <a href="corsi.php">Corsi</a>
    <?php if (isLoggedIn()): ?>
        <a href="profilo.php">Profilo</a>
        <a href="logout.php">Logout (<?php echo escape($_SESSION['nome']); ?>)</a>
        <?php if (isAdmin()): ?>
            <a href="admin.php">Admin</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="registrazione.php">Registrati</a>
    <?php endif; ?>
</nav>
<div class="container"></div>