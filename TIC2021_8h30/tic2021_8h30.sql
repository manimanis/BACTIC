-- Base de données : tic2021_8h30

CREATE TABLE IF NOT EXISTS `Station` (
  `IdStation` int(11) NOT NULL,
  `Nom` varchar(30) NOT NULL,
  `Ville` varchar(30) NOT NULL,
  PRIMARY KEY (`IdStation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `Mesure` (
  `IdStation` int(11) NOT NULL,
  `Annee` int(11) NOT NULL,
  `Saison` varchar(9) NOT NULL,
  `Temperature` decimal(5,2) NOT NULL,
  `Pluie` int(11) NOT NULL,
  PRIMARY KEY (`IdStation`, `Annee`, `Saison`),
  CONSTRAINT `fk_mesure_station` FOREIGN KEY (`IdStation`) REFERENCES `Station` (`IdStation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Station` (`IdStation`, `Nom`, `Ville`) VALUES
(60715, 'Carthage', 'Tunis'),
(60731, 'Enfidha-Aéroport', 'Sousse'),
(60780, 'El-Borma', 'Tataouine');

INSERT INTO `Mesure` (`IdStation`, `Annee`, `Saison`, `Temperature`, `Pluie`) VALUES
(60715, 2018, 'Eté', 30.60, 24),
(60715, 2018, 'Hiver', 13.50, 150),
(60715, 2019, 'Printemps', 25.60, 80),
(60731, 2018, 'Eté', 33.60, 10),
(60731, 2018, 'Hiver', 17.60, 100),
(60731, 2019, 'Automne', 30.00, 11),
(60780, 2019, 'Eté', 42.30, 0),
(60780, 2019, 'Hiver', 16.60, 10);
