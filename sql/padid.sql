-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 18 mai 2022 à 10:37
-- Version du serveur : 10.4.22-MariaDB
-- Version de PHP : 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `padid`
--

-- --------------------------------------------------------

--
-- Structure de la table `commentaire_users`
--

CREATE TABLE `commentaire_users` (
  `id` int(11) NOT NULL,
  `commentaire` text NOT NULL,
  `user_id_by` int(11) NOT NULL,
  `user_id_for` int(11) DEFAULT NULL,
  `note` decimal(10,0) NOT NULL,
  `date` date NOT NULL,
  `game_id` int(11) NOT NULL,
  `team_id_for` int(11) DEFAULT NULL,
  `statut_id` int(11) NOT NULL,
  `game_id_for` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `commentaire_users`
--

INSERT INTO `commentaire_users` (`id`, `commentaire`, `user_id_by`, `user_id_for`, `note`, `date`, `game_id`, `team_id_for`, `statut_id`, `game_id_for`) VALUES
(14, 'Proin varius nec enim ac ornare. Vestibulum feugiat, nisl non tempor dictum, neque massa imperdiet libero, sit amet faucibus justo nisi vitae elit. Aliquam fringilla in tortor eget molestie. Fusce porttitor hendrerit augue laoreet accumsan. Morbi hendrerit facilisis diam, non luctus justo molestie nec. Maecenas lectus purus, posuere bibendum tincidunt.', 2, 14, '2', '2022-05-18', 1, NULL, 1, NULL),
(15, 'Donec rhoncus ipsum ut felis auctor malesuada. Curabitur id ex a lorem dictum consectetur. Donec eu nunc ut felis porttitor dignissim. In et sollicitudin mauris, et condimentum arcu. Fusce sed sem non nibh suscipit consectetur vitae eget massa. Suspendisse gravida enim ac velit pretium convallis. Maecenas auctor efficitur tempus. Donec.', 2, 14, '5', '2022-05-18', 1, NULL, 1, NULL),
(17, 'Nulla iaculis orci et nibh scelerisque lacinia. Quisque vestibulum commodo eros at vestibulum. Aenean metus nunc, varius a lobortis eget, rutrum non erat. Sed ac sollicitudin lorem. Integer id lobortis mi. In leo erat, dictum sed sapien quis, efficitur facilisis sem. Class aptent taciti sociosqu ad litora torquent per conubia.', 2, NULL, '2', '2022-05-18', 1, 3, 4, NULL),
(18, 'Aenean turpis lectus, hendrerit at lacus nec, dignissim scelerisque magna. Aenean quam urna, tempus eget dapibus vel, finibus a eros. Donec libero ante, aliquet dapibus dui id, dignissim posuere mauris. Pellentesque sed ex ullamcorper, placerat lorem vitae, dignissim felis. Etiam fringilla ante a erat tincidunt vestibulum non eget velit. Quisque.', 7, 14, '2', '2022-05-18', 1, NULL, 1, NULL),
(19, 'Proin vel augue convallis, sagittis elit at, imperdiet elit. Vivamus ac magna vel sem ultrices faucibus. Fusce neque nulla, lacinia semper tortor eget, vestibulum malesuada odio. Duis molestie at ex ac consequat. Donec tristique tincidunt diam fringilla ornare. Cras sed magna justo. Etiam imperdiet finibus dui eget luctus. Duis imperdiet.', 2, NULL, '2', '2022-05-18', 2, 4, 4, NULL),
(20, 'In est erat, ultricies auctor elementum ac, eleifend quis neque. Pellentesque congue sodales fringilla. Quisque vitae nunc condimentum, volutpat orci eget, porttitor dui. Donec vel purus eget magna auctor lacinia gravida nec leo. Fusce tempor metus ac felis dignissim rutrum. Fusce ligula magna, tristique non luctus non, bibendum posuere leo.', 2, NULL, '1', '2022-05-18', 2, 4, 4, NULL),
(21, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse id tortor eget orci tincidunt lacinia sit amet nec velit. Ut eu porta enim. Ut accumsan, nisi vitae mattis iaculis, elit elit faucibus nibh, vel eleifend arcu urna at velit. Ut feugiat aliquet dictum. Fusce quis arcu eu felis rutrum vestibulum.', 4, 17, '5', '2022-05-18', 2, NULL, 1, NULL),
(22, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed faucibus sollicitudin justo, non maximus urna euismod in. Vestibulum eu arcu felis. Aliquam auctor eros erat, in mattis velit scelerisque eu. Mauris et mi non lectus lacinia ultricies ut ac nisl. Nam sed mollis ligula. Cras ac urna est. Aenean et.', 4, 15, '1', '2022-05-18', 1, NULL, 1, NULL),
(23, ';Ceci est un test', 2, 14, '5', '2022-05-18', 1, NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `liste_game`
--

CREATE TABLE `liste_game` (
  `id` int(11) NOT NULL,
  `game_name` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `liste_game`
--

INSERT INTO `liste_game` (`id`, `game_name`) VALUES
(1, 'League of legends'),
(2, 'Valorant'),
(3, 'Runeterra');

-- --------------------------------------------------------

--
-- Structure de la table `report`
--

CREATE TABLE `report` (
  `id` int(11) NOT NULL,
  `report_cont` varchar(255) NOT NULL,
  `users_id` int(11) NOT NULL,
  `commentaire_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `statut`
--

CREATE TABLE `statut` (
  `id` int(11) NOT NULL,
  `name_statut` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `statut`
--

INSERT INTO `statut` (`id`, `name_statut`) VALUES
(1, 'user'),
(2, 'pro'),
(3, 'admin'),
(4, 'team');

-- --------------------------------------------------------

--
-- Structure de la table `team`
--

CREATE TABLE `team` (
  `id` int(11) NOT NULL,
  `name` varchar(128) NOT NULL,
  `description` text NOT NULL,
  `game_id` int(11) NOT NULL,
  `note` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `team`
--

INSERT INTO `team` (`id`, `name`, `description`, `game_id`, `note`) VALUES
(1, 'Fnatic', '', 1, '5'),
(2, 'T1', '', 1, '5'),
(3, 'G2', '', 1, '2'),
(4, 'Vitality', '', 2, '2'),
(5, 'Misfits', 'Ceci est un test', 1, '0'),
(7, 'Kcorps', 'Ceci est un autre test', 2, '0');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `pseudo` varchar(16) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `statut_id` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `pseudo`, `email`, `password`, `statut_id`) VALUES
(2, 'Admin', 'Admin@Admin.Admin', '$2y$10$MNQdL8UPk4az.FoPEW0bXOuFBUXE8op.CE9a5dYkZaeHXcVwTlJ5u', 3),
(3, 'SaphireKill', 'SaphireKill@SaphireKill.fr', '$2y$10$OZO0GMnhvBaoAKp75IjVpuXVSTSbaK5djtcg/J3lPLoqw6NWllI8a', 1),
(4, 'RushBronze', 'RushBronze@RushBronze.fr', '$2y$10$Zgljrs/JV9z9PrZn9FJ86eug8SQY6bwNbq8Oy4xbwtmMn2bQz2ch2', 1),
(5, 'NightBurger', 'NightBurger@NightBurger.fr', '$2y$10$EORM13FRgB5BG4qFLB3u5OAHJADTLvmMYpmyy1B4ldiZkp39QX56y', 1),
(6, 'CraftSword', 'CraftSword@CraftSword.fr', '$2y$10$0UymmmFG79Od7kHGzKeeneG8qzb.RmJaWCj.OcYNi/GndJ0pR7Usm', 1),
(7, 'IronNinja', 'IronNinja@IronNinja.fr', '$2y$10$1t/i/x9CdeOSYbaaziMGPuzvtBpWI9fq439g36NgPIpc5hKYJFlfO', 1),
(8, 'WaitGame', 'WaitGame@WaitGame.fr', '$2y$10$P9jr4.AJq1LXHUK0ehnbwOgNnAYdz6NI94k9ILmKiwZSRpofIt4ne', 1),
(9, 'CrazyGt', 'CrazyGt@CrazyGt.fr', '$2y$10$ateadLFCnicNjYiwfyJTgufI1sYcjCq6aoU1CuT51d5iGnkhO4jHK', 1),
(10, 'SasukeFort', 'SasukeFort@SasukeFort.fr', '$2y$10$Vqo4awQhIowTfZiJaYJMEuoa4Mwhmm7hi/W27NM0PZbtChnO.oToC', 1),
(11, 'RikuWitcher', 'RikuWitcher@RikuWitcher.fr', '$2y$10$Q8o.04.E442Q.aVaRCx8nuWSnplJd3fJX32xAVMvTvQ1YhamrOhyK', 1),
(12, 'BadBoy', 'BadBoy@BadBoy.fr', '$2y$10$L3j54im6nU4XxnAnEAqnMO1Y4AN6/huueM5He0dt2AAWYyEAhiJEu', 1),
(13, 'Test', 'Test@Test.fr', '$2y$10$/Fywh3ZOamXeQcDoHrlQl.UmQcpwEp4aOPqYw.o889Bx5mEvUDLY.', 1),
(14, 'Faker', NULL, NULL, 2),
(15, 'Gumayusi', NULL, NULL, 2),
(16, 'Aceu', NULL, NULL, 2),
(17, 'keloqz', NULL, NULL, 2),
(18, 'Neon', NULL, NULL, 2),
(19, 'AZERTY', 'AZERT@AZERTY.FR', '$2y$10$wxAd3VgdhQXVy/gHtU7TXuBOoKera89NfR.ys8c1AoSu9rpQN/d3K', 1);

-- --------------------------------------------------------

--
-- Structure de la table `users_pro`
--

CREATE TABLE `users_pro` (
  `id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `moyenne` decimal(10,0) NOT NULL,
  `team_id` int(11) NOT NULL,
  `pseudo` varchar(32) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users_pro`
--

INSERT INTO `users_pro` (`id`, `game_id`, `users_id`, `moyenne`, `team_id`, `pseudo`, `description`) VALUES
(1, 1, 14, '4', 2, 'Faker', ''),
(2, 1, 15, '1', 2, 'Gumayusi', ''),
(3, 2, 16, '4', 4, 'Aceu', ''),
(4, 2, 17, '5', 4, 'keloqz', ''),
(6, 1, 18, '0', 5, 'Neon', 'Ceci est un test');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `commentaire_users`
--
ALTER TABLE `commentaire_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id_by` (`user_id_by`,`user_id_for`,`game_id`),
  ADD KEY `user_id_for` (`user_id_for`),
  ADD KEY `game_id` (`game_id`),
  ADD KEY `team_id_for` (`team_id_for`),
  ADD KEY `statut_id` (`statut_id`),
  ADD KEY `game_id_for` (`game_id_for`);

--
-- Index pour la table `liste_game`
--
ALTER TABLE `liste_game`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_id` (`users_id`,`commentaire_id`),
  ADD KEY `commentaire_id` (`commentaire_id`);

--
-- Index pour la table `statut`
--
ALTER TABLE `statut`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`),
  ADD KEY `game_id` (`game_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `statut_id` (`statut_id`);

--
-- Index pour la table `users_pro`
--
ALTER TABLE `users_pro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `game_id` (`game_id`,`users_id`,`team_id`),
  ADD KEY `users_id` (`users_id`),
  ADD KEY `team_id` (`team_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `commentaire_users`
--
ALTER TABLE `commentaire_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `liste_game`
--
ALTER TABLE `liste_game`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `report`
--
ALTER TABLE `report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `statut`
--
ALTER TABLE `statut`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `team`
--
ALTER TABLE `team`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `users_pro`
--
ALTER TABLE `users_pro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commentaire_users`
--
ALTER TABLE `commentaire_users`
  ADD CONSTRAINT `commentaire_users_ibfk_1` FOREIGN KEY (`user_id_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `commentaire_users_ibfk_2` FOREIGN KEY (`user_id_for`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `commentaire_users_ibfk_4` FOREIGN KEY (`game_id`) REFERENCES `liste_game` (`id`),
  ADD CONSTRAINT `commentaire_users_ibfk_5` FOREIGN KEY (`team_id_for`) REFERENCES `team` (`id`),
  ADD CONSTRAINT `commentaire_users_ibfk_6` FOREIGN KEY (`statut_id`) REFERENCES `statut` (`id`),
  ADD CONSTRAINT `commentaire_users_ibfk_7` FOREIGN KEY (`game_id_for`) REFERENCES `liste_game` (`id`);

--
-- Contraintes pour la table `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `report_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `report_ibfk_2` FOREIGN KEY (`commentaire_id`) REFERENCES `commentaire_users` (`id`);

--
-- Contraintes pour la table `team`
--
ALTER TABLE `team`
  ADD CONSTRAINT `team_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `liste_game` (`id`);

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`statut_id`) REFERENCES `statut` (`id`);

--
-- Contraintes pour la table `users_pro`
--
ALTER TABLE `users_pro`
  ADD CONSTRAINT `users_pro_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `users_pro_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `liste_game` (`id`),
  ADD CONSTRAINT `users_pro_ibfk_3` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
