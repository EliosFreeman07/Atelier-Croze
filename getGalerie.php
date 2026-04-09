<?php
// Connexion à la base de données
$pdo = new PDO('mysql:host=localhost;dbname=nom_bdd', 'utilisateur', 'motdepasse');

// Récupérer toutes les photos de la galerie
$stmt = $pdo->query("SELECT id, url_image, titre, description, prix FROM galerie");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Retourner les données en JSON
header('Content-Type: application/json');
echo json_encode($results);
?>
