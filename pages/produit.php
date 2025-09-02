<?php
session_start();
include("../includes/config.php");

if (!isset($_GET['id'])) {
    header("Location: produits.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    echo "Produit introuvable.";
    exit;
}

include("../includes/header.php");
?>

<div class="fiche-produit">
    <img src="/snkrs-site/assets/img/<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">

    <div class="fiche-details">
        <h2><?= htmlspecialchars($produit['nom']) ?></h2>
        <p><?= htmlspecialchars($produit['description']) ?></p>
        <p><strong>Prix :</strong> <?= number_format($produit['prix'], 2, ',', ' ') ?> €</p>
        <p><strong>Disponibilité :</strong> En stock</p>

        <form method="POST" action="ajouter_panier.php">
            <input type="hidden" name="id" value="<?= $produit['id'] ?>">

            <label for="taille">Choisir une taille :</label>
            <select name="taille" required>
                <option value="">Sélectionner</option>
                <?php for ($i = 36; $i <= 44; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="ajouter-panier">Ajouter au panier</button>
        </form>

        <div class="avis">
            <h3>⭐ Avis clients</h3>
            <ul>
                <li>✅ Très confortable ! – Julien</li>
                <li>❤️ Design au top, je recommande – Sarah</li>
                <li>🛍️ Reçues rapidement, taille parfaite – Mehdi</li>
            </ul>
        </div>
    </div>
</div>

<div style="margin-top: 30px;">
    <a href="produits.php" class="btn-retour">⬅️ Retour au catalogue</a>
</div>

<?php include("../includes/footer.php"); ?>
