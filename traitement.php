<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "mktech";

// Connexion
$conn = new mysqli($host, $user, $password, $dbname);

// Vérifier connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Vérifier si formulaire envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Requête préparée (sécurisée)
    $stmt = $conn->prepare("INSERT INTO contacts (nom, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nom, $email, $message);

    if ($stmt->execute()) {
        echo "Message envoyé avec succès ✅";
    } else {
        echo "Erreur lors de l'envoi ❌";
    }

    $stmt->close();
}

$conn->close();
?>