CREATE TABLE `type` (
  `idType` varchar(3) NOT NULL,
  `nomType` varchar(100) NOT NULL,
  PRIMARY KEY (`idType`),
  UNIQUE KEY `nomType` (`nomType`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `type` (`idType`, `nomType`) VALUES
('N01', 'LLM'),
('V02', 'Machine learning'),
('14R', 'Génératif');

CREATE TABLE `modele` (
  `idMod` varchar(5) NOT NULL,
  `nomMod` varchar(100) NOT NULL,
  `idType` varchar(3) NOT NULL,
  PRIMARY KEY (`idMod`),
  UNIQUE KEY `nomMod` (`nomMod`),
  CONSTRAINT `fk_modele_type` FOREIGN KEY (`idType`) REFERENCES `type` (`idType`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `modele` (`idMod`, `nomMod`, `idType`) VALUES
('001', 'GPT', '14R'),
('002', 'LLaMa', 'N01'),
('003', 'Random Forest', 'V02');

CREATE TABLE `version` (
  `idVer` int NOT NULL AUTO_INCREMENT,
  `libVer` varchar(100) NOT NULL,
  `dateVer` date NOT NULL,
  `idMod` varchar(5) NOT NULL,
  PRIMARY KEY (`idVer`),
  UNIQUE KEY `libVer` (`libVer`),
  CONSTRAINT `fk_version_modele` FOREIGN KEY (`idMod`) REFERENCES `modele` (`idMod`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `version` (`idVer`, `libVer`, `dateVer`, `idMod`) VALUES
(1, 'GPT-3.5', '2022-12-30', '001'),
(2, 'GPT-4', '2023-03-30', '001'),
(3, 'LLaMa2', '2023-07-01', '002');

CREATE TABLE `secteur` (
  `idSec` int NOT NULL,
  `nomSec` varchar(100) NOT NULL,
  PRIMARY KEY (`idSec`),
  UNIQUE KEY `nomSec` (`nomSec`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `secteur` (`idSec`, `nomSec`) VALUES
(1, 'Education'),
(2, 'Santé'),
(3, 'Industrie');

CREATE TABLE `performance` (
  `idVer` int NOT NULL,
  `idSec` int NOT NULL,
  `datePer` datetime NOT NULL,
  `valPre` int NOT NULL,
  `latence` char(1) NOT NULL,
  PRIMARY KEY (`idVer`, `idSec`, `datePer`),
  CONSTRAINT `fk_performance_version` FOREIGN KEY (`idVer`) REFERENCES `version` (`idVer`),
  CONSTRAINT `fk_performance_secteur` FOREIGN KEY (`idSec`) REFERENCES `secteur` (`idSec`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `performance` (`idVer`, `idSec`, `datePer`, `valPre`, `latence`) VALUES
(1, 1, '2026-03-10 09:00:00', 84, 'F'),
(2, 2, '2026-03-12 11:30:00', 92, 'M'),
(3, 3, '2026-03-15 15:45:00', 80, 'F');
