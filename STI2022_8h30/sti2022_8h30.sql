-- Base de données : sti2022_8h30

CREATE TABLE IF NOT EXISTS `testeur` (
  `numPermis` varchar(8) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `genre` char(1) NOT NULL,
  PRIMARY KEY (`numPermis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `modeleVoiture` (
  `idModele` int(11) NOT NULL,
  `libelle` varchar(20) NOT NULL,
  PRIMARY KEY (`idModele`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `evaluation` (
  `numPermis` varchar(8) NOT NULL,
  `idModele` int(11) NOT NULL,
  `dateTest` datetime NOT NULL,
  `securite` int(11) NOT NULL,
  `conduite` int(11) NOT NULL,
  `confort` int(11) NOT NULL,
  PRIMARY KEY (`numPermis`, `idModele`),
  KEY `fk_eval_modele` (`idModele`),
  CONSTRAINT `fk_eval_testeur` FOREIGN KEY (`numPermis`) REFERENCES `testeur` (`numPermis`),
  CONSTRAINT `fk_eval_modele` FOREIGN KEY (`idModele`) REFERENCES `modeleVoiture` (`idModele`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `modeleVoiture` (`idModele`, `libelle`) VALUES
(15, 'WALLYS IRIS'),
(26, 'WALLYS 619'),
(38, 'WALLYS 216');

INSERT INTO `testeur` (`numPermis`, `nom`, `prenom`, `genre`) VALUES
('33/44444', 'Zaghdane', 'Olfa', 'F'),
('21/12345', 'Brini', 'Samir', 'M'),
('58/98765', 'Krimi', 'Fethi', 'M');
