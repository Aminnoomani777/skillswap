<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: test-login.php');
    exit;
}

$username = $_SESSION['username'] ?? '';
$credits  = $_SESSION['credits'] ?? 0;
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord — Skillswap</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 560px; margin: 2rem auto; padding: 0 1rem; }
        a { color: #06c; }
    </style>
</head>
<body>
    <h1>Bienvenue, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></h1>
    <p>Crédits : <strong><?php echo htmlspecialchars((string) $credits, ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <p><a href="logout.php">Déconnexion</a></p>
</body>
</html>
