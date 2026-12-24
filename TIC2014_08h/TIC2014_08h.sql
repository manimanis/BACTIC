-- Base de données : `TIC2014_08h`
-- Schéma conforme à Enonces/TIC2014_08h.md et aux requêtes PHP du dossier TIC2014_08h.

CREATE DATABASE IF NOT EXISTS `TIC2014_08h`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `TIC2014_08h`;

-- --------------------------------------------------------
-- Structure de la table `patient`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `consultation`;
DROP TABLE IF EXISTS `patient`;

CREATE TABLE `patient` (
  `mat` varchar(4) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  PRIMARY KEY (`mat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure de la table `consultation`
-- --------------------------------------------------------

CREATE TABLE `consultation` (
  `mat` varchar(4) NOT NULL,
  `datecons` date NOT NULL,
  `daterdv` date DEFAULT NULL,
  `detailcons` varchar(50) NOT NULL,
  PRIMARY KEY (`mat`, `datecons`),
  CONSTRAINT `fk_consultation_patient`
    FOREIGN KEY (`mat`) REFERENCES `patient` (`mat`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Données de démonstration
-- --------------------------------------------------------

INSERT INTO `patient` (`mat`, `nom`, `prenom`) VALUES
('1001', 'BenAli', 'Amine'),
('1002', 'Trabelsi', 'Salma'),
('1003', 'Gharbi', 'Youssef'),
('1004', 'Mansouri', 'Ines');

INSERT INTO `consultation` (`mat`, `datecons`, `daterdv`, `detailcons`) VALUES
('1001', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'Controle tension arterielle'),
('1002', CURDATE(), NULL, 'Consultation generale et bilan sanguin'),
('1003', DATE_SUB(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Suivi grippe saisonniere'),
('1004', DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Renouvellement ordonnance');
