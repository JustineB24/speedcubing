<html>
<head>
<title>SpeedCubing | Inscription</title>
</head>
</html>
<?php
    // mettre tout en haut du fichier .php, fonction propre à PHP servira à maintenir la $_SESSION
    session_start();
    // si le bouton "Inscription" est cliqué
    if(isset($_POST['inscription'])){
    // on vérifie si le mail est vide
    if (empty($_POST['mail'])){
        echo "Le champ Email est vide.";
    } else {
        // vérifie que le champ "Pseudo" n'est pas vide, empty vérifie si le champ est vide et si le champ existe (is set)
        if(empty($_POST['pseudo'])){
            echo "Le champ Pseudo est vide.";
        } else {
            // on vérifie maintenant si le champ "Mot de passe" n'est pas vide
            if(empty($_POST['mdp'])){
            echo "Le champ Mot de passe est vide.";
            } else {
            // pseudo et mdp pas vides, sécurise les données entrées par l'utilisateur
            // le htmlentities() passera les guillemets en entités HTML, ce qui empêchera en partie, les injections SQL
            $Mail = htmlentities($_POST['mail'], ENT_QUOTES, "UTF-8");
            $Pseudo = htmlentities($_POST['pseudo'], ENT_QUOTES, "UTF-8");
            $MotDePasse = htmlentities($_POST['mdp'], ENT_QUOTES, "UTF-8");
            // se connecte à la base de données:
            $mysqli = mysqli_connect("localhost", "root", "", "speedcubing");
            // vérifie que la connexion s'effectue correctement:
            if(!$mysqli){
                echo "Erreur de connexion à la base de données.";
            } else {
                // requête dans la base de données pour rechercher si ces données existent et correspondent :
                $Requete = mysqli_query($mysqli,"INSERT INTO users VALUES ('".$Mail."','".$Pseudo."','".md5($MotDePasse)."');");
                // on ouvre la session avec $_SESSION:
                // la session peut être appelée différemment et son contenu aussi peut être autre chose que le pseudo
                $_SESSION['pseudo'] = $Pseudo;
                header("Location: ../PHP/accueil.php");
                }
            }
            }
        }
    }
?>