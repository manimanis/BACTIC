-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 16 mai 2026 à 19:07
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
-- Base de données : `sujet02`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `idCl` varchar(10) NOT NULL,
  `nomCl` varchar(100) NOT NULL,
  `telCl` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`idCl`, `nomCl`, `telCl`) VALUES
('01234567', 'Najla Soussi', 99998888),
('A123456789', 'Kamel Nebli', 22111222);

-- --------------------------------------------------------

--
-- Structure de la table `croisiere`
--

CREATE TABLE `croisiere` (
  `idCro` varchar(5) NOT NULL,
  `libCro` varchar(100) NOT NULL,
  `duree` int(11) NOT NULL,
  `prix` int(11) NOT NULL,
  `dateDepart` date NOT NULL,
  `idDes` int(11) NOT NULL,
  `idNav` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `croisiere`
--

INSERT INTO `croisiere` (`idCro`, `libCro`, `duree`, `prix`, `dateDepart`, `idDes`, `idNav`) VALUES
('101', 'Eclat méditerranéen', 3, 1200, '2026-05-18', 1, '1'),
('102', 'Perle d’Azur', 5, 2000, '2026-05-16', 3, '2'),
('103', 'Riviera des Mers', 5, 3000, '2026-05-17', 2, '1');

-- --------------------------------------------------------

--
-- Structure de la table `destination`
--

CREATE TABLE `destination` (
  `idDes` int(11) NOT NULL,
  `nomDes` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `destination`
--

INSERT INTO `destination` (`idDes`, `nomDes`) VALUES
(1, 'Alexandrie'),
(2, 'Barcelone'),
(3, 'Beyrouth');

-- --------------------------------------------------------

--
-- Structure de la table `navire`
--

CREATE TABLE `navire` (
  `idNav` varchar(3) NOT NULL,
  `nomNav` varchar(100) DEFAULT NULL,
  `capacite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `navire`
--

INSERT INTO `navire` (`idNav`, `nomNav`, `capacite`) VALUES
('1', 'Tanit', 3200),
('2', 'Carthage', 2208);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `idCl` varchar(10) NOT NULL,
  `idCro` varchar(5) NOT NULL,
  `dateRes` datetime NOT NULL,
  `nbPlace` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`idCl`);

--
-- Index pour la table `croisiere`
--
ALTER TABLE `croisiere`
  ADD PRIMARY KEY (`idCro`),
  ADD UNIQUE KEY `libCro` (`libCro`),
  ADD KEY `idDes` (`idDes`),
  ADD KEY `idNav` (`idNav`);

--
-- Index pour la table `destination`
--
ALTER TABLE `destination`
  ADD PRIMARY KEY (`idDes`),
  ADD UNIQUE KEY `nomDes` (`nomDes`);

--
-- Index pour la table `navire`
--
ALTER TABLE `navire`
  ADD PRIMARY KEY (`idNav`),
  ADD UNIQUE KEY `nomNav` (`nomNav`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`idCl`,`idCro`),
  ADD KEY `idCro` (`idCro`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `croisiere`
--
ALTER TABLE `croisiere`
  ADD CONSTRAINT `croisiere_ibfk_1` FOREIGN KEY (`idDes`) REFERENCES `destination` (`idDes`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `croisiere_ibfk_2` FOREIGN KEY (`idNav`) REFERENCES `navire` (`idNav`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`idCl`) REFERENCES `client` (`idCl`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`idCro`) REFERENCES `croisiere` (`idCro`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
