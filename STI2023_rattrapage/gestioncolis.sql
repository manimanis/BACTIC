-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 09:11 AM
-- Server version: 10.6.17-MariaDB-1:10.6.17+maria~ubu2204
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gestioncolis`
--

-- --------------------------------------------------------

--
-- Table structure for table `colis`
--

CREATE TABLE `colis` (
  `idColis` int(11) NOT NULL,
  `dateColis` datetime NOT NULL,
  `nomDest` varchar(100) NOT NULL,
  `adrDest` varchar(100) NOT NULL,
  `codePostal` int(11) NOT NULL,
  `fragile` char(1) NOT NULL,
  `etat` int(11) NOT NULL DEFAULT 0,
  `cinExp` varchar(8) NOT NULL,
  `idTrans` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `colis`
--

INSERT INTO `colis` (`idColis`, `dateColis`, `nomDest`, `adrDest`, `codePostal`, `fragile`, `etat`, `cinExp`, `idTrans`) VALUES
(1, '2024-05-06 05:57:28', 'Une Personne', '8 Rue Riadh', 4011, 'F', 0, '12233445', 'BC542'),
(2, '2024-05-06 07:07:18', 'Salem Ben Salem', '9 Rue des Jasmins', 4011, 'N', 1, '12345678', 'BC542'),
(3, '2024-05-06 07:17:00', 'Saoussen Harroura', '58 Route Mohamed V', 2036, 'F', 0, '12345678', 'AE512'),
(4, '2024-05-06 07:45:32', '    COUCOU   BOOKOO   ', 'Bld Mohamed V', 2000, 'F', 0, '12345678', 'BC542');

-- --------------------------------------------------------

--
-- Table structure for table `expediteur`
--

CREATE TABLE `expediteur` (
  `cinExp` varchar(8) NOT NULL,
  `nomExp` varchar(100) NOT NULL,
  `telExp` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expediteur`
--

INSERT INTO `expediteur` (`cinExp`, `nomExp`, `telExp`) VALUES
('12233445', 'Nejia Missaoui', '56565656'),
('12345678', 'Mohamed ben salah', '24242424');

-- --------------------------------------------------------

--
-- Table structure for table `transporteur`
--

CREATE TABLE `transporteur` (
  `idTrans` varchar(5) NOT NULL,
  `nomTrans` varchar(100) NOT NULL,
  `telTrans` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transporteur`
--

INSERT INTO `transporteur` (`idTrans`, `nomTrans`, `telTrans`) VALUES
('AE512', 'FastColis', '22333444'),
('B2355', 'RapideLiv', '99111222'),
('BC542', 'Express Service', '55666777');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `colis`
--
ALTER TABLE `colis`
  ADD PRIMARY KEY (`idColis`),
  ADD KEY `cinExp` (`cinExp`),
  ADD KEY `idTrans` (`idTrans`);

--
-- Indexes for table `expediteur`
--
ALTER TABLE `expediteur`
  ADD PRIMARY KEY (`cinExp`);

--
-- Indexes for table `transporteur`
--
ALTER TABLE `transporteur`
  ADD PRIMARY KEY (`idTrans`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `colis`
--
ALTER TABLE `colis`
  MODIFY `idColis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `colis`
--
ALTER TABLE `colis`
  ADD CONSTRAINT `colis_ibfk_1` FOREIGN KEY (`cinExp`) REFERENCES `expediteur` (`cinExp`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `colis_ibfk_2` FOREIGN KEY (`idTrans`) REFERENCES `transporteur` (`idTrans`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;