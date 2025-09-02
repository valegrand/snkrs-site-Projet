<?php
session_start();
include("../includes/config.php");
include("../includes/header.php");

// Vérification connexion utilisateur
if (!isset($_SESSION['utilisateur'])) {
    //include("../includes/header.php");
    ?>
    <div class="connexion-necessaire">
        <h2>Panier inaccessible</h2>
        <p>Veuillez vous connecter pour accéder à votre panier.</p>
        <a href="connexion.php" class="btn-connexion">Se connecter</a>
    </div>
    <?php
    include("../includes/footer.php");
    exit;
}


$idUser = $_SESSION['utilisateur']['id'];

// ➤ Supprimer un produit du panier
if (isset($_GET['supprimer'])) {
    $idProduit = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM panier WHERE utilisateur_id = ? AND produit_id = ?");
    $stmt->execute([$idUser, $idProduit]);
    header("Location: panier.php");
    exit;
}

// ➤ Mettre à jour les quantités
if (isset($_POST['maj_quantites']) && isset($_POST['quantites'])) {
    foreach ($_POST['quantites'] as $idProduit => $quantite) {
        $quantite = (int)$quantite;
        if ($quantite > 0) {
            $stmt = $pdo->prepare("UPDATE panier SET quantite = ? WHERE utilisateur_id = ? AND produit_id = ?");
            $stmt->execute([$quantite, $idUser, $idProduit]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM panier WHERE utilisateur_id = ? AND produit_id = ?");
            $stmt->execute([$idUser, $idProduit]);
        }
    }
    header("Location: panier.php");
    exit;
}

// ➤ Récupérer les articles du panier pour affichage
$stmt = $pdo->prepare("SELECT p.nom, p.prix, pa.quantite, pa.taille, p.id
                       FROM panier pa
                       JOIN produits p ON pa.produit_id = p.id
                       WHERE pa.utilisateur_id = ?");

$stmt->execute([$idUser]);
$articles = $stmt->fetchAll();
?>

<div class="panier-container">
    <h2>Votre panier</h2>

    <?php if (empty($articles)) : ?>
        <p>Votre panier est vide.</p>
    <?php else : ?>
        <form method="post" action="panier.php">
            <ul class="panier-liste">
                <?php 
                $total = 0;
                foreach ($articles as $a) : 
                    $sousTotal = $a['prix'] * $a['quantite'];
                    $total += $sousTotal;
                ?>
                    <li>
    <strong><?= htmlspecialchars($a['nom']) ?></strong><br>
    Taille : <?= htmlspecialchars($a['taille']) ?><br>
    Quantité : 
    <input type="number" name="quantites[<?= $a['id'] ?>][<?= $a['taille'] ?>]" value="<?= $a['quantite'] ?>" min="1" style="width: 50px;">
    x <?= number_format($a['prix'], 2, ',', ' ') ?> € 
    = <?= number_format($a['prix'] * $a['quantite'], 2, ',', ' ') ?> €
    <a href="panier.php?supprimer=<?= $a['id'] ?>&taille=<?= $a['taille'] ?>" class="supprimer-lien">Supprimer</a>
</li>

                <?php endforeach; ?>
            </ul>

            <p class="panier-total"><strong>Total : <?= number_format($total, 2, ',', ' ') ?> €</strong></p>

            <button type="submit" name="maj_quantites">Mettre à jour le panier</button>
        </form>

        <p style="margin-top: 20px;">
            <a href="valider.php" class="btn-valider">👉 Valider ma commande</a>
        </p>
    <?php endif; ?>
</div>


<?php include("../includes/footer.php"); ?>
