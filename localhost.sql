-- phpMyAdmin SQL Dump
-- version 5.1.4
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mer. 25 nov. 2026 à 14:40
-- Version du serveur : 10.5.29-MariaDB-0+deb11u1
-- Version de PHP : 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `corderocamargoa`
--
CREATE DATABASE IF NOT EXISTS `corderocamargoa` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `corderocamargoa`;

-- --------------------------------------------------------

--
-- Structure de la table `passager`
--

CREATE TABLE `passager` (
  `trajetId` int(11) NOT NULL,
  `passagerLogin` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `passager`
--

INSERT INTO `passager` (`trajetId`, `passagerLogin`) VALUES
(1, 'corderoa'),
(1, 'prowerm');

-- --------------------------------------------------------

--
-- Structure de la table `p_commande`
--

CREATE TABLE `p_commande` (
  `idCommande` int(11) NOT NULL,
  `loginUtilisateur` varchar(50) DEFAULT NULL,
  `dateCommande` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `p_commande`
--

INSERT INTO `p_commande` (`idCommande`, `loginUtilisateur`, `dateCommande`) VALUES
(1, 'demo_client', '2026-11-10 15:00:00'),
(2, 'demo_client', '2026-11-11 16:30:00');

-- --------------------------------------------------------

--
-- Structure de la table `p_commande_produit`
--

CREATE TABLE `p_commande_produit` (
  `idLigne` int(11) NOT NULL,
  `idCommande` int(11) NOT NULL,
  `idProduit` int(11) DEFAULT NULL,
  `titreManga` varchar(150) NOT NULL,
  `prixAchat` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `p_commande_produit`
--

INSERT INTO `p_commande_produit` (`idLigne`, `idCommande`, `idProduit`, `titreManga`, `prixAchat`) VALUES
(1, 1, 1, 'One Piece - Tome 1', '7.20'),
(2, 1, 2, 'Naruto - Tome 1', '7.30'),
(3, 2, 4, 'Death Note - Tome 1', '7.95');

-- --------------------------------------------------------

--
-- Structure de la table `p_produit`
--

CREATE TABLE `p_produit` (
  `idProduit` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `auteur` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `prix` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `p_produit`
--

INSERT INTO `p_produit` (`idProduit`, `titre`, `auteur`, `description`, `prix`) VALUES
(1, 'One Piece - Tome 1', 'Eiichiro Oda', 'Début des aventures de Luffy.', '7.20'),
(2, 'Naruto - Tome 1', 'Masashi Kishimoto', 'Un jeune ninja rêve de devenir Hokage.', '7.30'),
(3, 'Dragon Ball - Tome 1', 'Akira Toriyama', 'Les premières aventures de Son Goku.', '7.20'),
(4, 'Death Note - Tome 1', 'Tsugumi Ohba', 'Un carnet aux pouvoirs redoutables.', '7.95'),
(5, 'Demon Slayer - Tome 1', 'Koyoharu Gotouge', 'Tanjiro part combattre les démons.', '7.29'),
(6, 'Jujutsu Kaisen - Tome 1', 'Gege Akutami', 'Yuji découvre le monde des fléaux.', '7.30');

-- --------------------------------------------------------

--
-- Structure de la table `p_utilisateur`
--

CREATE TABLE `p_utilisateur` (
  `login` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `mdpHache` varchar(256) NOT NULL,
  `estAdmin` tinyint(1) NOT NULL DEFAULT 0,
  `email` varchar(256) DEFAULT NULL,
  `emailAValider` varchar(256) DEFAULT NULL,
  `nonce` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `p_utilisateur`
--

INSERT INTO `p_utilisateur` (`login`, `nom`, `prenom`, `mdpHache`, `estAdmin`, `email`, `emailAValider`, `nonce`) VALUES
('demo_admin', 'Exemple', 'Admin', '$2y$12$UMweg/qi9Mw7ns4gQ9Dt.uG20XKDt1fDAXm7lRQI9oar17u.eCkFK', 1, 'admin@yopmail.com', NULL, NULL),
('demo_client', 'Exemple', 'Client', '$2y$12$Tzk5moPn0FDsO0Vk4qNTde9CN8y6rRkfgPmTGdmnhUVj5qFm68W3S', 0, 'client@yopmail.com', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `trajet`
--

CREATE TABLE `trajet` (
  `id` int(11) NOT NULL,
  `depart` varchar(64) NOT NULL,
  `arrivee` varchar(64) NOT NULL,
  `date` date NOT NULL,
  `prix` int(11) NOT NULL,
  `conducteurLogin` varchar(64) NOT NULL,
  `nonFumeur` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `trajet`
--

INSERT INTO `trajet` (`id`, `depart`, `arrivee`, `date`, `prix`, `conducteurLogin`, `nonFumeur`) VALUES
(1, 'Montpellier', 'Sète', '2026-09-19', 20, 'conducteurt', 0),
(2, 'Sète', 'Montpellier', '2026-09-20', 25, 'conducteurt', 0),
(3, 'Sette', 'Montppelier', '2026-09-09', 20, 'conducteurt', 1);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `login` varchar(64) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `prenom` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`login`, `nom`, `prenom`) VALUES
('<h1>Hack', 'h', 'h'),
('conducteurt', 'Conducteur', 'Test'),
('corderoa', 'Cordero', 'Andrés'),
('corderom', 'Cordero', 'Martin'),
('corderoprowerc', 'Cordero Prower', 'Chip'),
('corderoprowerv', 'Cordero Prower', 'Venus'),
('er', 'er', 'err'),
('leblancj', 'Leblac', 'Jean'),
('prowerm', 'Prower', 'Miles'),
('rosea', 'Rose', 'Amy'),
('theequidnak', 'The Equidna', 'Knuckles'),
('thehedgedogs', 'The Hedgedog', 'Sonic'),
('turinga', 'Turing', 'Alan');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur2`
--

CREATE TABLE `utilisateur2` (
  `login` varchar(64) NOT NULL,
  `nom` varchar(64) NOT NULL,
  `prenom` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `passager`
--
ALTER TABLE `passager`
  ADD PRIMARY KEY (`trajetId`,`passagerLogin`),
  ADD KEY `fk_passagerLogin` (`passagerLogin`);

--
-- Index pour la table `p_commande`
--
ALTER TABLE `p_commande`
  ADD PRIMARY KEY (`idCommande`),
  ADD KEY `loginUtilisateur` (`loginUtilisateur`);

--
-- Index pour la table `p_commande_produit`
--
ALTER TABLE `p_commande_produit`
  ADD PRIMARY KEY (`idLigne`),
  ADD KEY `idCommande` (`idCommande`),
  ADD KEY `idProduit` (`idProduit`);

--
-- Index pour la table `p_produit`
--
ALTER TABLE `p_produit`
  ADD PRIMARY KEY (`idProduit`);

--
-- Index pour la table `p_utilisateur`
--
ALTER TABLE `p_utilisateur`
  ADD PRIMARY KEY (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `trajet`
--
ALTER TABLE `trajet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trajet_ibfk_1` (`conducteurLogin`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`login`);

--
-- Index pour la table `utilisateur2`
--
ALTER TABLE `utilisateur2`
  ADD PRIMARY KEY (`login`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `p_commande`
--
ALTER TABLE `p_commande`
  MODIFY `idCommande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `p_commande_produit`
--
ALTER TABLE `p_commande_produit`
  MODIFY `idLigne` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `p_produit`
--
ALTER TABLE `p_produit`
  MODIFY `idProduit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `trajet`
--
ALTER TABLE `trajet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `passager`
--
ALTER TABLE `passager`
  ADD CONSTRAINT `fk_passagerLogin` FOREIGN KEY (`passagerLogin`) REFERENCES `utilisateur` (`login`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trajetId` FOREIGN KEY (`trajetId`) REFERENCES `trajet` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `p_commande`
--
ALTER TABLE `p_commande`
  ADD CONSTRAINT `p_commande_ibfk_1` FOREIGN KEY (`loginUtilisateur`) REFERENCES `p_utilisateur` (`login`) ON DELETE SET NULL;

--
-- Contraintes pour la table `p_commande_produit`
--
ALTER TABLE `p_commande_produit`
  ADD CONSTRAINT `p_commande_produit_ibfk_1` FOREIGN KEY (`idCommande`) REFERENCES `p_commande` (`idCommande`) ON DELETE CASCADE,
  ADD CONSTRAINT `p_commande_produit_ibfk_2` FOREIGN KEY (`idProduit`) REFERENCES `p_produit` (`idProduit`) ON DELETE SET NULL;

--
-- Contraintes pour la table `trajet`
--
ALTER TABLE `trajet`
  ADD CONSTRAINT `trajet_ibfk_1` FOREIGN KEY (`conducteurLogin`) REFERENCES `utilisateur` (`login`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
