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

$cube = $_GET['cube'];

// Récupérer les meilleurs temps
$sqlglobal = "SELECT temps FROM temps WHERE id='$cube' ORDER BY temps ASC LIMIT 10;";
$resultglobal = $conn->query($sqlglobal);

// Vérification des erreurs de requête
if (!$resultglobal) {
    die("Erreur de requête: " . $conn->error);
}
?>

<?php
if ($resultglobal->num_rows > 0) {
    while ($row = $resultglobal->fetch_assoc()) {
        echo "<tr><td>" . htmlspecialchars($row['temps']) . "</td></tr>";
    }
} else {
    echo "<tr><td>Aucun temps trouvé</td></tr>";
}
?>

<?php
// Fermer la connexion
$conn->close();
?>