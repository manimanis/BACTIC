SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `chauffeur` (
  `idChauf` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(30) NOT NULL,
  `mdp` varchar(6) NOT NULL,
  `tel` varchar(8) NOT NULL,
  PRIMARY KEY (`idChauf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `taxi` (
  `immat` varchar(9) NOT NULL,
  `numTaxi` int(11) NOT NULL,
  `nbPlace` int(11) NOT NULL,
  `mobRed` char(1) NOT NULL,
  `siegBb` char(1) NOT NULL,
  `wifi` char(1) NOT NULL,
  `idChauf` int(11) NOT NULL,
  PRIMARY KEY (`immat`),
  KEY `fk_taxi_chauffeur` (`idChauf`),
  CONSTRAINT `fk_taxi_chauffeur` FOREIGN KEY (`idChauf`) REFERENCES `chauffeur` (`idChauf`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `trajet` (
  `idTraj` int(11) NOT NULL AUTO_INCREMENT,
  `depart` varchar(30) NOT NULL,
  `arrivee` varchar(30) NOT NULL,
  `dateDep` date NOT NULL,
  `heureDep` time NOT NULL,
  `prix` int(11) NOT NULL,
  `immat` varchar(9) NOT NULL,
  PRIMARY KEY (`idTraj`),
  KEY `fk_trajet_taxi` (`immat`),
  CONSTRAINT `fk_trajet_taxi` FOREIGN KEY (`immat`) REFERENCES `taxi` (`immat`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `chauffeur` (`idChauf`, `nom`, `mdp`, `tel`) VALUES
(1, 'Ben Salah Ali', 'Xab123', '66333444'),
(2, 'Bouzid Samia', 'Y12345', '88222888'),
(3, 'Gharbi Lamine', 'Azerty', '33449977');

INSERT INTO `taxi` (`immat`, `numTaxi`, `nbPlace`, `mobRed`, `siegBb`, `wifi`, `idChauf`) VALUES
('245TU5679', 102, 4, 'N', 'N', 'O', 1),
('248TU34', 278, 5, 'O', 'N', 'N', 2),
('246TU460', 33, 4, 'N', 'O', 'O', 3);

INSERT INTO `trajet` (`idTraj`, `depart`, `arrivee`, `dateDep`, `heureDep`, `prix`, `immat`) VALUES
(1, 'Tunis Centre', 'Ariana', '2026-12-28', '08:30:00', 5, '245TU5679'),
(2, 'La Marsa', 'Lac 2', '2026-12-29', '14:00:00', 7, '248TU34');

ALTER TABLE `chauffeur` AUTO_INCREMENT = 4;
ALTER TABLE `trajet` AUTO_INCREMENT = 3;

COMMIT;
