--
-- Base de données : sti2026_8h30
--

CREATE TABLE `bijou` (
  `idBij` varchar(5) NOT NULL,
  `description` varchar(100) NOT NULL,
  `prixVente` int NOT NULL,
  `poids` int NOT NULL,
  PRIMARY KEY (`idBij`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `metal` (
  `idMet` varchar(1) NOT NULL,
  `nomMet` varchar(50) NOT NULL,
  PRIMARY KEY (`idMet`),
  CONSTRAINT `C1` UNIQUE (`nomMet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `composition` (
  `idBij` varchar(5) NOT NULL,
  `idMet` varchar(1) NOT NULL,
  PRIMARY KEY (`idBij`, `idMet`),
  CONSTRAINT `fk_comp_bijou` FOREIGN KEY (`idBij`) REFERENCES `bijou` (`idBij`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comp_metal` FOREIGN KEY (`idMet`) REFERENCES `metal` (`idMet`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `expert` (
  `idExp` varchar(3) NOT NULL,
  `nomExp` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  PRIMARY KEY (`idExp`),
  CONSTRAINT `C2` UNIQUE (`nomExp`),
  CONSTRAINT `C3` UNIQUE (`mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `evaluation` (
  `idExp` varchar(3) NOT NULL,
  `idBij` varchar(5) NOT NULL,
  `finition` int NOT NULL,
  `originalite` char(1) NOT NULL,
  `commentaire` varchar(200) NOT NULL,
  `dateEv` datetime NOT NULL,
  PRIMARY KEY (`idExp`, `idBij`),
  CONSTRAINT `chk_finition` CHECK (`finition` BETWEEN 1 AND 5),
  CONSTRAINT `chk_originalite` CHECK (`originalite` IN ('O', 'N')),
  CONSTRAINT `fk_eval_expert` FOREIGN KEY (`idExp`) REFERENCES `expert` (`idExp`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_eval_bijou` FOREIGN KEY (`idBij`) REFERENCES `bijou` (`idBij`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `expert` (`idExp`, `nomExp`, `mail`) VALUES
('A22', 'Chokri Sfaxi', 'Chokrisfaxi@gmail.com'),
('A23', 'Mohamed Jerbi', 'MohamedJerbi@gmail.com'),
('A24', 'Radhia Gafsi', 'RadhiaGafsi@gmail.com');

INSERT INTO `metal` (`idMet`, `nomMet`) VALUES
('A', 'Argent'),
('R', 'Or'),
('P', 'Platine');

INSERT INTO `bijou` (`idBij`, `description`, `prixVente`, `poids`) VALUES
('bg123', 'bague', 2000, 5),
('co789', 'collier', 5000, 10),
('bg124', 'bague avec diamant', 3500, 7);

INSERT INTO `composition` (`idBij`, `idMet`) VALUES
('bg123', 'R'),
('bg123', 'A'),
('co789', 'P'),
('bg124', 'R');

INSERT INTO `evaluation` (`idExp`, `idBij`, `finition`, `originalite`, `commentaire`, `dateEv`) VALUES
('A22', 'bg123', 5, 'O', 'Tres belle finition', '2026-05-10 10:30:00'),
('A23', 'bg123', 4, 'O', 'Design original et elegant', '2026-05-11 14:15:00'),
('A24', 'co789', 5, 'O', 'Travail remarquable', '2026-05-12 09:00:00'),
('A22', 'bg124', 3, 'N', 'Modele classique', '2026-05-12 16:45:00');
