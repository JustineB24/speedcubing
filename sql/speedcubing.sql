-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 21 nov. 2024 à 11:02
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `speedcubing`
--

-- --------------------------------------------------------

--
-- Structure de la table `cubes`
--

CREATE TABLE `cubes` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `url` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cubes`
--

INSERT INTO `cubes` (`id`, `nom`, `url`) VALUES
(1, 'Gan 11 M Pro', 'Gan 11 M Pro.jpg'),
(2, 'MoYu Weilong WR M 2020', 'MoYu Weilong WR M 2020.jpg'),
(3, 'Gan 356 XS', 'Gan 356 XS.jpg'),
(4, 'QiYi Valk 3 Elite M', 'QiYi Valk 3 Elite M.jpg'),
(5, 'MoYu WeiLong GTS3 M', 'MoYu-Weilong-GTS3-M.jpg'),
(6, 'QiYi MS Magnetic', 'QiYi-MS-Magnetic.jpg'),
(7, 'Angstrom Valk 3 elite M', 'Angstrom Valk 3 Elite M.jpg'),
(8, 'YongJun YuLong V2 M', 'YongJun YuLong V2 M.jpg'),
(9, 'QiYi Warrior S stickerless', 'QiYi-Warrior-S-stickerless.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `temps`
--

CREATE TABLE `temps` (
  `pseudo` varchar(20) NOT NULL,
  `id` int(11) NOT NULL,
  `temps` time(2) NOT NULL DEFAULT '00:00:00.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `temps`
--

INSERT INTO `temps` (`pseudo`, `id`, `temps`) VALUES
('a', 1, '00:00:01.23'),
('a', 1, '00:00:01.40'),
('a', 4, '00:00:00.98'),
('a', 9, '00:00:01.25'),
('a', 1, '00:00:00.58'),
('z', 3, '00:00:00.39'),
('a', 9, '00:00:01.36'),
('a', 4, '00:00:02.28'),
('a', 4, '00:00:00.86'),
('a', 4, '00:00:00.43'),
('a', 1, '00:00:00.71'),
('a', 1, '00:00:05.27'),
('testy', 0, '00:00:01.12'),
('testy', 6, '00:00:01.32'),
('testy', 6, '00:00:01.63'),
('a', 1, '00:00:01.46'),
('a', 1, '00:00:00.00');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `adresseMail` varchar(100) NOT NULL,
  `pseudo` varchar(20) NOT NULL,
  `mdp` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`adresseMail`, `pseudo`, `mdp`) VALUES
('a@a.a', 'a', '0cc175b9c0f1b6a831c399e269772661'),
('pouik@pouik.com', 'pouik', '7dcfbe1af3be930fa1ec14d782a6aa3d'),
('test@test.test', 'testy', '098f6bcd4621d373cade4e832627b4f6'),
('z@z.z', 'z', 'fbade9e36a3f36d3d676c1b808451dd7');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cubes`
--
ALTER TABLE `cubes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `temps`
--
ALTER TABLE `temps`
  ADD KEY `id` (`id`),
  ADD KEY `idx_pseudo_id` (`pseudo`,`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`adresseMail`,`pseudo`),
  ADD UNIQUE KEY `adresseMail` (`adresseMail`),
  ADD UNIQUE KEY `pseudo` (`pseudo`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cubes`
--
ALTER TABLE `cubes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
