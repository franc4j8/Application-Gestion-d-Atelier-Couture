-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 04 avr. 2025 à 03:58
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `couture`
--

-- --------------------------------------------------------

--
-- Structure de la table `accessoire`
--

CREATE TABLE `accessoire` (
  `id` int(11) NOT NULL,
  `nom_article` varchar(100) NOT NULL,
  `qte` int(11) NOT NULL,
  `founisseur` varchar(100) NOT NULL,
  `email_four` varchar(100) NOT NULL,
  `tel_fourn` varchar(100) NOT NULL,
  `montant` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `accessoire`
--

INSERT INTO `accessoire` (`id`, `nom_article`, `qte`, `founisseur`, `email_four`, `tel_fourn`, `montant`) VALUES
(26, 'ciseaux', 27, 'pince Pro', 'pincPro@gmail.com', '697623771', 22500);

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `mdp` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `nom_utilisateur` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `mdp`, `email`, `nom_utilisateur`) VALUES
(2, 'franc1965', 'jadelfranc@gmail.com', 'Franc');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id` int(11) NOT NULL,
  `nom_client` varchar(50) DEFAULT NULL,
  `email_client` varchar(50) DEFAULT NULL,
  `num_client` varchar(50) DEFAULT NULL,
  `adresse_physique` varchar(50) NOT NULL,
  `notes_special` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `nom_client`, `email_client`, `num_client`, `adresse_physique`, `notes_special`) VALUES
(16, 'ive', 'iveconstant@gmail.com', '686726050', 'pk8', 'du lourd'),
(17, 'jadel', 'jadelfranc@gmail.com', '693928918', 'lOGBABA', 'UN WAX'),
(18, 'jadel', 'jadelfranc@gmail.com', '653036693', 'lOGBABA', 'UN WAX'),
(19, 'stella', 'stellacarelle@gmail.com', '676008755', 'logbessou', 'du lourd'),
(20, 'mgu', 'mgu@gmail.com', '682668267', 'logbessou', 'du lourd'),
(21, 'lys', 'lys@gmail.com', '670464347', 'logbessou', 'du lourd'),
(29, 'fl', 'god@gmail.cm', '682832595', 'makepe', ''),
(30, 'Famen', 'jadelfranc@gmail.com', '692827955', 'PK12', 'du lourd'),
(31, 'ndj', 'ndj@gmail.com', '676008755', 'Adem', 'du lourd');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `modele` varchar(50) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `percu` decimal(10,2) NOT NULL,
  `date_livraison` date DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `etat` varchar(100) NOT NULL DEFAULT 'non commence'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `client_id`, `modele`, `montant`, `percu`, `date_livraison`, `description`, `etat`) VALUES
(53, 17, 'design', 50000.00, 0.00, '2025-03-24', '', 'En cours'),
(54, 16, 'veste', 12000.00, 10000.00, '2025-03-07', 'Du lourd', 'Terminée'),
(61, 19, 'la jupe', 10000.00, 3000.00, '2025-04-02', 'Du lourd', 'En attente'),
(62, 29, 'jupe', 5000.00, 0.00, '2025-03-15', '', 'Terminé'),
(63, 29, 'jupe', 5000.00, 2000.00, '2025-04-03', 'un modèle lourd', 'Terminée'),
(65, 30, 'jogginx', 30000.00, 0.00, '2025-04-05', '', 'Terminée'),
(66, 30, 'pagne', 30000.00, 10000.00, '2025-04-02', 'du lourd', 'En cours'),
(67, 31, 'culotte', 12000.00, 0.00, '2025-04-05', '', 'Terminée'),
(68, 21, 'culotte', 25000.00, 0.00, '2025-04-06', '', 'Non commencé');

-- --------------------------------------------------------

--
-- Structure de la table `mesure_client`
--

CREATE TABLE `mesure_client` (
  `id_mesure` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `tour_de_cou` decimal(5,2) DEFAULT NULL,
  `carrure` decimal(5,2) DEFAULT NULL,
  `tour_de_poitrine` decimal(5,2) DEFAULT NULL,
  `hauteur_poitrine` decimal(5,2) DEFAULT NULL,
  `tour_de_dessous_poitrine` decimal(5,2) DEFAULT NULL,
  `longueur_entrejambe` decimal(5,2) DEFAULT NULL,
  `largeur_de_dos` decimal(5,2) DEFAULT NULL,
  `longueur_de_dos` decimal(5,2) DEFAULT NULL,
  `longueur_de_buste` decimal(5,2) DEFAULT NULL,
  `tour_de_bras` decimal(5,2) DEFAULT NULL,
  `manche` decimal(5,2) DEFAULT NULL,
  `tour_de_poignet` decimal(5,2) DEFAULT NULL,
  `tour_de_taille` decimal(5,2) DEFAULT NULL,
  `hauteur_de_taille` decimal(5,2) DEFAULT NULL,
  `tour_de_bassin` decimal(5,2) DEFAULT NULL,
  `hauteur_de_bassin` decimal(5,2) DEFAULT NULL,
  `tour_cuisse` decimal(5,2) DEFAULT NULL,
  `tour_genou` decimal(5,2) DEFAULT NULL,
  `tour_mollet` decimal(5,2) DEFAULT NULL,
  `tour_cheville` decimal(5,2) DEFAULT NULL,
  `longueur_total` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `mesure_client`
--

INSERT INTO `mesure_client` (`id_mesure`, `id_client`, `tour_de_cou`, `carrure`, `tour_de_poitrine`, `hauteur_poitrine`, `tour_de_dessous_poitrine`, `longueur_entrejambe`, `largeur_de_dos`, `longueur_de_dos`, `longueur_de_buste`, `tour_de_bras`, `manche`, `tour_de_poignet`, `tour_de_taille`, `hauteur_de_taille`, `tour_de_bassin`, `hauteur_de_bassin`, `tour_cuisse`, `tour_genou`, `tour_mollet`, `tour_cheville`, `longueur_total`) VALUES
(1, 16, 125.00, 0.00, 0.00, 0.00, 0.00, 250.00, 0.00, 50.00, 60.00, 7.00, 0.00, 0.00, 0.00, 75.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 50.00),
(2, 17, 175.00, 20.00, 45.00, 52.00, 120.00, 63.00, 57.00, 20.00, 59.00, 20.00, 10.00, 40.00, 90.00, 4.00, 25.00, 25.00, 10.00, 60.00, 14.00, 20.00, 120.00),
(3, 18, 175.00, 20.00, 45.00, 52.00, 120.00, 63.00, 57.00, 20.00, 59.00, 20.00, 10.00, 40.00, 90.00, 4.00, 25.00, 25.00, 10.00, 60.00, 14.00, 20.00, 120.00),
(4, 19, 84.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(5, 20, 84.00, 0.00, 0.00, 0.00, 3.00, 0.00, 0.00, 0.00, 23.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(6, 21, 84.00, 0.00, 0.00, 0.00, 3.00, 98.00, 0.00, 0.00, 23.00, 0.00, 0.00, 0.00, 0.00, 0.00, 87.00, 9.00, 2.00, 0.00, 0.00, 0.00, 0.00),
(13, 28, 20.00, 50.00, 41.00, 0.00, 0.00, 0.00, 14.00, 0.00, 0.00, 0.00, 0.00, 121.00, 0.00, 0.00, 0.00, 45.00, 0.00, 0.00, 74.00, 0.00, 54.00),
(14, 29, 10.00, 12.00, 25.00, 30.00, 0.00, 0.00, 8.00, 0.00, 15.00, 0.00, 0.00, 0.00, 0.00, 0.00, 12.00, 50.00, 0.00, 20.00, 0.00, 0.00, 12.00),
(15, 30, 12.00, 0.00, 0.00, 0.00, 0.00, 34.00, 0.00, 0.00, 0.00, 0.00, 0.00, 9.00, 23.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 90.00, 55.00),
(16, 31, 50.00, 0.00, 20.00, 0.00, 0.00, 70.00, 0.00, 0.00, 46.00, 0.00, 0.00, 12.00, 0.00, 0.00, 0.00, 0.00, 54.00, 28.00, 0.00, 0.00, 180.00);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `statut` enum('non_lu','lu') DEFAULT 'non_lu',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `message`, `statut`, `date_creation`) VALUES
(1, 'Rendez-vous imminent avec jadel le 2025-04-05', 'lu', '2025-04-03 23:17:18'),
(2, 'Rendez-vous imminent avec sorel le 2025-04-05', 'lu', '2025-04-03 23:18:45'),
(3, 'Rendez-vous imminent avec paul le 2025-04-05', 'lu', '2025-04-03 23:22:22'),
(4, 'Rendez-vous imminent avec stezee le 2025-04-05', 'lu', '2025-04-03 23:25:49'),
(5, 'Rendez-vous imminent avec jean le 2025-04-05', 'lu', '2025-04-03 23:35:44'),
(6, 'Rendez-vous imminent avec Famen le 2025-04-05', 'non_lu', '2025-04-03 23:46:37');

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

CREATE TABLE `rendez_vous` (
  `id` int(11) NOT NULL,
  `nom_client` varchar(100) NOT NULL,
  `email_client` varchar(100) NOT NULL,
  `numero_client` varchar(100) NOT NULL,
  `date_rendez-vous` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id`, `nom_client`, `email_client`, `numero_client`, `date_rendez-vous`) VALUES
(6, 'Famen', 'jadel@gmail.cm', '692827955', '2025-04-05'),
(7, 'jadel', 'jadelfranc@gmail.fr', '0697603770', '2025-04-05'),
(9, 'stezee', 'stz@gmail.com', '697623771', '2025-04-07'),
(10, 'jadel', 'jadelfranc@gmail.com', '697603770', '2025-04-05'),
(14, 'jean', 'jdk@gmail.com', '695682154', '2025-04-25');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `accessoire`
--
ALTER TABLE `accessoire`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`);

--
-- Index pour la table `mesure_client`
--
ALTER TABLE `mesure_client`
  ADD PRIMARY KEY (`id_mesure`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `accessoire`
--
ALTER TABLE `accessoire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT pour la table `mesure_client`
--
ALTER TABLE `mesure_client`
  MODIFY `id_mesure` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
