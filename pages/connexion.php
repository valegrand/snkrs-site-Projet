<?php
session_start();
include("../includes/config.php");

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des champs
    $email  = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $mdp    = $_POST['mot_de_passe']; // pas de filtre ici
    $animal = filter_var(trim($_POST['animal']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Email invalide.";
    } elseif (strlen($animal) < 2) {
        $erreur = "Merci d’indiquer un animal préféré valide.";
    } else {
        // Récupération de l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe']) && strtolower($animal) === strtolower($user['animal_prefere'])) {
            $_SESSION['utilisateur'] = [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'email' => $user['email'],
                'animal' => $user['animal_prefere']
            ];
            header("Location: ../index.php");
            exit;
        } else {
            $erreur = "Identifiants incorrects ou mauvais animal préféré.";
        }
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="form-container">
    <h2>Connexion</h2>

    <?php if (!empty($erreur)): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        <input type="text" name="animal" placeholder="Animal préféré" required>
        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

<?php include("../includes/footer.php"); ?>
