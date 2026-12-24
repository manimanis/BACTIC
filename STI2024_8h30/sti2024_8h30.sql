SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `jardin` (
  `idJar` varchar(2) NOT NULL,
  `nomJar` varchar(50) NOT NULL,
  `adresse` varchar(50) NOT NULL,
  PRIMARY KEY (`idJar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `parcelle` (
  `idPar` int(11) NOT NULL AUTO_INCREMENT,
  `numPar` int(11) NOT NULL,
  `idJar` varchar(2) NOT NULL,
  PRIMARY KEY (`idPar`),
  KEY `fk_parcelle_jardin` (`idJar`),
  CONSTRAINT `fk_parcelle_jardin` FOREIGN KEY (`idJar`) REFERENCES `jardin` (`idJar`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `membre` (
  `idMem` int(11) NOT NULL AUTO_INCREMENT,
  `nomMem` varchar(50) NOT NULL,
  `genre` char(1) NOT NULL,
  `dateNais` date NOT NULL,
  `email` varchar(50) NOT NULL,
  `mdp` varchar(6) NOT NULL,
  PRIMARY KEY (`idMem`),
  UNIQUE KEY `uq_membre_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `affectation` (
  `idMem` int(11) NOT NULL,
  `idPar` int(11) NOT NULL,
  `dateDeb` date NOT NULL,
  PRIMARY KEY (`idMem`, `idPar`),
  KEY `fk_affectation_parcelle` (`idPar`),
  CONSTRAINT `fk_affectation_membre` FOREIGN KEY (`idMem`) REFERENCES `membre` (`idMem`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_affectation_parcelle` FOREIGN KEY (`idPar`) REFERENCES `parcelle` (`idPar`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jardin` (`idJar`, `nomJar`, `adresse`) VALUES
('J1', 'Résidence des Pins', 'Cité des pins'),
('R3', 'Eden des roses', 'Rue des martyres');

INSERT INTO `parcelle` (`idPar`, `numPar`, `idJar`) VALUES
(1, 1, 'J1'),
(2, 2, 'J1'),
(3, 3, 'J1'),
(4, 4, 'J1'),
(5, 1, 'R3'),
(6, 2, 'R3'),
(7, 3, 'R3'),
(8, 4, 'R3');

INSERT INTO `membre` (`idMem`, `nomMem`, `genre`, `dateNais`, `email`, `mdp`) VALUES
(1, 'Amine Ben Ali', 'M', '1990-04-12', 'amine.benali@jardin.tn', 'Abc123'),
(2, 'Sonia Trabelsi', 'F', '1995-09-23', 'sonia.trabelsi@jardin.tn', 'Sonia1');

INSERT INTO `affectation` (`idMem`, `idPar`, `dateDeb`) VALUES
(1, 1, '2024-06-01'),
(2, 5, '2024-06-05');

ALTER TABLE `parcelle` AUTO_INCREMENT = 9;
ALTER TABLE `membre` AUTO_INCREMENT = 3;

COMMIT;
