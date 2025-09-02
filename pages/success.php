<?php
session_start();
include("../includes/config.php");

$idUser = $_SESSION['utilisateur']['id'] ?? null;

if ($idUser) {
    // Calcul total et enregistrement commande
    $stmt = $pdo->prepare("SELECT p.id, p.prix, pa.quantite FROM panier pa JOIN produits p ON pa.produit_id = p.id WHERE pa.utilisateur_id = ?");
    $stmt->execute([$idUser]);
    $panier = $stmt->fetchAll();

    $total = 0;
    foreach ($panier as $item) {
        $total += $item['prix'] * $item['quantite'];
    }

    $stmt = $pdo->prepare("INSERT INTO commandes (utilisateur_id, date_commande, total) VALUES (?, NOW(), ?)");
    $stmt->execute([$idUser, $total]);
    $commandeId = $pdo->lastInsertId();

    foreach ($panier as $item) {
        $stmt = $pdo->prepare("INSERT INTO commandes_produits (commande_id, produit_id, quantite, prix) VALUES (?, ?, ?, ?)");
        $stmt->execute([$commandeId, $item['id'], $item['quantite'], $item['prix']]);
    }

    $stmt = $pdo->prepare("DELETE FROM panier WHERE utilisateur_id = ?");
    $stmt->execute([$idUser]);
}

echo "<h2>✅ Paiement réussi ! Merci pour votre commande.</h2>";
