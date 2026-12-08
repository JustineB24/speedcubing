<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chronometre">
    <title>SpeedCubing | Chronom&egrave;tre</title>
    <link rel="shortcut icon" type="image/x-icon" href="../Images/Logo/Logo SpeedCubing fond transparent.png"/>
    <link href="../CSS/index_style.css" media="all" rel="stylesheet" type="text/css"/>
    <link href="../CSS/chrono_style.css" media="all" rel="stylesheet" type="text/css"/>
</head>
<body>
    <!-- Menu de navigation -->
    <?php require "menu.php"; ?>
 
    <!-- Contenu de la page (Chronomètre - temps, bouton) -->
    <main><center>
    <?php require "nomchrono.php"; ?>
    <h1><u>Chronomètre <?php echo $cubeName; ?> :</u></h1>
    <div id="time"></div>
    <form name="parametre" action="enregistrer.php" method="POST">
        <input type="hidden" id="timehidden" name="timehidden" value="">
        <input type="hidden" id="idcube" name="idcube" value="<?php if(isset($_GET['cube'])) {echo $_GET['cube'];} ?>">
        <input id="buttonStart" type="button" name="lance" value="Start" onclick="debut();">
        <input id="buttonStop" type="button" name="pause" value="Stop" onclick="stop();" disabled="disabled">
        <input id="buttonReset" type="button" name="zero" value="Reset" onclick="r();" disabled="disabled">
        <?php if (!isset($_SESSION["pseudo"]) || !isset($_GET["cube"])) echo '';
        else echo '<input id="buttonSave" type="submit" value="Enregistrer">';?>
    </form>

    <br>
    <!-- Affichage des temps -->
    <?php
    if (isset($_SESSION["pseudo"]) && isset($_GET["cube"])) {
        ?>
        <form name="temps" action="temps.php" method="POST">
            <table>
                <tr>
                    <td class="titre">Vos 10 meilleurs temps</td>
                </tr>
                <?php include 'temps.php'; ?>
            </table>

            <table>
                <tr>
                    <td class="titre">Les 10 meilleurs temps globaux</td>
                </tr>
                <?php include 'temps_globaux.php'; ?>
            </table>
        </form>
        <?php
    } else {
        // Optionnel : message ou redirection si l'utilisateur n'est pas connecté
        echo 'Veuillez vous connecter OU choisir un cube pour voir vos temps.';
    }
    ?>
    </center></main>
 
    <!-- Bas de page copyright -->
    <footer>
        <p>&copy; 2024 SpeedCubing. Tous droits réservés.</p>
    </footer>
    <script src="../JS/chrono_js.js"></script>
</body>
</html>