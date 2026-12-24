-- phpMyAdmin SQL Dump
-- Base de données : tic2014_10h
-- Épreuve pratique TIC — Baccalauréat Session Juin 2014 (10h 30mn)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Structure de la table `Abonne`
-- --------------------------------------------------------

CREATE TABLE `Abonne` (
  `Cin` varchar(8) NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `Prenom` varchar(20) NOT NULL,
  `Adresse` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  PRIMARY KEY (`Cin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Contenu de la table `Abonne`
-- --------------------------------------------------------

INSERT INTO `Abonne` (`Cin`, `Nom`, `Prenom`, `Adresse`, `Email`) VALUES
('04545459', 'Belgacem', 'Nadia', 'Nabeul', 'Nadia@gmail.com'),
('13636368', 'Channoufi', 'Rym', 'Hammam Chatt', 'Rym105@yahoo.fr'),
('12323237', 'Rahmani', 'Bechir', 'Tozeur', 'Bechir@hotmail.com');

-- --------------------------------------------------------
-- Structure de la table `Revue`
-- --------------------------------------------------------

CREATE TABLE `Revue` (
  `Code` varchar(5) NOT NULL,
  `Titre` varchar(20) NOT NULL,
  `PrixMens` decimal(6,3) NOT NULL,
  PRIMARY KEY (`Code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Contenu de la table `Revue`
-- --------------------------------------------------------

INSERT INTO `Revue` (`Code`, `Titre`, `PrixMens`) VALUES
('Inf12', 'Java pour débutants', 12.250),
('Lit13', 'Mots fléchés', 1.250),
('Sci04', 'Sciences et vie', 8.540),
('Spt01', 'Le meilleur du foot', 5.200);

-- --------------------------------------------------------
-- Structure de la table `Abonnement`
-- --------------------------------------------------------

CREATE TABLE `Abonnement` (
  `Cin` varchar(8) NOT NULL,
  `Code` varchar(5) NOT NULL,
  `DateAbon` date NOT NULL,
  `DateEch` date NOT NULL,
  PRIMARY KEY (`Cin`, `Code`, `DateAbon`),
  KEY `idx_abonnement_code` (`Code`),
  CONSTRAINT `fk_abonnement_abonne` FOREIGN KEY (`Cin`) REFERENCES `Abonne` (`Cin`) ON UPDATE CASCADE,
  CONSTRAINT `fk_abonnement_revue` FOREIGN KEY (`Code`) REFERENCES `Revue` (`Code`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Exemple d'abonnement en cours (pour tester la vérification)
-- --------------------------------------------------------

INSERT INTO `Abonnement` (`Cin`, `Code`, `DateAbon`, `DateEch`) VALUES
('12323237', 'Spt01', '2026-11-01', '2027-05-01');
