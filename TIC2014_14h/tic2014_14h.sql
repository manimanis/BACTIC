-- Base de données : `tic2014_14h`
-- Schéma et données conformes à Enonces/TIC2014_14h.md
-- Import phpMyAdmin : sélectionner la base `tic2014_14h` avant d'importer ce fichier.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Suppression préalable des tables existantes
-- --------------------------------------------------------

DROP TABLE IF EXISTS `avis`;
DROP TABLE IF EXISTS `logiciel`;
DROP TABLE IF EXISTS `internaute`;

-- --------------------------------------------------------
-- Structure de la table `internaute`
-- --------------------------------------------------------

CREATE TABLE `internaute` (
  `Pseudo` varchar(6) NOT NULL,
  `Nom` varchar(20) NOT NULL,
  `Prenom` varchar(20) NOT NULL,
  PRIMARY KEY (`Pseudo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure de la table `logiciel`
-- --------------------------------------------------------

CREATE TABLE `logiciel` (
  `IdLog` varchar(4) NOT NULL,
  `Libelle` varchar(30) NOT NULL,
  `Description` varchar(50) NOT NULL,
  PRIMARY KEY (`IdLog`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure de la table `avis`
-- --------------------------------------------------------

CREATE TABLE `avis` (
  `Pseudo` varchar(6) NOT NULL,
  `IdLog` varchar(4) NOT NULL,
  `DateAvis` datetime NOT NULL,
  `Note` int NOT NULL,
  `Commentaire` varchar(50) NOT NULL,
  PRIMARY KEY (`Pseudo`, `IdLog`, `DateAvis`),
  KEY `fk_avis_logiciel` (`IdLog`),
  CONSTRAINT `fk_avis_internaute`
    FOREIGN KEY (`Pseudo`) REFERENCES `internaute` (`Pseudo`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_avis_logiciel`
    FOREIGN KEY (`IdLog`) REFERENCES `logiciel` (`IdLog`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `chk_avis_note` CHECK (`Note` BETWEEN 0 AND 10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Données de la table `internaute`
-- --------------------------------------------------------

INSERT INTO `internaute` (`Pseudo`, `Nom`, `Prenom`) VALUES
('P01000', 'Missaoui', 'Besma'),
('201093', 'Gargouri', 'Mohamed'),
('40Tu30', 'Hammouda', 'Houcine');

-- --------------------------------------------------------
-- Données de la table `logiciel`
-- --------------------------------------------------------

INSERT INTO `logiciel` (`IdLog`, `Libelle`, `Description`) VALUES
('P015', 'Delta Dev', 'Environnement de développement Web'),
('V001', 'Viral', 'Antivirus'),
('B006', 'Extra Write', 'Logiciel de traitement de textes'),
('NP23', 'Notepad++', 'Editeur de textes');

-- --------------------------------------------------------
-- Données de démonstration de la table `avis`
-- --------------------------------------------------------

INSERT INTO `avis` (`Pseudo`, `IdLog`, `DateAvis`, `Note`, `Commentaire`) VALUES
('P01000', 'P015', '2025-05-10 09:30:00', 8, 'Bon environnement pour le dev web'),
('201093', 'P015', '2025-05-11 14:15:00', 6, 'Pratique mais un peu lourd'),
('40Tu30', 'V001', '2025-05-12 10:00:00', 9, 'Protection rapide et efficace'),
('P01000', 'V001', '2025-05-12 16:45:00', 7, 'Interface claire et simple'),
('201093', 'NP23', '2025-05-13 11:20:00', 10, 'Editeur leger et indispensable'),
('40Tu30', 'B006', '2025-05-14 08:50:00', 5, 'Correct pour un usage basique');
