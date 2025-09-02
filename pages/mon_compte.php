<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit;
}

include("../includes/header.php");

$user = $_SESSION['utilisateur'];
?>

<div class="compte-container">
    <h2>Mon compte</h2>

    <p><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Animal préféré :</strong> <?= htmlspecialchars($user['animal']) ?></p>


    <div class="compte-actions">
        <a href="mes_commandes.php" class="btn-mon-compte">📦 Mes commandes</a>
        <a href="modifier_infos.php" class="btn-mon-compte">✏️ Modifier mes infos</a>
        <a href="deconnexion.php" class="btn-mon-compte">🚪 Déconnexion</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
