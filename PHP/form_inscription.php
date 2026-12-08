<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inscription">
    <title>SpeedCubing | Inscription</title>
    <link rel="shortcut icon" type="image/x-icon" href="../Images/Logo/Logo SpeedCubing fond transparent.png"/>
    <link href="../CSS/connexion_style.css" media="all" rel="stylesheet" type="text/css"/>
    <link href="../CSS/index_style.css" media="all" rel="stylesheet" type="text/css"/>
</head>
<body>
    <!-- Menu de navigation -->
    <?php require "menu.php"; ?>
 
    <!-- Contenu de la page (Inscription) -->
    <main><center>
        <h1><u>S'inscrire :</u></h1>

        <!-- Formulaire demande de faire fonctionner la page connexion.php une fois le bouton "Connexion" cliqué
        c'est un formulaire de type "POST" (récupéré via $_POST en PHP)
        name="nom de l'input" sert à le reconnaitre une fois le bouton submit cliqué,
        pour le code PHP (récupéré via $_POST["nom de l'input"] en PHP) -->
        <form action="../PHP/inscription.php" method="post">
            <p>Adresse mail : <input type='email' id="mail" name='mail' size="50" maxlength="100" required/><br/></p>
            <p>Pseudo : <input type="text" id="pseudo" name="pseudo" size="50" maxlength="20" required></p>
            <p>Mot de passe : <input type="password" id="mdp" name="mdp" maxlength="20" size="50" required/><br/></p>
            <br />
            <input type="submit" id="inscription" name="inscription" value="S'inscrire" />
        </form>
    </center></main>
   
    <!-- Bas de page copyright -->
    <footer>
        <p>&copy; 2024 SpeedCubing. Tous droits réservés.</p>
    </footer>
</body>
</html>