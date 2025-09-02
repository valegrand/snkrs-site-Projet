<!-- includes/config.php -->
<?php
$host = 'localhost';
$dbname = 'snkrs';
$user = 'root';
$pass = ''; // mot de passe vide si tu n'en as pas mis

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Activer les erreurs PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
