-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 12 nov. 2025 à 14:16
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet_fede`
--

-- --------------------------------------------------------

--
-- Structure de la table `cr`
--

DROP TABLE IF EXISTS `cr`;
CREATE TABLE `cr` (
  `num` bigint(20) NOT NULL AUTO_INCREMENT,
  `date_cr` date DEFAULT NULL,
  `descriptif` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `vu` tinyint(1) DEFAULT 0,
  `datetime` datetime DEFAULT NULL,
  `num_utilisateur` int(10) DEFAULT NULL,
  `id_eleve` int(10) DEFAULT NULL,
  PRIMARY KEY (`num`),
  KEY `num_utilisateur` (`num_utilisateur`),
  KEY `id_eleve` (`id_eleve`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `stage`
--

DROP TABLE IF EXISTS `stage`;
CREATE TABLE `stage` (
  `num` int(10) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `adresse` varchar(100) DEFAULT NULL,
  `CP` int(10) DEFAULT NULL,
  `ville` varchar(40) DEFAULT NULL,
  `tel` int(30) DEFAULT NULL,
  `libelleStage` varchar(500) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `num_tuteur` int(10) DEFAULT NULL,
  PRIMARY KEY (`num`),
  KEY `num_tuteur` (`num_tuteur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tuteur`
--

DROP TABLE IF EXISTS `tuteur`;
CREATE TABLE `tuteur` (
  `num` int(10) NOT NULL AUTO_INCREMENT,
  `nom` varchar(40) NOT NULL,
  `prenom` varchar(40) NOT NULL,
  `tel` int(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE `utilisateur` (
  `num` int(10) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(10) DEFAULT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `tel` int(20) DEFAULT NULL,
  `login` varchar(100) NOT NULL,
  `motdepasse` varchar(255) NOT NULL,
  `type` int(1) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `option` int(1) DEFAULT NULL,
  `num_stage` int(10) DEFAULT NULL,
  PRIMARY KEY (`num`),
  UNIQUE KEY `login` (`login`),
  KEY `num_stage` (`num_stage`),
  KEY `id_eleve` (`id_eleve`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`num`, `nom`, `prenom`, `tel`, `login`, `motdepasse`, `type`, `email`, `option`, `num_stage`, `id_eleve`) VALUES
(0, 'Essam', 'Frederick', NULL, 'frederick.essam', '903b6b8d5beaa63b7a6f09f97d0d4c0a', 1, 'fredessam55@gmail.com', NULL, NULL, 0),
(1, 'Dupont', 'Marie', 123456789, 'marie.dupont', '482c811da5d5b4bc6d497ffa98491e38', 2, 'marie.dupont@email.com', 1, NULL, 1),
(2, 'Martin', 'Pierre', 234567891, 'pierre.martin', '482c811da5d5b4bc6d497ffa98491e38', 2, 'pierre.martin@email.com', 2, NULL, 2),
(3, 'Bernard', 'Sophie', 345678912, 'sophie.bernard', '482c811da5d5b4bc6d497ffa98491e38', 3, 'sophie.bernard@email.com', 1, NULL, 3),
(4, 'Dubois', 'Luc', 456789123, 'luc.dubois', '482c811da5d5b4bc6d497ffa98491e38', 2, 'luc.dubois@email.com', 3, NULL, 4),
(5, 'Moreau', 'Alice', 567891234, 'alice.moreau', '482c811da5d5b4bc6d497ffa98491e38', 3, 'alice.moreau@email.com', 2, NULL, 5);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `cr`
--
ALTER TABLE `cr`
  ADD CONSTRAINT `cr_ibfk_1` FOREIGN KEY (`num_utilisateur`) REFERENCES `utilisateur` (`num`),
  ADD CONSTRAINT `cr_ibfk_2` FOREIGN KEY (`id_eleve`) REFERENCES `utilisateur` (`num`);

--
-- Contraintes pour la table `stage`
--
ALTER TABLE `stage`
  ADD CONSTRAINT `stage_ibfk_1` FOREIGN KEY (`num_tuteur`) REFERENCES `tuteur` (`num`);

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `utilisateur_ibfk_1` FOREIGN KEY (`num_stage`) REFERENCES `stage` (`num`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
