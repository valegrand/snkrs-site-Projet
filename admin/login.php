<?php
session_start();
include("../includes/config.php");

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $mdp = $_POST['mot_de_passe'];

    // Requête pour chercher l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    // Vérifie si l'utilisateur existe + mot de passe valide + email exact
    if ($admin && password_verify($mdp, $admin['mot_de_passe']) && $admin['email'] === 'admin@snkrs.com') {
        $_SESSION['admin'] = $admin;
        header("Location: dashboard.php");
        exit;
    } else {
        $erreur = "Identifiants incorrects ou non autorisés.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="/snkrs-site/assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Connexion Admin</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email admin" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>

        <?php if (!empty($erreur)): ?>
            <p class="form-erreur"><?= $erreur ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
