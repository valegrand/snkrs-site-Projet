<?php
session_start();
include("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['utilisateur'])) {
    $idProduit = $_POST['id'];
    $taille = $_POST['taille'];
    $idUser = $_SESSION['utilisateur']['id'];

    // Vérifie si le même produit avec la même taille existe déjà dans le panier
    $stmt = $pdo->prepare("SELECT * FROM panier WHERE utilisateur_id = ? AND produit_id = ? AND taille = ?");
    $stmt->execute([$idUser, $idProduit, $taille]);
    $existe = $stmt->fetch();

    if ($existe) {
        // Si déjà présent, on incrémente la quantité
        $stmt = $pdo->prepare("UPDATE panier SET quantite = quantite + 1 WHERE id = ?");
        $stmt->execute([$existe['id']]);
    } else {
        // Sinon on l'ajoute
        $stmt = $pdo->prepare("INSERT INTO panier (utilisateur_id, produit_id, taille, quantite) VALUES (?, ?, ?, 1)");
        $stmt->execute([$idUser, $idProduit, $taille]);
    }
}

// Redirection vers le panier
header("Location: panier.php");
exit;
