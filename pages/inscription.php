<?php
session_start();
include("../includes/config.php");

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage & validation
    $nom    = filter_var(trim($_POST['nom']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email  = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $mdp    = $_POST['mot_de_passe']; // pas de nettoyage ici
    $animal = filter_var(trim($_POST['animal']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Vérification des champs
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($nom) < 2) {
        $erreur = "Le nom est trop court.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif (strlen($animal) < 2) {
        $erreur = "Merci d’indiquer un animal valide.";
    } else {
        // Vérifier si l’email est déjà utilisé
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            // Hash du mot de passe
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

            // Insertion sécurisée
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, animal_prefere) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $mdp_hash, $animal]);

            header("Location: connexion.php");
            exit;
        }
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="form-container">
    <h2>Inscription</h2>

    <?php if (!empty($erreur)): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        <input type="text" name="animal" placeholder="Animal préféré" required>
        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</div>

<?php include("../includes/footer.php"); ?>
