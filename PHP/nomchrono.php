<?php

// Connexion à la base de données
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "speedcubing";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifiez la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

// Récupérer le nom du cube si l'identifiant est présent
$cubeName = '';

if (isset($_GET['cube'])) {
    $idCube = $_GET['cube'];

    $requete = "SELECT nom FROM cubes WHERE id = $idCube;";
    $result = $conn->query($requete);

    // Vérifier si un résultat est trouvé
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cubeName = htmlspecialchars($row['nom']);
    }
}

$conn->close();
?>