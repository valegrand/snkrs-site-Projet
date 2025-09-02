<?php
session_start();
include("../includes/config.php");

if (!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit;
