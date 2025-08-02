-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 05 avr. 2022 à 11:13
-- Version du serveur : 10.4.21-MariaDB
-- Version de PHP : 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gpi`
--

-- --------------------------------------------------------

--
-- Structure de la table `approvisionnement`
--

CREATE TABLE `approvisionnement` (
  `id` int(11) NOT NULL,
  `numero_approvisionnement` int(11) NOT NULL,
  `date_approvisionnement` date NOT NULL DEFAULT current_timestamp(),
  `id_produit` int(11) NOT NULL,
  `statut` int(11) NOT NULL DEFAULT 1,
  `id_user` int(11) NOT NULL,
  `quantitee` int(11) NOT NULL,
  `facture` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `approvisionnement`
--

INSERT INTO `approvisionnement` (`id`, `numero_approvisionnement`, `date_approvisionnement`, `id_produit`, `statut`, `id_user`, `quantitee`, `facture`) VALUES
(1, 1, '2022-02-16', 2, 1, 36, 5, 0),
(2, 1, '2022-02-16', 3, 1, 36, 5, 0),
(3, 2, '2022-02-16', 5, 1, 32, 0, 0),
(4, 2, '2022-02-16', 9, 1, 32, 0, 0),
(5, 2, '2022-02-16', 10, 1, 32, 0, 0),
(6, 2, '2022-02-16', 14, 1, 32, 0, 0),
(7, 3, '2022-02-16', 4, 1, 0, 0, 0),
(8, 3, '2022-02-16', 5, 1, 0, 0, 0),
(9, 3, '2022-02-16', 9, 1, 0, 0, 0),
(10, 3, '2022-02-16', 10, 1, 0, 0, 0),
(11, 4, '2022-02-19', 30, 1, 0, 10, 0),
(12, 4, '2022-02-19', 18, 1, 0, 0, 0),
(13, 4, '2022-02-19', 17, 1, 0, 0, 0),
(14, 4, '2022-02-19', 15, 1, 0, 0, 0),
(15, 4, '2022-02-19', 9, 1, 0, 0, 0),
(16, 4, '2022-02-19', 3, 1, 0, 0, 0),
(17, 4, '2022-02-19', 10, 1, 0, 0, 0),
(18, 4, '2022-02-19', 22, 1, 0, 0, 0),
(19, 5, '2022-02-26', 3, 1, 0, 6, 0),
(20, 5, '2022-02-26', 10, 1, 0, 6, 0),
(21, 5, '2022-02-26', 14, 1, 0, 6, 0),
(22, 5, '2022-02-26', 15, 1, 0, 6, 0),
(23, 6, '2022-03-24', 4, 1, 0, 1, 0),
(24, 6, '2022-03-24', 5, 1, 0, 1, 0),
(25, 6, '2022-03-24', 9, 1, 0, 1, 0),
(26, 6, '2022-03-24', 10, 1, 0, 1, 0),
(27, 6, '2022-03-24', 14, 1, 0, 1, 0),
(28, 6, '2022-03-24', 15, 1, 0, 1, 0),
(29, 7, '2022-03-24', 14, 1, 0, 16, 0),
(30, 7, '2022-03-24', 15, 1, 0, 16, 0),
(31, 7, '2022-03-24', 16, 1, 0, 16, 0),
(32, 7, '2022-03-24', 17, 1, 0, 16, 0),
(33, 8, '2022-03-24', 4, 1, 0, 6, 305),
(34, 8, '2022-03-24', 5, 1, 0, 6, 305),
(35, 8, '2022-03-24', 9, 1, 0, 6, 305),
(36, 8, '2022-03-24', 10, 1, 0, 6, 305),
(37, 8, '2022-03-24', 14, 1, 0, 6, 305),
(38, 8, '2022-03-24', 15, 1, 0, 6, 305),
(39, 8, '2022-03-24', 16, 1, 0, 6, 305),
(40, 9, '2022-03-24', 2, 1, 0, 30, 55),
(41, 9, '2022-03-24', 3, 1, 0, 30, 55),
(42, 9, '2022-03-24', 4, 1, 0, 30, 55),
(43, 9, '2022-03-24', 5, 1, 0, 30, 55),
(44, 9, '2022-03-24', 9, 1, 0, 30, 55),
(45, 10, '2022-03-24', 15, 1, 0, 10, 455),
(46, 10, '2022-03-24', 16, 1, 0, 10, 455),
(47, 10, '2022-03-24', 17, 1, 0, 10, 455),
(48, 10, '2022-03-24', 18, 1, 0, 10, 455),
(49, 10, '2022-03-24', 21, 1, 0, 10, 455),
(50, 10, '2022-03-24', 22, 1, 0, 10, 455),
(51, 11, '2022-03-24', 25, 1, 0, 10, 7654),
(52, 11, '2022-03-24', 26, 1, 0, 10, 7654),
(53, 11, '2022-03-24', 28, 1, 0, 10, 7654),
(54, 11, '2022-03-24', 27, 1, 0, 10, 7654),
(55, 12, '2022-03-24', 3, 1, 0, 1, 55),
(56, 12, '2022-03-24', 4, 1, 0, 1, 55),
(57, 13, '2022-03-24', 3, 1, 0, 1, 45),
(58, 13, '2022-03-24', 4, 1, 0, 1, 45),
(59, 13, '2022-03-24', 5, 1, 0, 1, 45),
(60, 13, '2022-03-24', 9, 1, 0, 1, 45),
(61, 13, '2022-03-24', 10, 1, 0, 1, 45),
(62, 13, '2022-03-24', 14, 1, 0, 1, 45),
(63, 14, '2022-03-24', 3, 1, 0, 1, 45),
(64, 14, '2022-03-24', 4, 1, 0, 1, 45),
(65, 14, '2022-03-24', 5, 1, 0, 1, 45),
(66, 14, '2022-03-24', 9, 1, 0, 1, 45),
(67, 14, '2022-03-24', 10, 1, 0, 1, 45),
(68, 14, '2022-03-24', 14, 1, 0, 1, 45),
(69, 15, '2022-03-24', 3, 1, 0, 1, 45),
(70, 15, '2022-03-24', 4, 1, 0, 1, 45),
(71, 15, '2022-03-24', 5, 1, 0, 1, 45),
(72, 15, '2022-03-24', 9, 1, 0, 1, 45),
(73, 15, '2022-03-24', 10, 1, 0, 1, 45),
(74, 15, '2022-03-24', 14, 1, 0, 1, 45),
(75, 16, '2022-03-24', 3, 1, 0, 1, 45),
(76, 16, '2022-03-24', 4, 1, 0, 1, 45),
(77, 16, '2022-03-24', 5, 1, 0, 1, 45),
(78, 16, '2022-03-24', 9, 1, 0, 1, 45),
(79, 16, '2022-03-24', 10, 1, 0, 1, 45),
(80, 16, '2022-03-24', 14, 1, 0, 1, 45);

-- --------------------------------------------------------

--
-- Structure de la table `bons`
--

CREATE TABLE `bons` (
  `id` int(11) NOT NULL,
  `serie` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `quantite_articles` int(11) NOT NULL,
  `date_creation` date NOT NULL DEFAULT current_timestamp(),
  `statut` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `bons`
--

INSERT INTO `bons` (`id`, `serie`, `quantite_articles`, `date_creation`, `statut`) VALUES
(1, 'BE001', 10, '2022-02-14', 1),
(2, 'BE002', 20, '2022-02-16', 1),
(3, 'BE001', 10, '2022-02-14', 1),
(4, 'BE002', 20, '2022-02-16', 1),
(5, 'BC_6', 27, '0000-00-00', 1),
(6, 'BC_7', 27, '2022-02-14', 0),
(7, 'BC_8', 93, '2022-02-14', 0),
(8, 'BC_9', 93, '2022-02-14', 1),
(9, 'BC_10', 93, '2022-02-14', 1),
(10, 'BC_11', 93, '2022-02-14', 1),
(11, 'BC_12', 93, '2022-02-14', 1),
(12, 'BC_13', 93, '2022-02-14', 1),
(13, 'BC_14', 93, '2022-02-14', 1),
(14, 'BC_15', 93, '2022-02-15', 0),
(15, 'BC_16', 67, '2022-02-15', 0),
(16, 'BC_17', 14, '2022-02-15', 0),
(17, 'BC_18', 17, '2022-02-15', 0),
(18, 'BC_19', 210, '2022-02-15', 0),
(19, 'BC_20', 50, '2022-02-15', 0),
(20, 'BC_21', 24, '2022-02-15', 0),
(21, 'BC_22', 10, '2022-02-15', 1),
(22, 'BC_23', 12, '2022-02-15', 0),
(23, 'BC_24', 60, '2022-02-15', 1),
(24, 'BC_25', 27, '2022-02-15', 0),
(25, 'BC_26', 31, '2022-02-15', 0),
(26, 'BC_27', 24, '2022-02-15', 1),
(27, 'BC_28', 56, '2022-02-15', 1),
(28, 'BC_29', 12, '2022-02-15', 1),
(29, 'BC_30', 50, '2022-02-16', 0),
(30, 'BC_31', 47, '2022-02-16', 1),
(31, 'BC_32', 24, '2022-02-16', 1),
(32, 'BC_33', 115, '2022-02-19', 0),
(33, 'BC_34', 96, '2022-02-22', 1),
(34, 'BC_35', 60, '2022-03-24', 0);

-- --------------------------------------------------------

--
-- Structure de la table `bons_element`
--

CREATE TABLE `bons_element` (
  `id` int(11) NOT NULL,
  `id_produit` int(11) NOT NULL,
  `id_bons` int(11) NOT NULL,
  `qtt` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `bons_element`
--

INSERT INTO `bons_element` (`id`, `id_produit`, `id_bons`, `qtt`) VALUES
(1, 2, 1, 6),
(2, 3, 2, 15),
(3, 2, 1, 6),
(4, 3, 2, 15),
(5, 25, 10, 5),
(6, 26, 10, 7),
(7, 27, 10, 5),
(8, 28, 10, 4),
(9, 29, 10, 4),
(10, 30, 10, 2),
(11, 25, 5, 5),
(12, 26, 5, 7),
(13, 27, 5, 5),
(14, 28, 5, 4),
(15, 29, 5, 4),
(16, 30, 5, 2),
(17, 25, 5, 5),
(18, 26, 5, 7),
(19, 27, 5, 5),
(20, 28, 5, 4),
(21, 29, 5, 4),
(22, 30, 5, 2),
(23, 25, 5, 5),
(24, 26, 5, 7),
(25, 27, 5, 5),
(26, 28, 5, 4),
(27, 29, 5, 4),
(28, 30, 5, 2),
(29, 25, 5, 5),
(30, 26, 5, 7),
(31, 27, 5, 5),
(32, 28, 5, 4),
(33, 29, 5, 4),
(34, 30, 5, 2),
(35, 25, 5, 5),
(36, 26, 5, 7),
(37, 27, 5, 5),
(38, 28, 5, 4),
(39, 29, 5, 4),
(40, 30, 5, 2),
(41, 25, 5, 5),
(42, 26, 5, 7),
(43, 27, 5, 5),
(44, 28, 5, 4),
(45, 29, 5, 4),
(46, 30, 5, 2),
(47, 25, 5, 5),
(48, 26, 5, 7),
(49, 27, 5, 5),
(50, 28, 5, 4),
(51, 29, 5, 4),
(52, 30, 5, 2),
(53, 25, 6, 5),
(54, 26, 6, 7),
(55, 27, 6, 5),
(56, 28, 6, 4),
(57, 29, 6, 4),
(58, 30, 6, 2),
(59, 2, 7, 4),
(60, 3, 7, 6),
(61, 4, 7, 6),
(62, 5, 7, 5),
(63, 9, 7, 0),
(64, 10, 7, 7),
(65, 14, 7, 3),
(66, 15, 7, 5),
(67, 16, 7, 5),
(68, 17, 7, 5),
(69, 18, 7, 4),
(70, 21, 7, 5),
(71, 22, 7, 3),
(72, 23, 7, 6),
(73, 24, 7, 2),
(74, 25, 7, 5),
(75, 26, 7, 7),
(76, 27, 7, 5),
(77, 28, 7, 4),
(78, 29, 7, 4),
(79, 30, 7, 2),
(80, 2, 8, 4),
(81, 3, 8, 6),
(82, 4, 8, 6),
(83, 5, 8, 5),
(84, 9, 8, 0),
(85, 10, 8, 7),
(86, 14, 8, 3),
(87, 15, 8, 5),
(88, 16, 8, 5),
(89, 17, 8, 5),
(90, 18, 8, 4),
(91, 21, 8, 5),
(92, 22, 8, 3),
(93, 23, 8, 6),
(94, 24, 8, 2),
(95, 25, 8, 5),
(96, 26, 8, 7),
(97, 27, 8, 5),
(98, 28, 8, 4),
(99, 29, 8, 4),
(100, 30, 8, 2),
(101, 2, 9, 4),
(102, 3, 9, 6),
(103, 4, 9, 6),
(104, 5, 9, 5),
(105, 9, 9, 0),
(106, 10, 9, 7),
(107, 14, 9, 3),
(108, 15, 9, 5),
(109, 16, 9, 5),
(110, 17, 9, 5),
(111, 18, 9, 4),
(112, 21, 9, 5),
(113, 22, 9, 3),
(114, 23, 9, 6),
(115, 24, 9, 2),
(116, 25, 9, 5),
(117, 26, 9, 7),
(118, 27, 9, 5),
(119, 28, 9, 4),
(120, 29, 9, 4),
(121, 30, 9, 2),
(122, 2, 10, 4),
(123, 3, 10, 6),
(124, 4, 10, 6),
(125, 5, 10, 5),
(126, 9, 10, 0),
(127, 10, 10, 7),
(128, 14, 10, 3),
(129, 15, 10, 5),
(130, 16, 10, 5),
(131, 17, 10, 5),
(132, 18, 10, 4),
(133, 21, 10, 5),
(134, 22, 10, 3),
(135, 23, 10, 6),
(136, 24, 10, 2),
(137, 25, 10, 5),
(138, 26, 10, 7),
(139, 27, 10, 5),
(140, 28, 10, 4),
(141, 29, 10, 4),
(142, 30, 10, 2),
(143, 2, 11, 4),
(144, 3, 11, 6),
(145, 4, 11, 6),
(146, 5, 11, 5),
(147, 9, 11, 0),
(148, 10, 11, 7),
(149, 14, 11, 3),
(150, 15, 11, 5),
(151, 16, 11, 5),
(152, 17, 11, 5),
(153, 18, 11, 4),
(154, 21, 11, 5),
(155, 22, 11, 3),
(156, 23, 11, 6),
(157, 24, 11, 2),
(158, 25, 11, 5),
(159, 26, 11, 7),
(160, 27, 11, 5),
(161, 28, 11, 4),
(162, 29, 11, 4),
(163, 30, 11, 2),
(164, 2, 12, 4),
(165, 3, 12, 6),
(166, 4, 12, 6),
(167, 5, 12, 5),
(168, 9, 12, 0),
(169, 10, 12, 7),
(170, 14, 12, 3),
(171, 15, 12, 5),
(172, 16, 12, 5),
(173, 17, 12, 5),
(174, 18, 12, 4),
(175, 21, 12, 5),
(176, 22, 12, 3),
(177, 23, 12, 6),
(178, 24, 12, 2),
(179, 25, 12, 5),
(180, 26, 12, 7),
(181, 27, 12, 5),
(182, 28, 12, 4),
(183, 29, 12, 4),
(184, 30, 12, 2),
(185, 2, 13, 4),
(186, 3, 13, 6),
(187, 4, 13, 6),
(188, 5, 13, 5),
(189, 9, 13, 0),
(190, 10, 13, 7),
(191, 14, 13, 3),
(192, 15, 13, 5),
(193, 16, 13, 5),
(194, 17, 13, 5),
(195, 18, 13, 4),
(196, 21, 13, 5),
(197, 22, 13, 3),
(198, 23, 13, 6),
(199, 24, 13, 2),
(200, 25, 13, 5),
(201, 26, 13, 7),
(202, 27, 13, 5),
(203, 28, 13, 4),
(204, 29, 13, 4),
(205, 30, 13, 2),
(206, 2, 14, 4),
(207, 3, 14, 6),
(208, 4, 14, 6),
(209, 5, 14, 5),
(210, 9, 14, 0),
(211, 10, 14, 7),
(212, 14, 14, 3),
(213, 15, 14, 5),
(214, 16, 14, 5),
(215, 17, 14, 5),
(216, 18, 14, 4),
(217, 21, 14, 5),
(218, 22, 14, 3),
(219, 23, 14, 6),
(220, 24, 14, 2),
(221, 25, 14, 5),
(222, 26, 14, 7),
(223, 27, 14, 5),
(224, 28, 14, 4),
(225, 29, 14, 4),
(226, 30, 14, 2),
(227, 3, 15, 6),
(228, 4, 15, 6),
(229, 5, 15, 5),
(230, 10, 15, 7),
(231, 15, 15, 5),
(232, 16, 15, 5),
(233, 17, 15, 5),
(234, 21, 15, 5),
(235, 23, 15, 6),
(236, 25, 15, 5),
(237, 26, 15, 7),
(238, 27, 15, 5),
(239, 2, 16, 20),
(240, 3, 16, 20),
(241, 29, 16, 20),
(242, 30, 16, 15),
(243, 10, 16, 7),
(244, 26, 16, 7),
(245, 3, 17, 6),
(246, 4, 17, 6),
(247, 5, 17, 5),
(248, 2, 18, 10),
(249, 3, 18, 10),
(250, 4, 18, 10),
(251, 5, 18, 10),
(252, 9, 18, 10),
(253, 10, 18, 10),
(254, 14, 18, 10),
(255, 15, 18, 10),
(256, 16, 18, 10),
(257, 17, 18, 10),
(258, 18, 18, 10),
(259, 21, 18, 10),
(260, 22, 18, 10),
(261, 23, 18, 10),
(262, 24, 18, 10),
(263, 25, 18, 10),
(264, 26, 18, 10),
(265, 27, 18, 10),
(266, 28, 18, 10),
(267, 29, 18, 10),
(268, 30, 18, 10),
(269, 2, 19, 10),
(270, 3, 19, 10),
(271, 4, 19, 10),
(272, 5, 19, 10),
(273, 9, 19, 10),
(274, 2, 20, 12),
(275, 3, 20, 12),
(276, 3, 21, 55),
(277, 4, 21, 3),
(278, 5, 21, 3),
(279, 27, 21, 3),
(280, 3, 21, 0),
(281, 4, 21, 10),
(282, 10, 21, 0),
(283, 23, 21, 0),
(284, 26, 21, 0),
(285, 3, 22, 12),
(286, 4, 22, 0),
(287, 5, 22, 0),
(288, 10, 22, 0),
(289, 15, 22, 0),
(290, 16, 22, 0),
(291, 3, 23, 12),
(292, 4, 23, 12),
(293, 5, 23, 12),
(294, 10, 23, 12),
(295, 15, 23, 12),
(296, 10, 24, 15),
(297, 26, 24, 12),
(298, 3, 25, 3),
(299, 26, 25, 12),
(300, 27, 25, 12),
(301, 3, 25, 7),
(302, 25, 25, 12),
(303, 26, 25, 12),
(304, 3, 26, 12),
(305, 4, 26, 12),
(306, 3, 27, 8),
(307, 4, 27, 12),
(308, 10, 27, 12),
(309, 23, 27, 12),
(310, 26, 27, 12),
(311, 10, 28, 0),
(312, 26, 28, 12),
(313, 2, 29, 14),
(314, 3, 29, 12),
(315, 28, 29, 0),
(316, 29, 29, 12),
(317, 30, 29, 12),
(318, 21, 30, 10),
(319, 23, 30, 5),
(320, 25, 30, 10),
(321, 26, 30, 10),
(322, 27, 30, 12),
(323, 3, 31, 2),
(324, 4, 31, 2),
(325, 5, 31, 2),
(326, 10, 31, 2),
(327, 15, 31, 2),
(328, 16, 31, 2),
(329, 17, 31, 2),
(330, 21, 31, 2),
(331, 23, 31, 2),
(332, 25, 31, 2),
(333, 26, 31, 2),
(334, 27, 31, 2),
(335, 2, 32, 10),
(336, 21, 32, 10),
(337, 22, 32, 15),
(338, 23, 32, 10),
(339, 24, 32, 10),
(340, 25, 32, 10),
(341, 26, 32, 10),
(342, 27, 32, 10),
(343, 28, 32, 10),
(344, 29, 32, 10),
(345, 30, 32, 10),
(346, 3, 33, 12),
(347, 5, 33, 12),
(348, 10, 33, 12),
(349, 14, 33, 12),
(350, 16, 33, 12),
(351, 36, 33, 12),
(352, 37, 33, 12),
(353, 38, 33, 12),
(354, 2, 34, 10),
(355, 10, 34, 10),
(356, 25, 34, 10),
(357, 26, 34, 10),
(358, 27, 34, 10),
(359, 28, 34, 10);

-- --------------------------------------------------------

--
-- Structure de la table `cartouche`
--

CREATE TABLE `cartouche` (
  `id` int(11) NOT NULL,
  `ref1` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `ref2` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `img` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `marque` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `type_cartouche` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `couleur` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `stock` int(11) NOT NULL,
  `statut` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `cartouche`
--

INSERT INTO `cartouche` (`id`, `ref1`, `ref2`, `img`, `marque`, `type_cartouche`, `couleur`, `stock`, `statut`) VALUES
(2, '410A', 'CF413A', '410A_rouge.jpg', 'HP', '1', 'Rouge', 31, 1),
(3, '410A', 'CF412A', '410A_jaune.jpg', 'HP', '1', 'Jaune', 2, 1),
(4, '410A', 'CF411A', '410A_bleu.jpg', 'HP', '1', 'Bleu', 39, 1),
(5, '410A', 'CF410A', '410A_noir.jpg', 'HP', '1', 'Jaune', 39, 1),
(9, '304A', 'CC531A', '304A_bleu.jpg', 'HP', '1', 'Bleu', 1, 1),
(10, '304A', 'CC532A', '304A_jaune.jpg', 'HP', '1', 'Jaune', 5, 1),
(14, '304A', 'CC530A', '304A_noir.jpg', 'HP', '1', 'Noir', 13, 1),
(15, '304A', 'CC533A', '304A_rouge.jpg', 'HP', '1', 'Rouge', 15, 1),
(16, '207A', 'W2211A', '207A_bleu.jpg', 'HP', '1', 'Bleu', 15, 1),
(17, '207A', 'W2213A', '207A_rouge.jpg', 'HP', '1', 'Rouge', 15, 1),
(18, '207A', 'W2212', '207A_jaune.jpg', 'HP', '1', 'Jaune', 16, 1),
(21, '207A', 'W2210', '305A_bleu.jpg', 'HP', '1', 'Noir', 15, 1),
(22, '85A', 'CE285A', '85A.jpg', 'HP', '2', 'Noir', 16, 1),
(23, '78A', 'CE278A', '78A.jpg', 'HP', '2', 'Noir', 4, 1),
(24, '80A', 'CF280A', '80A.jpg', 'HP', '2', 'Noir', 8, 1),
(25, '305A', 'CE410A', '305A_noir.jpg', 'HP', '1', 'Noir', 1, 1),
(26, '305A', 'CE412A', '305A_jaune.jpg', 'HP', '1', 'Jaune', 7, 1),
(27, '305A', 'CE413A', '305A_rouge.jpg', 'HP', '1', 'Rouge', 6, 1),
(28, '305A', 'CE411A', '305A_bleu.jpg', 'HP', '1', 'Bleu', 6, 1),
(29, '59A', 'CF259A', '59A.jpg', 'HP', '2', 'Noir', 6, 1),
(30, '26A', 'CF226A', '26A.jpg', 'HP', '2', 'Noir', 4, 1),
(33, '55B', 'CE55B', 'delivery-box.png', 'DELL', '1', 'Noir', 10, 1),
(34, '58B', 'CE58Baaaaa', 'exit.png', 'DELLe', '1', 'Noir', 3, 2),
(35, 'ad55545', 'gfcgfdcf', 'delivery-box.png', 'azd', '2', 'Bleu', 25, 2),
(36, '305A', 'gfcgfdcf', 'user (1).png', 'azdsssssssssssssssssssssssssssssssssssssssssssss', '2', 'Jaune', 2, 2),
(37, 'juhj', 'ggngn', 'user (2).png', 'HP', '2', 'Jaune', 0, 1),
(38, 'ad', 'gfcgfdcf', 'user (1).png', 'azd', '2', 'Jaune', 0, 1),
(39, '8769876876', 'ggngn', 'Capture.PNG', 'sdgtedgetgetgze', '2', 'Jaune', 27, 2),
(67, 'therh', 'regr', 'Capture.PNG', 'yhjryjnrh', '2', 'Jaune', 55, 1);

-- --------------------------------------------------------

--
-- Structure de la table `demande`
--

CREATE TABLE `demande` (
  `id` int(11) NOT NULL,
  `id_compte` int(11) NOT NULL,
  `nom` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `id_imprimante` int(11) NOT NULL,
  `id_car1` int(11) NOT NULL,
  `qt_car1` int(11) NOT NULL,
  `id_car2` int(11) NOT NULL,
  `qt_car2` int(11) NOT NULL,
  `id_car3` int(11) NOT NULL,
  `qt_car3` int(11) NOT NULL,
  `id_car4` int(11) NOT NULL,
  `qt_car4` int(11) NOT NULL,
  `date_demande` date NOT NULL DEFAULT current_timestamp(),
  `statut` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `demande`
--

INSERT INTO `demande` (`id`, `id_compte`, `nom`, `id_imprimante`, `id_car1`, `qt_car1`, `id_car2`, `qt_car2`, `id_car3`, `qt_car3`, `id_car4`, `qt_car4`, `date_demande`, `statut`) VALUES
(1, 38, 'TCHAMDJA', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(2, 41, 'olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(3, 41, ' olivier afoutou', 52, 305, 1, 305, 1, 305, 1, 305, 1, '2022-03-14', 3),
(4, 41, ' olivier afoutou', 52, 305, 1, 305, 1, 305, 1, 305, 1, '2022-03-14', 3),
(5, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(6, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(7, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(8, 41, ' olivier afoutou', 53, 30, 1, 0, 0, 0, 0, 0, 0, '2022-03-14', 3),
(9, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(10, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 2),
(11, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-14', 3),
(12, 45, 'Olivier TOGBE', 53, 30, 1, 0, 0, 0, 0, 0, 0, '2022-03-16', 3),
(13, 45, 'Olivier TOGBE', 53, 30, 1, 0, 0, 0, 0, 0, 0, '2022-03-16', 3),
(14, 45, 'Olivier TOGBE', 53, 30, 1, 0, 0, 0, 0, 0, 0, '2022-03-16', 3),
(15, 45, 'Olivier TOGBE', 53, 30, 1, 0, 0, 0, 0, 0, 0, '2022-03-16', 3),
(16, 45, 'Olivier TOGBE', 53, 30, 1, 0, 0, 0, 0, 0, 0, '2022-03-16', 3),
(17, 45, 'Olivier TOGBE', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-16', 2),
(18, 45, 'Olivier TOGBE', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-16', 2),
(19, 45, 'Olivier TOGBE', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-16', 3),
(20, 45, 'Olivier TOGBE', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-03-16', 3),
(21, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-04-02', 3),
(22, 47, 'test2', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-04-04', 3),
(23, 47, 'test2', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-04-04', 1),
(24, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-04-05', 1),
(25, 41, ' olivier afoutou', 52, 25, 1, 26, 1, 27, 1, 28, 1, '2022-04-05', 1),
(26, 41, ' olivier afoutou', 52, 25, 0, 26, 1, 27, 1, 28, 1, '2022-04-05', 1);

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

CREATE TABLE `demandes` (
  `id` int(11) NOT NULL,
  `id_compte` int(11) NOT NULL,
  `ref` int(11) NOT NULL,
  `car1` int(11) NOT NULL,
  `car2` int(11) NOT NULL,
  `car3` int(11) NOT NULL,
  `car4` int(11) NOT NULL,
  `qtt1` int(11) NOT NULL,
  `qtt2` int(11) NOT NULL,
  `qtt3` int(11) NOT NULL,
  `qtt4` int(11) NOT NULL,
  `statut` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `imprimante`
--

CREATE TABLE `imprimante` (
  `id` int(11) NOT NULL,
  `ref` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `type_imprimante` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `nature` int(11) NOT NULL,
  `img` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `car1` int(11) NOT NULL,
  `car2` int(11) NOT NULL,
  `car3` int(11) NOT NULL,
  `car4` int(11) NOT NULL,
  `statut` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `imprimante`
--

INSERT INTO `imprimante` (`id`, `ref`, `type_imprimante`, `quantite`, `nature`, `img`, `car1`, `car2`, `car3`, `car4`, `statut`) VALUES
(2, 'multifonction couleur HP LaserJet Enterprise CM4540', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(3, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(4, 'multifonction HP LaserJet Pro 400 M425', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(5, ' HP LaserJet Pro 400 M451', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(6, 'HP LaserJet Pro CM1415', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(7, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(8, 'HP LaserJet Enterprise flow M525c', 1, 2, 2, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(9, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(10, 'multifonction HP LaserJet Pro 400 M425', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(11, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(12, 'multifonction HP LaserJet Pro 400 M425', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(13, ' HP LaserJet Pro 400 M451', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(14, 'HP LaserJet Pro CM1415', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(15, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(16, 'HP LaserJet Enterprise flow M525c', 1, 2, 2, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(17, 'eryery', 1, 2, 2, 'dggg', 0, 0, 0, 0, 0),
(18, 'dsgdsgd', 1, 2, 2, '2022_01_18-13_48_45.pdf', 0, 0, 0, 0, 0),
(19, 'fgj', 1, 2, 1, '2022_01_18-13_48_45 (1).pdf', 0, 0, 0, 0, 0),
(20, 'multifonction couleur HP LaserJet Enterprise CM4540', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(21, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(22, 'multifonction HP LaserJet Pro 400 M425', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(23, ' HP LaserJet Pro 400 M451', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(24, 'HP LaserJet Pro CM1415', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(25, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(26, 'HP LaserJet Enterprise flow M525c', 1, 2, 2, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(27, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(28, 'multifonction HP LaserJet Pro 400 M425', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(29, 'HP LaserJet Pro 400 M401', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(30, 'multifonction HP LaserJet Pro 400 M425', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(31, ' HP LaserJet Pro 400 M451', 1, 2, 1, 'bfzflyfvbzfzfd', 0, 0, 0, 0, 0),
(32, 'serge', 0, 2, 1, '1.PNG', 0, 0, 0, 0, 0),
(33, 'serge2', 0, 5, 2, '3.PNG', 0, 0, 0, 0, 0),
(34, 'serge2', 0, 5, 2, '3.PNG', 0, 0, 0, 0, 0),
(35, 'serge2', 0, 5, 2, '3.PNG', 0, 0, 0, 0, 0),
(36, 'multifoncti', 0, 5, 1, 'user (2).png', 0, 0, 0, 0, 0),
(37, 'HP Color LaserJet Pro M252.', 0, 3, 1, 'hptest.jpg', 0, 0, 0, 0, 1),
(38, 'HP LaserJet Pro 300 color M351.', 0, 2, 1, 'téléchargement (1).jpg', 0, 0, 0, 0, 0),
(39, 'lgf', 0, 5, 1, 'Capture.PNG', 0, 0, 0, 0, 0),
(40, 'multifoncti', 0, 35, 2, 'Capture.PNG', 0, 0, 0, 0, 0),
(41, 'multifoncti', 0, 35, 2, 'Capture.PNG', 0, 0, 0, 0, 0),
(42, 'multifoncti', 0, 35, 2, 'Capture.PNG', 0, 0, 0, 0, 0),
(43, 'multifoncti', 0, 35, 2, 'Capture.PNG', 9, 10, 14, 15, 0),
(44, 'multifoncti', 0, 35, 2, 'Capture.PNG', 30, 0, 0, 0, 0),
(45, 'multifoncti', 0, 35, 2, 'Capture.PNG', 0, 0, 0, 0, 0),
(46, 'multifoncti', 0, 35, 1, 'Capture.PNG', 9, 10, 14, 15, 0),
(47, 'serge', 0, 35, 2, 'Capture.PNG', 33, 0, 0, 0, 0),
(48, 'serge', 0, 35, 1, 'Capture.PNG', 0, 0, 0, 0, 0),
(49, 'nouveau', 0, 3, 2, 'images (1).jpg', 2, 3, 4, 5, 1),
(50, 'second', 0, 9, 2, 'mysql-logo-2.png', 2, 3, 4, 5, 1),
(51, 'azdazdaz', 0, 2, 2, 'user (3).png', 9, 10, 14, 15, 0),
(52, 'HP LaserJet Pro 400 M451dn Color Laser Printer CE957A', 0, 3, 2, 'pro400.jpeg', 25, 26, 27, 28, 1),
(53, 'HP LaserJet Pro M402dn', 0, 2, 1, 'hp-laserjet-pro-m402dn-pic-1-full.jpg', 30, 0, 0, 0, 1);

-- --------------------------------------------------------

--
-- Structure de la table `journal`
--

CREATE TABLE `journal` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `détail` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `compte` int(11) NOT NULL,
  `date_action` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `journal`
--

INSERT INTO `journal` (`id`, `titre`, `détail`, `compte`, `date_action`) VALUES
(9, 'sortie', 'fourniture de 1 cartouche(s) 410A CF413A à Martin Agla', 1, '2022-02-01 09:34:57'),
(10, 'sortie', 'fourniture de 1 cartouche(s) 410A CF412A à Martin Agla', 1, '2022-02-01 09:36:11'),
(11, 'sortie', 'fourniture de 1 cartouche(s) 410A CF411A à Martin Agla', 1, '2022-02-01 09:36:24'),
(12, 'sortie', 'fourniture de 1 cartouche(s) 410A CF410A à Martin Agla', 1, '2022-02-01 09:36:38'),
(13, 'sortie', 'fourniture de 1 cartouche(s) 410A CF413A à Martin Agla', 1, '2022-02-01 09:48:23'),
(14, 'sortie', 'fourniture de 3 cartouche(s) 85A CE285A à alone desmond', 1, '2022-02-01 15:25:39'),
(15, 'sortie', 'fourniture de 2 cartouche(s) 78A CE278A à glokpo ahmed', 1, '2022-02-01 15:26:21'),
(16, 'sortie', 'fourniture de 1 cartouche(s) 59A CF259A à glokpo ahmed', 1, '2022-02-01 15:26:37'),
(17, 'sortie', 'fourniture de 1 cartouche(s) 78A CE278A à amos', 1, '2022-02-02 12:53:12'),
(18, 'sortie', 'fourniture de 1 cartouche(s) 410A CF413A à Martin Agla', 1, '2022-02-01 09:34:57'),
(19, 'sortie', 'fourniture de 1 cartouche(s) 410A CF412A à Martin Agla', 1, '2022-02-01 09:36:11'),
(20, 'sortie', 'fourniture de 1 cartouche(s) 410A CF411A à Martin Agla', 1, '2022-02-01 09:36:24'),
(21, 'sortie', 'fourniture de 1 cartouche(s) 410A CF410A à Martin Agla', 1, '2022-02-01 09:36:38'),
(22, 'sortie', 'fourniture de 1 cartouche(s) 410A CF413A à Martin Agla', 1, '2022-02-01 09:48:23'),
(23, 'sortie', 'fourniture de 3 cartouche(s) 85A CE285A à alone desmond', 1, '2022-02-01 15:25:39'),
(24, 'sortie', 'fourniture de 2 cartouche(s) 78A CE278A à glokpo ahmed', 1, '2022-02-01 15:26:21'),
(25, 'sortie', 'fourniture de 1 cartouche(s) 59A CF259A à glokpo ahmed', 1, '2022-02-01 15:26:37'),
(26, 'sortie', 'fourniture de 1 cartouche(s) 78A CE278A à amos', 1, '2022-02-02 12:53:12'),
(27, 'sortie', 'fourniture de 1 cartouche(s) 26A CF226A à dcded', 1, '2022-02-12 13:54:16'),
(28, 'sortie', 'fourniture de 1 cartouche(s) 78A CE278A à eetfgtfg', 1, '2022-02-13 11:21:45'),
(29, 'sortie', 'fourniture de 7 cartouche(s) 304A CC530A à ahmed glokpo', 1, '2022-02-19 12:11:49'),
(30, 'sortie', 'fourniture de 50 cartouche(s) 8769876876 ggngn à gjgfj', 1, '2022-02-26 14:13:07'),
(31, 'sortie', 'fourniture de 1 cartouche(s) 85A CE285A à défectueux ', 1, '2022-02-26 23:31:57'),
(32, 'sortie', 'fourniture de 1 cartouche(s) 305A CE412A à ghrthr', 1, '2022-02-26 23:50:18'),
(33, 'sortie', 'fourniture de 1 cartouche(s) 304A CC532A à klilih', 1, '2022-02-26 23:50:31'),
(34, 'sortie', 'fourniture de 1 cartouche(s) 304A CC532A à kykyk', 1, '2022-02-26 23:50:41'),
(35, 'sortie', 'fourniture de  cartouche(s) 410A CF413A à fgtjtgjh', 1, '2022-02-27 00:22:48'),
(36, 'sortie', 'fourniture de  cartouche(s) 410A CF413A à ', 1, '2022-02-27 00:24:24'),
(37, 'sortie', 'fourniture de 5 cartouche(s) 410A CF413A à sgdg', 1, '2022-02-27 00:25:35'),
(38, 'sortie', 'fourniture de 1 cartouche(s) 26A CF226A à hgkuygty', 1, '2022-03-15 11:14:34'),
(39, 'sortie', 'fourniture de 1 cartouche(s) 304A CC530A à trj(trec e(tre (te(', 1, '2022-03-24 12:05:39');

-- --------------------------------------------------------

--
-- Structure de la table `sortie`
--

CREATE TABLE `sortie` (
  `id` int(11) NOT NULL,
  `direction` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `id_produit` int(11) NOT NULL,
  `receveur` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `date_sortie` date NOT NULL DEFAULT current_timestamp(),
  `statut` int(11) NOT NULL,
  `nombre` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `sortie`
--

INSERT INTO `sortie` (`id`, `direction`, `id_produit`, `receveur`, `date_sortie`, `statut`, `nombre`) VALUES
(22, 'DCGIS', 2, 'Martin Agla', '2022-02-01', 1, 1),
(23, 'DCGIS', 3, 'Martin Agla', '2022-02-01', 1, 1),
(24, 'DCGIS', 4, 'Martin Agla', '2022-02-01', 1, 1),
(25, 'DCGIS', 5, 'Martin Agla', '2022-02-01', 1, 1),
(26, 'DCGIS', 2, 'Martin Agla', '2022-02-01', 1, 1),
(27, 'DCGIS', 22, 'alone desmond', '2022-02-01', 1, 3),
(28, 'DCGIS', 23, 'glokpo ahmed', '2022-02-01', 1, 2),
(29, 'DCGIS', 29, 'glokpo ahmed', '2022-02-01', 1, 1),
(30, 'DCGIS', 23, 'amos', '2022-02-02', 1, 1),
(31, 'DCGIS', 30, 'dcded', '2022-02-12', 1, 1),
(32, 'DCGIS', 23, 'eetfgtfg', '2022-02-13', 1, 1),
(33, 'DCGIS', 14, 'ahmed glokpo', '2022-02-19', 1, 7),
(34, 'DCGIS', 0, 'gjgfj', '2022-02-26', 1, 50),
(35, 'DCGIS', 22, 'défectueux ', '2022-02-26', 1, 1),
(36, 'DCGIS', 26, 'ghrthr', '2022-02-26', 1, 1),
(37, 'DCGIS', 10, 'klilih', '2022-02-26', 1, 1),
(38, 'DCGIS', 10, 'kykyk', '2022-02-26', 1, 1),
(39, 'DCGIS', 2, 'fgtjtgjh', '2022-02-27', 1, 0),
(40, 'DCGIS', 2, '', '2022-02-27', 1, 0),
(41, 'DCGIS', 2, 'sgdg', '2022-02-27', 1, 5),
(42, 'j;gh', 30, 'hgkuygty', '2022-03-15', 1, 1),
(47, 'DCGIS', 25, 'Olivier TOGBE', '2022-03-24', 0, 1),
(48, 'DCGIS', 26, 'Olivier TOGBE', '2022-03-24', 0, 1),
(49, 'DCGIS', 27, 'Olivier TOGBE', '2022-03-24', 0, 1),
(50, 'DCGIS', 28, 'Olivier TOGBE', '2022-03-24', 0, 1),
(51, 'direction', 14, 'trj(trec e(tre (te(', '2022-03-24', 1, 1),
(52, 'DCGIS', 25, 'Olivier TOGBE', '2022-03-24', 0, 1),
(53, 'DCGIS', 26, 'Olivier TOGBE', '2022-03-24', 0, 1),
(54, 'DCGIS', 27, 'Olivier TOGBE', '2022-03-24', 0, 1),
(55, 'DCGIS', 28, 'Olivier TOGBE', '2022-03-24', 0, 1),
(56, 'DCGIS', 25, 'Olivier TOGBE', '2022-03-24', 0, 1),
(57, 'DCGIS', 26, 'Olivier TOGBE', '2022-03-24', 0, 1),
(58, 'DCGIS', 27, 'Olivier TOGBE', '2022-03-24', 0, 1),
(59, 'DCGIS', 28, 'Olivier TOGBE', '2022-03-24', 0, 1),
(60, 'DT', 25, ' olivier afoutou', '2022-04-02', 0, 1),
(61, 'DT', 26, ' olivier afoutou', '2022-04-02', 0, 1),
(62, 'DT', 27, ' olivier afoutou', '2022-04-02', 0, 1),
(63, 'DT', 28, ' olivier afoutou', '2022-04-02', 0, 1),
(64, 'DCGIS', 25, 'Olivier TOGBE', '2022-04-04', 0, 1),
(65, 'DCGIS', 26, 'Olivier TOGBE', '2022-04-04', 0, 1),
(66, 'DCGIS', 27, 'Olivier TOGBE', '2022-04-04', 0, 1),
(67, 'DCGIS', 28, 'Olivier TOGBE', '2022-04-04', 0, 1),
(68, 'DARH', 25, 'test2', '2022-04-04', 0, 1),
(69, 'DARH', 26, 'test2', '2022-04-04', 0, 1),
(70, 'DARH', 27, 'test2', '2022-04-04', 0, 1),
(71, 'DARH', 28, 'test2', '2022-04-04', 0, 1);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `compte` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `droit` int(11) NOT NULL,
  `utilisateur` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `imprimante` int(11) NOT NULL,
  `direction` varchar(255) COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `pw` varchar(255) COLLATE latin1_general_ci NOT NULL,
  `date_creation` date NOT NULL DEFAULT current_timestamp(),
  `statut` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `compte`, `droit`, `utilisateur`, `imprimante`, `direction`, `pw`, `date_creation`, `statut`) VALUES
(36, 'skoura', 1, 'KOURA Serge', 52, '0', '$argon2i$v=19$m=65536,t=4,p=1$enJKQzlCYlVkN1hQODY5Zw$ml8OneDQjOyGDIVdWUlWZcfXxZ86g1kehlP0AKEXbZc', '2022-02-06', 1),
(37, 'nmidodji', 2, 'MIDODJI Noël ', 52, '0', '$argon2i$v=19$m=65536,t=4,p=1$amE1TDdWcjBWTVk3NE1xZA$uMY5jU8ry+SG5uWi1N35qGGEj5BSOEdqUuXu2lfWwZA', '2022-02-08', 1),
(38, 'mtchamdja', 2, 'THAMDJA', 52, '0', '$argon2i$v=19$m=65536,t=4,p=1$aGJrdThKWmtQQ1RwMFQvbg$qc5TTYiSQl8tITJOHTcY+mwvx3aFi7P3oW5tPzocoy4', '2022-02-08', 2),
(39, 'install', 2, 'INSTALL', 52, '0', '$argon2i$v=19$m=65536,t=4,p=1$aFhMOVdHcU4xUnVCZEIvMQ$RW45JK7SsTD0hxpSqi2WYWN1Q5ipsrOxS3eIySaJEmM', '2022-02-08', 1),
(40, '-t\'r\'\'t', 2, 'dx9', 52, '0', '$argon2i$v=19$m=65536,t=4,p=1$b3Avcm5pTEZRakQ4WEFrbA$+r42X8mcff6hOVD0v8SvlnqvO4Yq7GN6EnkLyVRqHb8', '2022-02-08', 2),
(41, 'oafoutou', 3, ' olivier afoutou', 52, 'DT', '$argon2i$v=19$m=65536,t=4,p=1$Yi8wSmpneUNKcnJMN2c3RA$QmwdPh0LCqFf/C3imOkyVzMnUcrPyx5nTKXmzYuIXrs', '2022-02-17', 1),
(42, 'tfgujftgch', 2, 'dx9', 52, '0', '$argon2i$v=19$m=65536,t=4,p=1$MHl5emVhdjhjVjNiUE4wMA$TON4feH1AjgDTCuM5V8a/wYneVlGvpVAebW8Y3WSGKY', '2022-02-27', 2),
(43, 'test', 3, 'Olivier AFOUTOU', 53, '0', '$argon2i$v=19$m=65536,t=4,p=1$UFB0UWV1SFFnUmZlM2VvNQ$WWgiIBm0ILkdNdBPGnhEYfs7P485MCJGC6NjnV6UBSU', '2022-02-17', 2),
(45, 'otogbe', 3, 'Olivier TOGBE', 52, 'DCGIS', '$argon2i$v=19$m=65536,t=4,p=1$TmVCYWNZbEZCdkguUk9BUg$AgjVp4Ck19G/c9BfPW3km0upvtNpvJQdwYdm/91Wx5w', '2022-03-16', 1),
(46, 'new', 2, 'new mennn', 0, '0', '$argon2i$v=19$m=65536,t=4,p=1$RlR4TC9zdFYuOXpBaXkzOA$rZUDpivfgypxn2yIUo5cPJ2QmQd81dXLuL2rsoLTsws', '2022-04-03', 1),
(47, 'test2', 3, 'test2', 52, 'DARH', '$argon2i$v=19$m=65536,t=4,p=1$REV4YjhuMHpEQXgvbFhHaA$nxyQDK0lBxmdU1lmJ/wyhiJgMXMma/Kccp506CHXxmc', '2022-04-03', 1),
(48, 'mtchamdja', 2, 'Tchamdja', 0, '0', '$argon2i$v=19$m=65536,t=4,p=1$ZkRRemxuTTJKRi55OVA3Rg$hNRdd9Df3grrX6R8K0/A7XX196h/Gakps/JW+36Ox6k', '2022-04-03', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `approvisionnement`
--
ALTER TABLE `approvisionnement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `bons`
--
ALTER TABLE `bons`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `bons_element`
--
ALTER TABLE `bons_element`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cartouche`
--
ALTER TABLE `cartouche`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demande`
--
ALTER TABLE `demande`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `imprimante`
--
ALTER TABLE `imprimante`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `journal`
--
ALTER TABLE `journal`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sortie`
--
ALTER TABLE `sortie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `approvisionnement`
--
ALTER TABLE `approvisionnement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT pour la table `bons`
--
ALTER TABLE `bons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT pour la table `bons_element`
--
ALTER TABLE `bons_element`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=360;

--
-- AUTO_INCREMENT pour la table `cartouche`
--
ALTER TABLE `cartouche`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT pour la table `demande`
--
ALTER TABLE `demande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `imprimante`
--
ALTER TABLE `imprimante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT pour la table `journal`
--
ALTER TABLE `journal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `sortie`
--
ALTER TABLE `sortie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
