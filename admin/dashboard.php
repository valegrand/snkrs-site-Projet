<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Liste des produits
$stmt = $pdo->query("SELECT * FROM produits");
$produits = $stmt->fetchAll();
?>

<h2>Gestion des produits</h2>
<a href="ajouter.php">➕ Ajouter un produit</a>
<table border="1" cellpadding="10">
    <tr>
        <th>Nom</th><th>Prix</th><th>Actions</th>
    </tr>
    <?php foreach ($produits as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['nom']) ?></td>
        <td><?= number_format($p['prix'], 2, ',', ' ') ?> €</td>
        <td>
            <a href="modifier.php?id=<?= $p['id'] ?>">✏️ Modifier</a> |
            <a href="supprimer.php?id=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?')">🗑️ Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
