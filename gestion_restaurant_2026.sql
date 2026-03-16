-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 16 mars 2026 à 14:44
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
-- Base de données : `gestion_restaurant_2026`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id_cat` int(11) NOT NULL,
  `nom_cat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_cat`, `nom_cat`) VALUES
(1, 'Cafe'),
(2, 'Plat '),
(5, 'Boisson'),
(6, 'Plat du jour');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id_com` int(11) NOT NULL,
  `id_prod` int(11) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `date_com` datetime DEFAULT current_timestamp(),
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `configuration_finance`
--

CREATE TABLE `configuration_finance` (
  `id_conf` int(11) NOT NULL,
  `nom_taxe` varchar(50) DEFAULT NULL,
  `pourcentage_taxe` decimal(5,2) DEFAULT NULL,
  `pourcentage_rabais` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `configuration_finance`
--

INSERT INTO `configuration_finance` (`id_conf`, `nom_taxe`, `pourcentage_taxe`, `pourcentage_rabais`) VALUES
(1, 'TCA', 10.00, 5.00);

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id_prod` int(11) NOT NULL,
  `nom_prod` varchar(150) NOT NULL,
  `prix_prod` decimal(10,2) NOT NULL,
  `id_cat` int(11) DEFAULT NULL,
  `qte_stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id_prod`, `nom_prod`, `prix_prod`, `id_cat`, `qte_stock`) VALUES
(1, 'Espresso', 150.00, 1, 24),
(2, 'Pizza Pepperoni', 850.00, 2, 18),
(6, 'Prestige', 250.00, 5, 5),
(7, 'Maltah', 125.00, 5, 8);

-- --------------------------------------------------------

--
-- Structure de la table `stock`
--

CREATE TABLE `stock` (
  `id_stock` int(11) NOT NULL,
  `id_prod` int(11) DEFAULT NULL,
  `quantite_ajoute` int(11) DEFAULT NULL,
  `date_entree` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_user` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `sexe` enum('F','M') DEFAULT NULL,
  `droits` varchar(50) DEFAULT NULL,
  `compte` varchar(50) DEFAULT NULL,
  `mot_de_passe` varchar(255) DEFAULT NULL,
  `role` enum('admin','vendeur') DEFAULT 'vendeur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_user`, `nom`, `prenom`, `sexe`, `droits`, `compte`, `mot_de_passe`, `role`) VALUES
(1, 'Constant', 'Fred', 'M', 'Administrateur', 'fredadmin', 'admin123', 'admin'),
(4, 'JEAN FILS', 'Rama', 'F', 'Vendeur', 'rama', '1234', 'vendeur');

-- --------------------------------------------------------

--
-- Structure de la table `ventes`
--

CREATE TABLE `ventes` (
  `id_vente` int(11) NOT NULL,
  `id_prod` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `qte` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `date_v` datetime DEFAULT NULL,
  `rabais` decimal(10,2) DEFAULT 0.00,
  `taxe` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ventes`
--

INSERT INTO `ventes` (`id_vente`, `id_prod`, `id_user`, `qte`, `total`, `date_v`, `rabais`, `taxe`) VALUES
(1, 7, 1, 4, 500.00, '2026-03-16 00:49:48', 0.00, 0.00),
(2, 2, 1, 1, 850.00, '2026-03-16 00:50:14', 0.00, 0.00),
(3, 2, 1, 1, 850.00, '2026-03-16 00:51:48', 0.00, 0.00),
(4, 2, 1, 1, 850.00, '2026-03-16 00:57:54', 0.00, 0.00),
(5, 6, 1, 1, 250.00, '2026-03-16 00:57:54', 0.00, 0.00),
(6, 7, 1, 1, 125.00, '2026-03-16 01:12:51', 0.00, 0.00),
(7, 2, 1, 1, 850.00, '2026-03-16 01:15:31', 0.00, 0.00),
(8, 1, 1, 2, 300.00, '2026-03-16 01:18:15', 0.00, 0.00),
(9, 6, 1, 3, 750.00, '2026-03-16 01:18:15', 0.00, 0.00),
(10, 7, 1, 1, 125.00, '2026-03-16 01:18:15', 0.00, 0.00),
(11, 1, 4, 1, 150.00, '2026-03-16 01:29:17', 0.00, 0.00),
(12, 6, 4, 1, 250.00, '2026-03-16 01:29:17', 0.00, 0.00),
(13, 1, 4, 1, 150.00, '2026-03-16 01:30:06', 0.00, 0.00),
(14, 1, 1, 2, 300.00, '2026-03-16 01:58:33', 0.00, 0.00);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_cat`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id_com`),
  ADD KEY `id_prod` (`id_prod`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `configuration_finance`
--
ALTER TABLE `configuration_finance`
  ADD PRIMARY KEY (`id_conf`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id_prod`),
  ADD KEY `id_cat` (`id_cat`);

--
-- Index pour la table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id_stock`),
  ADD KEY `id_prod` (`id_prod`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `compte` (`compte`);

--
-- Index pour la table `ventes`
--
ALTER TABLE `ventes`
  ADD PRIMARY KEY (`id_vente`),
  ADD KEY `id_prod` (`id_prod`),
  ADD KEY `id_user` (`id_user`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id_cat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id_com` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `configuration_finance`
--
ALTER TABLE `configuration_finance`
  MODIFY `id_conf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id_prod` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `stock`
--
ALTER TABLE `stock`
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `ventes`
--
ALTER TABLE `ventes`
  MODIFY `id_vente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`id_prod`) REFERENCES `produits` (`id_prod`),
  ADD CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `utilisateurs` (`id_user`);

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`id_cat`) REFERENCES `categories` (`id_cat`) ON DELETE CASCADE;

--
-- Contraintes pour la table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_ibfk_1` FOREIGN KEY (`id_prod`) REFERENCES `produits` (`id_prod`);

--
-- Contraintes pour la table `ventes`
--
ALTER TABLE `ventes`
  ADD CONSTRAINT `ventes_ibfk_1` FOREIGN KEY (`id_prod`) REFERENCES `produits` (`id_prod`),
  ADD CONSTRAINT `ventes_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `utilisateurs` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
