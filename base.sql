-- phpMyAdmin SQL Dump
-- version 5.2.1deb1+deb12u1
-- https://www.phpmyadmin.net/
--
-- Généré le : dim. 06 déc. 2026 à 22:16
-- Version du serveur : 10.11.19-MariaDB-0+deb12u1-log
-- Version de PHP : 8.2.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : site cinéma (démo)
--

-- --------------------------------------------------------

--
-- Structure de la table `Film`
--

CREATE TABLE `Film` (
  `visa` int(11) NOT NULL,
  `nom` text DEFAULT NULL,
  `duree` int(11) DEFAULT NULL,
  `id_real` int(11) DEFAULT NULL,
  `id_genre` int(11) DEFAULT NULL,
  `annee` int(11) DEFAULT NULL,
  `resume` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Film`
--

INSERT INTO `Film` (`visa`, `nom`, `duree`, `id_real`, `id_genre`, `annee`, `resume`) VALUES
(2001, 'Dune: Deuxième Partie', 166, 101, 1, 2024, 'Paul Atréides s\'unit à Chani et aux Fremen pour mener la révolte contre ceux qui ont détruit sa famille.'),
(2002, 'Le Garçon et le Héron', 124, 102, 2, 2023, 'Après la disparition de sa mère, Mahito doit quitter Tokyo pour partir vivre à la campagne dans le village où elle a grandi.'),
(2004, 'Inception', 148, 104, 1, 2010, 'Dom Cobb est un voleur expérimenté dont la spécialité consiste à s\'approprier les secrets les plus précieux d\'un individu pendant qu\'il rêve.'),
(2005, 'Astérix et Obélix : Mission Cléopâtre', 107, 105, 5, 2002, 'Cléopâtre décide de construire un palais en plein désert en l\'espace de trois mois pour prouver à César la grandeur de son peuple.'),
(2006, 'Le Seigneur des Anneaux : La Communauté de l\'Anneau', 178, 106, 7, 2001, 'Un jeune Hobbit hérite d\'un anneau unique et doit le détruire pour sauver la Terre du Milieu.'),
(2007, 'Alien, le huitième passager', 117, 107, 8, 1979, 'L\'équipage d\'un vaisseau spatial commercial est réveillé de son hyper-sommeil pour enquêter sur un appel de détresse.'),
(2008, 'Seven', 127, 108, 9, 1995, 'Deux détectives traquent un tueur en série qui utilise les sept péchés capitaux comme motifs pour ses meurtres.'),
(2009, 'Avatar', 162, 109, 1, 2009, 'Un marine paraplégique est envoyé sur la lune Pandora pour une mission unique, mais se retrouve déchiré entre deux mondes.'),
(2010, 'Gladiator', 155, 107, 4, 2000, 'Un général romain trahi et réduit en esclavage revient à Rome en tant que gladiateur pour se venger.');

-- --------------------------------------------------------

--
-- Structure de la table `Genre`
--

CREATE TABLE `Genre` (
  `id_genre` int(11) NOT NULL,
  `nom_genre` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Genre`
--

INSERT INTO `Genre` (`id_genre`, `nom_genre`) VALUES
(1, 'Science-Fiction'),
(2, 'Animation'),
(4, 'Action'),
(5, 'Comédie'),
(7, 'Fantastique'),
(8, 'Horreur'),
(9, 'Policier');

-- --------------------------------------------------------

--
-- Structure de la table `Projection`
--

CREATE TABLE `Projection` (
  `visa` int(11) NOT NULL,
  `num` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Projection`
--

INSERT INTO `Projection` (`visa`, `num`, `date`, `heure_debut`) VALUES
(2001, 1, '2026-06-20', '20:30:00'),
(2001, 2, '2026-06-21', '14:00:00'),
(2002, 3, '2026-06-20', '10:30:00'),
(2004, 1, '2026-06-23', '21:00:00'),
(2005, 3, '2026-06-21', '15:30:00'),
(2007, 1, '2026-06-24', '22:00:00'),
(2007, 1, '2026-07-02', '12:48:00'),
(2007, 3, '2006-01-10', '22:00:00'),
(2008, 2, '2026-06-21', '21:00:00'),
(2010, 1, '2026-06-21', '20:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `Realisateur`
--

CREATE TABLE `Realisateur` (
  `id_real` int(11) NOT NULL,
  `nom` text DEFAULT NULL,
  `prenom` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Realisateur`
--

INSERT INTO `Realisateur` (`id_real`, `nom`, `prenom`) VALUES
(101, 'Villeneuve', 'Denis'),
(102, 'Miyazaki', 'Hayao'),
(103, 'Triet', 'Justine'),
(104, 'Nolan', 'Christopher'),
(105, 'Chabat', 'Alain'),
(106, 'Jackson', 'Peter'),
(107, 'Scott', 'Ridley'),
(108, 'Fincher', 'David'),
(109, 'Cameron', 'James');

-- --------------------------------------------------------

--
-- Structure de la table `Salle`
--

CREATE TABLE `Salle` (
  `num` int(11) NOT NULL,
  `capacite` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Salle`
--

INSERT INTO `Salle` (`num`, `capacite`) VALUES
(1, 450),
(2, 300),
(3, 150);

-- --------------------------------------------------------

--
-- Structure de la table `Utilisateur`
--

CREATE TABLE `Utilisateur` (
  `login` varchar(20) NOT NULL,
  `mdp` varchar(20) DEFAULT NULL,
  `nom` text DEFAULT NULL,
  `prenom` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Utilisateur`
--

INSERT INTO `Utilisateur` (`login`, `mdp`, `nom`, `prenom`) VALUES
('admin_jean', 'motdepasseSécurisé1!', 'Dupont', 'Jean'),
('alice_cine', 'azerty123', 'Martin', 'Alice');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Film`
--
ALTER TABLE `Film`
  ADD PRIMARY KEY (`visa`),
  ADD KEY `id_real` (`id_real`),
  ADD KEY `id_genre` (`id_genre`);

--
-- Index pour la table `Genre`
--
ALTER TABLE `Genre`
  ADD PRIMARY KEY (`id_genre`);

--
-- Index pour la table `Projection`
--
ALTER TABLE `Projection`
  ADD PRIMARY KEY (`visa`,`num`,`date`,`heure_debut`),
  ADD KEY `num` (`num`);

--
-- Index pour la table `Realisateur`
--
ALTER TABLE `Realisateur`
  ADD PRIMARY KEY (`id_real`);

--
-- Index pour la table `Salle`
--
ALTER TABLE `Salle`
  ADD PRIMARY KEY (`num`);

--
-- Index pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  ADD PRIMARY KEY (`login`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Film`
--
ALTER TABLE `Film`
  ADD CONSTRAINT `Film_ibfk_1` FOREIGN KEY (`id_real`) REFERENCES `Realisateur` (`id_real`),
  ADD CONSTRAINT `Film_ibfk_2` FOREIGN KEY (`id_genre`) REFERENCES `Genre` (`id_genre`);

--
-- Contraintes pour la table `Projection`
--
ALTER TABLE `Projection`
  ADD CONSTRAINT `Projection_ibfk_1` FOREIGN KEY (`visa`) REFERENCES `Film` (`visa`),
  ADD CONSTRAINT `Projection_ibfk_2` FOREIGN KEY (`num`) REFERENCES `Salle` (`num`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
