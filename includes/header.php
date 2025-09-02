<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNKRS</title>
    <link rel="stylesheet" href="/snkrs-site/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="wrapper"> <!-- ouverture wrapper -->
        <header>
            <h1>SNKRS</h1>
            <nav>
                <a href="/snkrs-site/index.php">Accueil</a>
                <a href="/snkrs-site/pages/produits.php">Produits</a>
                <a href="/snkrs-site/pages/panier.php">Panier</a>

               <?php if (isset($_SESSION['utilisateur'])): ?>
    <span>Bonjour, <?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?></span>
    <a href="/snkrs-site/pages/mon_compte.php">Mon compte</a>
    <a href="/snkrs-site/pages/deconnexion.php">Déconnexion</a>

                <?php else: ?>
                    <a href="/snkrs-site/pages/connexion.php">Connexion</a>
                    <a href="/snkrs-site/pages/inscription.php">Inscription</a>
                <?php endif; ?>
            </nav>
        </header>

        <main> <!-- ouverture main -->
