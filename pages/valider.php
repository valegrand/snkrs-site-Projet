<?php
session_start();
include("../includes/config.php");
include("../includes/header.php");

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['utilisateur'])) {
    echo "<p>Veuillez vous connecter pour valider votre commande.</p>";
    include("../includes/footer.php");
    exit;
}

$idUser = $_SESSION['utilisateur']['id'];

// Récupère le panier
$stmt = $pdo->prepare("SELECT p.id, p.nom, p.prix, pa.quantite
                       FROM panier pa
                       JOIN produits p ON pa.produit_id = p.id
                       WHERE pa.utilisateur_id = ?");
$stmt->execute([$idUser]);
$panier = $stmt->fetchAll();

if (empty($panier)) {
    echo "<p>Votre panier est vide.</p>";
    include("../includes/footer.php");
    exit;
}

$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

// Si on a cliqué sur "Confirmer la commande"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Enregistre la commande
    $stmt = $pdo->prepare("INSERT INTO commandes (utilisateur_id, date_commande, total) VALUES (?, NOW(), ?)");
    $stmt->execute([$idUser, $total]);
    $commandeId = $pdo->lastInsertId();

    // Enregistre chaque produit
    foreach ($panier as $item) {
        $stmt = $pdo->prepare("INSERT INTO commandes_produits (commande_id, produit_id, quantite, prix) VALUES (?, ?, ?, ?)");
        $stmt->execute([$commandeId, $item['id'], $item['quantite'], $item['prix']]);
    }

    // Vide le panier
    $stmt = $pdo->prepare("DELETE FROM panier WHERE utilisateur_id = ?");
    $stmt->execute([$idUser]);

    echo "<p>✅ Commande confirmée ! Merci pour votre achat.</p>";
    include("../includes/footer.php");
    exit;
}
?>

<div class="valider-container">
    <h2>Récapitulatif de votre commande</h2>

    <ul class="panier-liste">
        <?php foreach ($panier as $item): ?>
            <li>
                <strong><?= htmlspecialchars($item['nom']) ?></strong><br>
                Quantité : <?= $item['quantite'] ?> × <?= number_format($item['prix'], 2, ',', ' ') ?> €
                = <?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> €
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="panier-total"><strong>Total : <?= number_format($total, 2, ',', ' ') ?> €</strong></p>

    <form action="checkout.php" method="POST">
        <button type="submit" class="btn-stripe">Payer en ligne avec Stripe</button>
    </form>
</div>



<?php include("../includes/footer.php"); ?>
