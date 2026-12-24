-- phpMyAdmin SQL Dump
-- Base de données : tic2012_11h
-- Examen du Baccalauréat - Session Juin 2012 (Lundi 21 Mai 2012 à 11h)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Structure de la table `Client`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `Reclamation`;
DROP TABLE IF EXISTS `Categorie`;
DROP TABLE IF EXISTS `Client`;

CREATE TABLE `Client` (
  `TelClt` varchar(8) NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `Prenom` varchar(20) NOT NULL,
  `Adresse` varchar(50) NOT NULL,
  `Email` varchar(40) NOT NULL,
  PRIMARY KEY (`TelClt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Contenu de la table `Client`
-- --------------------------------------------------------

INSERT INTO `Client` (`TelClt`, `Nom`, `Prenom`, `Adresse`, `Email`) VALUES
('71222222', 'Hamdi', 'Ahmed', 'Rue El Izdihar- Tunis', 'Hamdi.Ahmed@gmail.tn'),
('72343434', 'Essoumri', 'Omar', 'Av. de la culture- Rafraf', 'Omar23@yahoo.fr'),
('75131313', 'Sassi', 'Olfa', 'Rue de l''oasis- Djerba', 'Sassi.Olfa@gmail.tn'),
('76898989', 'Rabhi', 'Asma', 'Av. de la liberté- Gafsa', 'Rabhi.Asma@voila.fr');

-- --------------------------------------------------------
-- Structure de la table `Categorie`
-- --------------------------------------------------------

CREATE TABLE `Categorie` (
  `IdCat` int(11) NOT NULL,
  `Libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`IdCat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Contenu de la table `Categorie`
-- --------------------------------------------------------

INSERT INTO `Categorie` (`IdCat`, `Libelle`) VALUES
(1, 'Authentification'),
(2, 'Branchement'),
(3, 'Synchronisation'),
(4, 'Autres');

-- --------------------------------------------------------
-- Structure de la table `Reclamation`
-- --------------------------------------------------------

CREATE TABLE `Reclamation` (
  `NumRec` int(11) NOT NULL AUTO_INCREMENT,
  `Description` varchar(50) NOT NULL DEFAULT '',
  `Etat` char(1) NOT NULL DEFAULT 'N',
  `DateRec` datetime NOT NULL,
  `DateRep` date DEFAULT NULL,
  `TelClt` varchar(8) NOT NULL,
  `IdCat` int(11) NOT NULL,
  PRIMARY KEY (`NumRec`),
  KEY `fk_rec_client` (`TelClt`),
  KEY `fk_rec_categorie` (`IdCat`),
  CONSTRAINT `fk_rec_client` FOREIGN KEY (`TelClt`) REFERENCES `Client` (`TelClt`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rec_categorie` FOREIGN KEY (`IdCat`) REFERENCES `Categorie` (`IdCat`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Données d'exemple de la table `Reclamation`
-- --------------------------------------------------------

INSERT INTO `Reclamation` (`Description`, `Etat`, `DateRec`, `DateRep`, `TelClt`, `IdCat`) VALUES
('Problème de mot de passe', 'O', '2012-05-18 09:30:00', '2012-05-19', '71222222', 1),
('Déconnexion fréquente de la ligne', 'N', '2012-05-20 14:15:00', NULL, '72343434', 3);
