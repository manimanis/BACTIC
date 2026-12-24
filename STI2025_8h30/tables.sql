--
-- Base de données : sti2025_8h30
--

CREATE TABLE `document` (
  `idDoc` varchar(5) NOT NULL,
  `nomDoc` varchar(50) NOT NULL DEFAULT '',
  `dateCreation` datetime NOT NULL,
  PRIMARY KEY (`idDoc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `document` (`idDoc`, `nomDoc`, `dateCreation`) VALUES
('D0001', 'Liste employés.pdf', '2025-02-15 09:14:39'),
('D0002', 'Demande de congés.docx', '2021-10-09 08:10:09'),
('D0003', 'Réclamation ouvriers.docx', '2022-02-07 11:00:29'),
('D0004', 'Statistiques2024.xlsx', '2025-01-31 07:00:20');

-- --------------------------------------------------------

CREATE TABLE `utilisateur` (
  `idUtil` varchar(4) NOT NULL,
  `nomPrenom` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`idUtil`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `utilisateur` (`idUtil`, `nomPrenom`) VALUES
('U001', 'Ali GAFSI'),
('U002', 'Mohamed SOUSSI'),
('U003', 'Karima TOUNSI'),
('U004', 'Kamel SFAXI'),
('U005', 'Houda JANDOUBI'),
('U006', 'Taoufik BEJI');

-- --------------------------------------------------------

CREATE TABLE `droit` (
  `idDoc` varchar(5) NOT NULL,
  `idUtil` varchar(4) NOT NULL,
  `ecriture` char(1) NOT NULL,
  `lecture` char(1) NOT NULL,
  `impression` char(1) NOT NULL,
  PRIMARY KEY (`idDoc`, `idUtil`),
  CONSTRAINT `chk_ecriture` CHECK (`ecriture` IN ('O', 'N')),
  CONSTRAINT `chk_lecture` CHECK (`lecture` IN ('O', 'N')),
  CONSTRAINT `chk_impression` CHECK (`impression` IN ('O', 'N')),
  CONSTRAINT `fk_droit_doc` FOREIGN KEY (`idDoc`) REFERENCES `document` (`idDoc`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_droit_util` FOREIGN KEY (`idUtil`) REFERENCES `utilisateur` (`idUtil`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `droit` (`idDoc`, `idUtil`, `ecriture`, `lecture`, `impression`) VALUES
('D0001', 'U001', 'O', 'O', 'O'),
('D0001', 'U002', 'N', 'O', 'O'),
('D0002', 'U003', 'O', 'O', 'N'),
('D0003', 'U004', 'N', 'O', 'N'),
('D0004', 'U005', 'O', 'O', 'O'),
('D0004', 'U006', 'N', 'O', 'O');
