-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 03 fév. 2026 à 07:52
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `lumi_eyes`
--

-- --------------------------------------------------------

--
-- Structure de la table `ai_analyses`
--

DROP TABLE IF EXISTS `ai_analyses`;
CREATE TABLE IF NOT EXISTS `ai_analyses` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `eye_image_id` bigint UNSIGNED NOT NULL,
  `consultation_id` bigint UNSIGNED NOT NULL,
  `grade_retinopathie` enum('R0','R1','R2','R3','R4') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'R0:Normal, R1:Légère, R2:Modérée, R3:Sévère, R4:Proliférante',
  `probabilite_normale` decimal(5,4) DEFAULT '0.0000',
  `probabilite_legere` decimal(5,4) DEFAULT '0.0000',
  `probabilite_moderee` decimal(5,4) DEFAULT '0.0000',
  `probabilite_severe` decimal(5,4) DEFAULT '0.0000',
  `probabilite_proliferante` decimal(5,4) DEFAULT '0.0000',
  `confiance_prediction` decimal(5,4) NOT NULL,
  `presence_microanevrismes` tinyint(1) DEFAULT '0',
  `presence_hemorragies` tinyint(1) DEFAULT '0',
  `presence_exsudats` tinyint(1) DEFAULT '0',
  `presence_neovascularisation` tinyint(1) DEFAULT '0',
  `presence_macular_edema` tinyint(1) DEFAULT '0',
  `localisation_lesions` json DEFAULT NULL,
  `temps_traitement_ms` int DEFAULT NULL,
  `model_version` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valide_par_medecin` bigint UNSIGNED DEFAULT NULL,
  `validation_medecin` enum('confirme','corrige','rejete') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade_corrige` enum('R0','R1','R2','R3','R4') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire_medecin` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `date_validation` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `consultation_id` (`consultation_id`),
  KEY `valide_par_medecin` (`valide_par_medecin`),
  KEY `idx_image` (`eye_image_id`),
  KEY `idx_grade` (`grade_retinopathie`),
  KEY `idx_validation` (`validation_medecin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_concernee` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_id` bigint UNSIGNED DEFAULT NULL,
  `donnees_avant` json DEFAULT NULL,
  `donnees_apres` json DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_date` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `consultations`
--

DROP TABLE IF EXISTS `consultations`;
CREATE TABLE IF NOT EXISTS `consultations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` bigint UNSIGNED NOT NULL,
  `medecin_id` bigint UNSIGNED NOT NULL,
  `date_consultation` date NOT NULL,
  `motif` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tension_arterielle_systolique` int DEFAULT NULL,
  `tension_arterielle_diastolique` int DEFAULT NULL,
  `poids` decimal(5,2) DEFAULT NULL,
  `taille` decimal(5,2) DEFAULT NULL,
  `imc` decimal(4,2) DEFAULT NULL,
  `vision_floue` tinyint(1) DEFAULT '0',
  `vision_double` tinyint(1) DEFAULT '0',
  `douleur_oculaire` tinyint(1) DEFAULT '0',
  `rougeur` tinyint(1) DEFAULT '0',
  `photopsies` tinyint(1) DEFAULT '0',
  `myodesopsies` tinyint(1) DEFAULT '0',
  `baisse_acuite_visuelle` tinyint(1) DEFAULT '0',
  `remarques_cliniques` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('planifiee','en_cours','terminee','annulee') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'planifiee',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `medecin_id` (`medecin_id`),
  KEY `idx_patient_date` (`patient_id`,`date_consultation`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `examinations`
--

DROP TABLE IF EXISTS `examinations`;
CREATE TABLE IF NOT EXISTS `examinations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` bigint UNSIGNED NOT NULL,
  `examination_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `eye_type` enum('left','right','both') COLLATE utf8mb4_unicode_ci DEFAULT 'both',
  `images` json NOT NULL,
  `original_images` json NOT NULL,
  `ai_analysis` json DEFAULT NULL,
  `confidence_score` decimal(5,2) DEFAULT NULL,
  `status` enum('pending','processing','completed','failed','review_needed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `technician_notes` text COLLATE utf8mb4_unicode_ci,
  `examination_date` date NOT NULL,
  `examination_time` time NOT NULL,
  `device_info` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `examination_code` (`examination_code`),
  KEY `idx_patient_id` (`patient_id`),
  KEY `idx_examination_code` (`examination_code`),
  KEY `idx_status` (`status`),
  KEY `idx_created_by` (`created_by`),
  KEY `idx_examination_date` (`examination_date`)
) ;

-- --------------------------------------------------------

--
-- Structure de la table `eye_images`
--

DROP TABLE IF EXISTS `eye_images`;
CREATE TABLE IF NOT EXISTS `eye_images` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `consultation_id` bigint UNSIGNED NOT NULL,
  `patient_id` bigint UNSIGNED NOT NULL,
  `oeil` enum('OD','OG','OU') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Droit, Gauche, Les deux',
  `chemin_fichier` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_fichier_original` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taille_fichier` int DEFAULT NULL,
  `type_mime` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resolution_largeur` int DEFAULT NULL,
  `resolution_hauteur` int DEFAULT NULL,
  `appareil_capture` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_capture` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `qualite_image` enum('excellente','bonne','moyenne','mauvaise') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'bonne',
  `status_analyse` enum('en_attente','en_cours','terminee','echec') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `idx_consultation` (`consultation_id`),
  KEY `idx_patient` (`patient_id`),
  KEY `idx_status_analyse` (`status_analyse`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_patient` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_naissance` date NOT NULL,
  `sexe` enum('M','F','Autre') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ville` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pays` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Cameroun',
  `numero_cni` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_diabete` enum('Type 1','Type 2','Gestational','Autre') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_diagnostic` date DEFAULT NULL,
  `duree_diabete_annees` int DEFAULT NULL,
  `hypertension` tinyint(1) DEFAULT '0',
  `dyslipidemie` tinyint(1) DEFAULT '0',
  `obesite` tinyint(1) DEFAULT '0',
  `antecedents_familiaux` tinyint(1) DEFAULT '0',
  `tabagisme` tinyint(1) DEFAULT '0',
  `medecin_traitant` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone_medecin` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mutuelle` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_mutuelle` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observations` text COLLATE utf8mb4_unicode_ci,
  `antecedents` text COLLATE utf8mb4_unicode_ci,
  `hba1c_dernier` decimal(4,2) DEFAULT NULL,
  `date_hba1c` date DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_patient` (`code_patient`),
  UNIQUE KEY `numero_cni_UNIQUE` (`numero_cni`),
  KEY `created_by` (`created_by`),
  KEY `idx_code_patient` (`code_patient`),
  KEY `idx_nom_prenom` (`nom`,`prenom`),
  KEY `idx_region` (`region`),
  KEY `idx_type_diabete` (`type_diabete`),
  KEY `idx_patients_telephone` (`telephone`),
  KEY `idx_patients_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `patients`
--

INSERT INTO `patients` (`id`, `code_patient`, `nom`, `prenom`, `date_naissance`, `sexe`, `telephone`, `email`, `adresse`, `ville`, `region`, `pays`, `numero_cni`, `type_diabete`, `date_diagnostic`, `duree_diabete_annees`, `hypertension`, `dyslipidemie`, `obesite`, `antecedents_familiaux`, `tabagisme`, `medecin_traitant`, `telephone_medecin`, `mutuelle`, `numero_mutuelle`, `observations`, `antecedents`, `hba1c_dernier`, `date_hba1c`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'PAT0001', 'NGUENA', 'jean pierre', '1960-02-02', 'M', '69 08 75634', 'jeanpierre@gmail.com', 'weeop,', 'Douala', 'Littoral', 'Cameroun', 'Kit102', 'Type 1', '2026-01-28', 0, 1, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, '4.10', '2024-12-03', 4, '2026-02-02 07:45:41', '2026-02-02 09:54:21'),
(2, 'PAT0002', 'FOTSO', 'Emmanuel', '1947-11-02', 'M', '+237 67 89 03421', 'fotso@gmail.com', 'Rue234,nyom', 'Yaoundé', 'Centre', 'Cameroun', 'kit509', 'Type 2', NULL, NULL, 0, 0, 1, 0, 0, 'Dr KAMGA', '656231245', 'hopital central', '90876', 'surpoids causse pas un taux eleve de graisse dans le sang', 'hypertension artérielle et diabete', '3.00', NULL, 4, '2026-02-02 11:02:18', '2026-02-02 11:02:18'),
(3, 'PAT0003', 'ANEGEU', 'PIERRE', '2003-01-23', 'M', '+237 69 98 90978', 'Anegeu@gmail.com', NULL, 'Douala', 'Littoral', 'Cameroun', 'KIT678', 'Type 1', NULL, NULL, 0, 0, 1, 0, 0, NULL, NULL, NULL, NULL, 'allergies', 'allergies frequentes', '3.10', NULL, 4, '2026-02-02 13:46:11', '2026-02-02 13:46:11');

-- --------------------------------------------------------

--
-- Structure de la table `rapports`
--

DROP TABLE IF EXISTS `rapports`;
CREATE TABLE IF NOT EXISTS `rapports` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `consultation_id` bigint UNSIGNED NOT NULL,
  `patient_id` bigint UNSIGNED NOT NULL,
  `medecin_id` bigint UNSIGNED NOT NULL,
  `resume_diagnostic` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `recommandations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `plan_traitement` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `niveau_urgence` enum('routine','surveillance','urgent','tres_urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'routine',
  `prochaine_consultation_recommandee` date DEFAULT NULL,
  `referé_specialiste` tinyint(1) DEFAULT '0',
  `specialiste_referent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chemin_rapport_pdf` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `medecin_id` (`medecin_id`),
  KEY `idx_consultation` (`consultation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','medecin','ophtalmologue','technicien') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'medecin',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specialite` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hopital` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ville` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pays` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Cameroun',
  `is_active` tinyint(1) DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_region` (`region`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `specialite`, `hopital`, `ville`, `region`, `pays`, `is_active`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 'Dr Amanda', 'amanda@gmail.com', '$2y$12$/zF2sEVxxO52VEkePgroiuvuJ7oUh9H/KHstad.n2WDtYD/AVEQ9i', 'medecin', NULL, NULL, NULL, NULL, 'Littoral', 'Cameroun', 1, NULL, NULL, '2026-01-29 07:29:53', '2026-01-29 07:29:53'),
(4, 'Dr Amanda jeanne', 'amandajeanne@gmail.com', '$2y$12$GAH/wU7fdgM4izxD68SCk.wjUEIjB9xP3uXLEbzV3zhujUC.FRj1K', 'medecin', NULL, NULL, NULL, NULL, 'Littoral', 'Cameroun', 1, NULL, NULL, '2026-01-29 07:39:03', '2026-01-29 07:39:03');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `ai_analyses`
--
ALTER TABLE `ai_analyses`
  ADD CONSTRAINT `ai_analyses_ibfk_1` FOREIGN KEY (`eye_image_id`) REFERENCES `eye_images` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ai_analyses_ibfk_2` FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ai_analyses_ibfk_3` FOREIGN KEY (`valide_par_medecin`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
