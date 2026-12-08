# Speedcubing

Projet de deuxième année de BTS SIO, réalisé en novembre et décembre 2024. Le sujet : un site sur le thème
d'une association de speedcubing, sans commande réelle derrière.

Le site permet de s'inscrire, de chronométrer ses résolutions de Rubik's Cube, d'enregistrer ses temps et de les
comparer à ceux des autres joueurs. Il présente aussi des cubes et une méthode de résolution du 3x3.

Les actualités de l'accueil reprennent des articles du site de l'Association Française de Speedcubing, pour
l'exemple. L'association n'a rien commandé.

## Technologies

PHP, MySQL, HTML, CSS et JavaScript, sans framework.

## Lancer le projet

1. Installer XAMPP et démarrer Apache et MySQL.
2. Copier le dossier dans `htdocs`, sous le nom `speedcubing`.
3. Dans phpMyAdmin, créer une base `speedcubing` et y importer `sql/speedcubing.sql`.
4. Ouvrir `http://localhost/speedcubing/PHP/accueil.php`.

Comptes de test : `a` (mot de passe `a`) et `testy` (mot de passe `test`).

## Limites connues

Le code est laissé tel qu'il a été rendu. Je sais aujourd'hui qu'il a deux défauts de sécurité :

- les requêtes SQL sont construites en concaténant les saisies, donc la connexion est vulnérable aux injections
  SQL. Il faudrait des requêtes préparées.
- les mots de passe sont hachés en MD5, qui ne protège plus rien. Il faudrait `password_hash()` et
  `password_verify()`.
