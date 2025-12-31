<?php
// Connexion à la base de données
$serveur = "localhost";
$utilisateur = "root";  // identifiant MySQL (par défaut : root sous XAMPP)
$mot_de_passe = "";     // mot de passe MySQL (souvent vide sous XAMPP)
$base_de_donnees = "aerobadge"; // nom de la base de données (dans phpMyAdmin)

// Connexion à MySQL
$conn = new mysqli($serveur, $utilisateur, $mot_de_passe, $base_de_donnees);

// Vérifie si la connexion a échoué
if ($conn->connect_error) {
    die("❌ Échec de la connexion : " . $conn->connect_error);
}

// Force l’encodage UTF-8 
$conn->set_charset("utf8mb4");
?>
