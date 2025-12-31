<?php
header('Content-Type: application/json'); // Pour indiquer qu'on renvoie du JSON

include 'config.php'; // le lien vers le fishier config.php

// Vérifie que les données existent
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
    exit;
}

// Récupération des données
$nom = $_POST['name'] ?? '';
$prenom = $_POST['first_name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$username = $_POST['username'] ?? '';
$telephone = $_POST['phone'] ?? '';
$adresse = $_POST['address'] ?? '';
$date_naissance = $_POST['birth_date'] ?? '';
$genre = $_POST['gender'] ?? '';
$ville = $_POST['city'] ?? '';
$code_postal = $_POST['postal_code'] ?? '';
$pays = $_POST['country'] ?? '';
$preferences = $_POST['notification_preferences'] ?? '';
$carte = $_POST['credit_card_number'] ?? '';
$date_exp = $_POST['credit_card_expiry'] ?? '';
$cvc = $_POST['credit_card_cvc'] ?? '';
$newsletter = isset($_POST['newsletter']) ? 1 : 0;
$conditions = isset($_POST['terms']) ? 1 : 0;

// Hachage du mot de passe
$mot_de_passe_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO utilisateurs 
  (nom, prenom, email, mot_de_passe, nom_utilisateur, telephone, adresse, date_naissance, genre, ville, code_postal, pays, preferences_notification, numero_carte, date_expiration, code_cvc, newsletter, accepte_conditions)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssssssssssssii",
  $nom, $prenom, $email, $mot_de_passe_hash, $username, $telephone, $adresse, $date_naissance,
  $genre, $ville, $code_postal, $pays, $preferences, $carte, $date_exp, $cvc, $newsletter, $conditions
);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
header("Location: ../Vue/modeles.php");
exit();

?>
