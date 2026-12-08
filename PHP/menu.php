<?php session_start();?>
<!-- Menu de navigation -->
<nav>
    <br>
    <a href="accueil.php" id="link">Accueil</a>
    <?php if (!isset($_SESSION["pseudo"])) echo '';
    else echo '<a href="cubes.php" id="link">Cubes</a>';?>
    <a href="chrono.php" id="link">Chronomètre</a>
    <a href="solution.php" id="link">Solution</a>
    <a href="presentation.php" id="link">Présentation</a>
    <?php if (!isset($_SESSION["pseudo"])) {echo '<a href="form_connexion.php" id="link">Connexion</a>';}
    else echo '<a href="deconnexion.php" id="link">Déconnexion</a>';?>
</nav>