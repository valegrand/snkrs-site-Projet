<?php
session_start();
include("../includes/config.php");
include("../includes/header.php");

// 🔍 Filtres
$marque = $_GET['marque'] ?? '';
$prix_max = $_GET['prix_max'] ?? '';

$query = "SELECT * FROM produits WHERE 1=1";
$params = [];

if (!empty($marque)) {
    $query .= " AND nom LIKE ?";
    $params[] = "%$marque%";
}

if (!empty($prix_max)) {
    $query .= " AND prix <= ?";
    $params[] = $prix_max;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$produits = $stmt->fetchAll();
?>

<div class="produits-header">
    <h2>Nos produits</h2>
    <p>Explorez notre sélection de sneakers tendances.</p>
</div>

<!-- 🔽 Filtres -->
<div class="filtres">
    <form method="GET" class="filtre-form">
        <label for="marque">Marque :</label>
        <select name="marque" id="marque">
            <option value="">Toutes</option>
            <option value="Nike" <?= ($marque === 'Nike') ? 'selected' : '' ?>>Nike</option>
            <option value="Adidas" <?= ($marque === 'Adidas') ? 'selected' : '' ?>>Adidas</option>
            <option value="New Balance" <?= ($marque === 'New Balance') ? 'selected' : '' ?>>New Balance</option>
        </select>

        <label for="prix_max">Prix max (€) :</label>
        <input type="number" name="prix_max" id="prix_max" value="<?= htmlspecialchars($prix_max) ?>" min="0" step="1">

        <button type="submit">Filtrer</button>
    </form>
</div>

<!-- 🛍️ Catalogue -->
<div class="catalogue">
    <?php foreach ($produits as $produit): ?>
        <div class="produit">
            <a href="produit.php?id=<?= $produit['id'] ?>">
                <img src="/snkrs-site/assets/img/<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
            </a>

            <h3><?= htmlspecialchars($produit['nom']) ?></h3>
            <p><?= htmlspecialchars($produit['description']) ?></p>
            <strong><?= number_format($produit['prix'], 2, ',', ' ') ?> €</strong>

            <form method="POST" action="ajouter_panier.php">
                <input type="hidden" name="id" value="<?= $produit['id'] ?>">

                <label for="taille">Taille :</label>
                <select name="taille" required>
                    <option value="">Choisir...</option>
                    <?php for ($i = 36; $i <= 44; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>

                <button type="submit" class="ajouter-panier">Ajouter au panier</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php include("../includes/footer.php"); ?>
