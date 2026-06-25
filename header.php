<?php
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smartbike</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="index.php">
            <img src="images/logo_smartbike.png" alt="Logo Smartbike">
        </a>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="produits.php">Nos vélos</a></li>
            <li><a href="apropos.php">À propos</a></li>
            <li><a href="contact.php">Contact</a></li>

            <?php if (is_logged_in()): ?>
                <li><span class="user-pill">Bonjour <?= e(current_user_name()) ?></span></li>
                <li><a href="deconnexion.php">Déconnexion</a></li>
            <?php else: ?>
                <li><a href="inscription.php">Inscription</a></li>
                <li><a href="connexion.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
