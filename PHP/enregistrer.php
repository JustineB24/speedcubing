<?php
session_start();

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temps = $_POST['timehidden']; // Temps envoyé depuis le client
    $pseudo = $_SESSION['pseudo'];
    $cube = $_POST['idcube'];
    // Préparer la requête
    $req = "INSERT INTO temps VALUES ('$pseudo', '$cube' ,'$temps');";
    mysqli_query($conn, $req);
    header("Location: ../PHP/chrono.php?cube=$cube");
}

$conn->close();
?>
