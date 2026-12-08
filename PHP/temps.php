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

$pseudo = $_SESSION['pseudo'];
$cube = $_GET['cube'];

// Récupérer les meilleurs temps de la personne
$sql = "SELECT temps FROM temps WHERE pseudo='$pseudo' AND id='$cube' ORDER BY temps ASC LIMIT 10;";
$result = $conn->query($sql);

// Vérification des erreurs de requête
if (!$result) {
    die("Erreur de requête: " . $conn->error);
}

?>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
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
