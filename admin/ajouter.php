<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $prix = $_POST['prix'];
    $img = $_POST['image'];

    $stmt = $pdo->prepare("INSERT INTO produits (nom, description, prix, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $desc, $prix, $img]);

    header("Location: dashboard.php");
    exit;
}
?>

<h2>Ajouter un produit</h2>
<form method="POST">
    <input name="nom" placeholder="Nom" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input name="prix" placeholder="Prix" type="number" step="0.01" required><br>
    <input name="image" placeholder="Nom de l'image (ex: airmax.jpg)" required><br>
    <button type="submit">Ajouter</button>
</form>
