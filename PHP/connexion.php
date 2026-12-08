<html>
<head>
<title>SpeedCubing | Connexion</title>
</head>
</html>
<?php
    // mettre tout en haut du fichier .php, fonction propre à PHP servira à maintenir la $_SESSION
    session_start();
    // si le bouton "Connexion" est cliqué
    if(isset($_POST['connexion'])){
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
        $Pseudo = htmlentities($_POST['pseudo'], ENT_QUOTES, "UTF-8");
        $MotDePasse = htmlentities($_POST['mdp'], ENT_QUOTES, "UTF-8");
        // se connecte à la base de données:
        $mysqli = mysqli_connect("localhost", "root", "", "speedcubing");
        // vérifie que la connexion s'effectue correctement:
        if(!$mysqli){
            echo "Erreur de connexion à la base de données.";
        } else {
            // requête dans la base de données pour rechercher si ces données existent et correspondent :
            $Requete = mysqli_query($mysqli,"SELECT * FROM users WHERE pseudo = '".$Pseudo."' AND mdp = '".md5($MotDePasse)."'");
            //si il y a un résultat, mysqli_num_rows() nous donnera alors 1
            //si mysqli_num_rows() retourne 0 c'est qu'il a trouvé aucun résultat
            if(mysqli_num_rows($Requete) == 0) {
            echo "Le pseudo ou le mot de passe est incorrect, le compte n'a pas été trouvé.";
            } else {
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
 