<?php
session_start();
require_once('../vendor/autoload.php'); // si tu utilises Composer
include("../includes/config.php");

\Stripe\Stripe::setApiKey('sk_test_51RYFdMLEFBjymqMABBDctWB3Ox3kZSBmmhdcryfSF9QKptAdgy8A3AhAdtIJxWAmwyck63PLciLkntyG5o3TNxKF00VSHQN7gy'); // ta clé secrète ici

if (!isset($_SESSION['utilisateur'])) {
    header('Location: connexion.php');
    exit;
}

$idUser = $_SESSION['utilisateur']['id'];

// Récupérer les produits du panier
$stmt = $pdo->prepare("SELECT p.nom, p.prix, pa.quantite 
                       FROM panier pa 
                       JOIN produits p ON pa.produit_id = p.id 
                       WHERE pa.utilisateur_id = ?");
$stmt->execute([$idUser]);
$panier = $stmt->fetchAll();

if (empty($panier)) {
    die('Panier vide');
}

$line_items = [];

foreach ($panier as $item) {
    $line_items[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => $item['nom'],
            ],
            'unit_amount' => $item['prix'] * 100, // en centimes
        ],
        'quantity' => $item['quantite'],
    ];
}

// Créer une session Stripe
$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => $line_items,
    'mode' => 'payment',
    'success_url' => 'http://localhost/snkrs-site/pages/success.php',
    'cancel_url' => 'http://localhost/snkrs-site/pages/cancel.php',
]);

header("Location: " . $session->url);
exit;
