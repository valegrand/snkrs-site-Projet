<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit;
}

include("../includes/header.php");

$idUser = $_SESSION['utilisateur']['id'];

// Récupère les commandes
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC");
$stmt->execute([$idUser]);
$commandes = $stmt->fetchAll();
?>

<div class="commandes-container">
    <h2>Mes commandes</h2>

    <?php if (empty($commandes)) : ?>
        <p>Vous n’avez encore passé aucune commande.</p>
    <?php else : ?>
        <?php foreach ($commandes as $commande) : ?>
            <div class="commande">
                <h3>Commande #<?= $commande['id'] ?> — <?= date("d/m/Y H:i", strtotime($commande['date_commande'])) ?></h3>
                <p><strong>Total :</strong> <?= number_format($commande['total'], 2, ',', ' ') ?> €</p>

                <ul>
                    <?php
                    $stmt2 = $pdo->prepare("
                        SELECT p.nom, cp.quantite, cp.prix, pa.taille
                        FROM commandes_produits cp
                        JOIN produits p ON cp.produit_id = p.id
                        LEFT JOIN panier pa ON pa.produit_id = p.id AND pa.utilisateur_id = ?
                        WHERE cp.commande_id = ?
                    ");
                    $stmt2->execute([$idUser, $commande['id']]);
                    $produits = $stmt2->fetchAll();

                    foreach ($produits as $prod) :
                    ?>
                        <li>
                            <?= htmlspecialchars($prod['nom']) ?> — 
                            <?= $prod['quantite'] ?>× <?= number_format($prod['prix'], 2, ',', ' ') ?> € 
                            <?= $prod['taille'] ? "(Taille : " . htmlspecialchars($prod['taille']) . ")" : "" ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>
