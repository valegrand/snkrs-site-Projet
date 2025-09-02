<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit;
}

$user = $_SESSION['utilisateur'];
$erreur = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $animal = $_POST['animal'];

    if (!empty($_POST['nouveau_mdp'])) {
        $mdp = password_hash($_POST['nouveau_mdp'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, mot_de_passe = ?, animal_prefere = ? WHERE id = ?");
        $stmt->execute([$nom, $email, $mdp, $animal, $user['id']]);
    } else {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, animal_prefere = ? WHERE id = ?");
        $stmt->execute([$nom, $email, $animal, $user['id']]);
    }

    // Mettre à jour la session
    $_SESSION['utilisateur']['nom'] = $nom;
    $_SESSION['utilisateur']['email'] = $email;
    $_SESSION['utilisateur']['animal'] = $animal;

    $success = "Vos informations ont bien été mises à jour.";
}
?>

<?php include("../includes/header.php"); ?>

<div class="form-container">
    <h2>Modifier mes informations</h2>

    <?php if ($success): ?>
        <p style="color: green"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        <input type="password" name="nouveau_mdp" placeholder="Nouveau mot de passe (laisser vide si inchangé)">
        <input type="text" name="animal" value="<?= htmlspecialchars($user['animal']) ?>" placeholder="Animal préféré" required>
        <button type="submit">Enregistrer</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
