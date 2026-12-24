-- phpMyAdmin SQL Dump
-- version 4.9.11
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 16 mai 2026 à 13:20
-- Version du serveur : 10.4.8-MariaDB
-- Version de PHP : 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sujet01`
--

-- --------------------------------------------------------

--
-- Structure de la table `bijou`
--

CREATE TABLE `bijou` (
  `idBij` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `prixVente` int(11) NOT NULL,
  `poids` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `bijou`
--

INSERT INTO `bijou` (`idBij`, `description`, `prixVente`, `poids`) VALUES
('bg123', 'bague', 2000, 5),
('bg124', 'bague avec diamant', 3500, 7),
('co789', 'colier', 5000, 10);

-- --------------------------------------------------------

--
-- Structure de la table `composition`
--

CREATE TABLE `composition` (
  `idBij` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `idMet` varchar(1) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `composition`
--

INSERT INTO `composition` (`idBij`, `idMet`) VALUES
('bg123', 'A'),
('bg123', 'R'),
('bg124', 'R'),
('co789', 'P');

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

CREATE TABLE `evaluation` (
  `idExp` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `idBij` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `finition` int(11) NOT NULL,
  `originalite` char(1) COLLATE utf8_unicode_ci NOT NULL,
  `commentaire` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `dateEv` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `expert`
--

CREATE TABLE `expert` (
  `idExp` varchar(3) COLLATE utf8_unicode_ci NOT NULL,
  `nomExp` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mail` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `expert`
--

INSERT INTO `expert` (`idExp`, `nomExp`, `mail`) VALUES
('A22', 'Chokri Sfaxi', 'Chokrisfaxi@gmail.com'),
('A23', 'Mohamed Jerbi', 'MohamedJerbi@gmail.com'),
('A24', 'Radhia Gafsi', 'RadhiaGafsi@gmail.com');

-- --------------------------------------------------------

--
-- Structure de la table `metal`
--

CREATE TABLE `metal` (
  `idMet` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
  `nomMet` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `metal`
--

INSERT INTO `metal` (`idMet`, `nomMet`) VALUES
('A', 'Argent'),
('R', 'Or'),
('P', 'Platine');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `bijou`
--
ALTER TABLE `bijou`
  ADD PRIMARY KEY (`idBij`);

--
-- Index pour la table `composition`
--
ALTER TABLE `composition`
  ADD PRIMARY KEY (`idBij`,`idMet`),
  ADD KEY `idMet` (`idMet`);

--
-- Index pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`idExp`,`idBij`),
  ADD KEY `idBij` (`idBij`);

--
-- Index pour la table `expert`
--
ALTER TABLE `expert`
  ADD PRIMARY KEY (`idExp`),
  ADD UNIQUE KEY `C2` (`nomExp`),
  ADD UNIQUE KEY `C3` (`mail`);

--
-- Index pour la table `metal`
--
ALTER TABLE `metal`
  ADD PRIMARY KEY (`idMet`),
  ADD UNIQUE KEY `C1` (`nomMet`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `composition`
--
ALTER TABLE `composition`
  ADD CONSTRAINT `composition_ibfk_1` FOREIGN KEY (`idBij`) REFERENCES `bijou` (`idBij`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `composition_ibfk_2` FOREIGN KEY (`idMet`) REFERENCES `metal` (`idMet`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `evaluation_ibfk_1` FOREIGN KEY (`idBij`) REFERENCES `bijou` (`idBij`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `evaluation_ibfk_2` FOREIGN KEY (`idExp`) REFERENCES `expert` (`idExp`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
