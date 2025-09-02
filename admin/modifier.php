<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $prix = $_POST['prix'];
    $img = $_POST['image'];

    $stmt = $pdo->prepare("UPDATE produits SET nom = ?, description = ?, prix = ?, image = ? WHERE id = ?");
    $stmt->execute([$nom, $desc, $prix, $img, $id]);

    header("Location: dashboard.php");
    exit;
}
?>

<h2>Modifier un produit</h2>
<form method="POST">
    <input name="nom" value="<?= htmlspecialchars($produit['nom']) ?>"><br>
    <textarea name="description"><?= htmlspecialchars($produit['description']) ?></textarea><br>
    <input name="prix" value="<?= $produit['prix'] ?>" type="number" step="0.01"><br>
    <input name="image" value="<?= htmlspecialchars($produit['image']) ?>"><br>
    <button type="submit">Enregistrer</button>
</form>
