-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for vizaflow_db
CREATE DATABASE IF NOT EXISTS `vizaflow_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `vizaflow_db`;

-- Dumping structure for table vizaflow_db.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `agency_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_id` bigint unsigned NOT NULL,
  `changes` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_agency_id_foreign` (`agency_id`),
  KEY `activity_logs_target_type_target_id_index` (`target_type`,`target_id`),
  CONSTRAINT `activity_logs_agency_id_foreign` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE SET NULL,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.activity_logs: ~2 rows (approximately)
INSERT INTO `activity_logs` (`id`, `user_id`, `agency_id`, `action`, `target_type`, `target_id`, `changes`, `ip_address`, `user_agent`, `url`, `method`, `created_at`, `updated_at`) VALUES
	(1, 1, NULL, 'user.updated', 'App\\Models\\User', 1, '{"role": "super_admin", "agency_id": null, "description": "Mise à jour du profil utilisateur superadmin@vizaflow.cm", "target_user_id": 1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/livewire/update', 'POST', '2026-01-15 15:45:13', '2026-01-15 15:45:13'),
	(2, 1, NULL, 'user.updated', 'App\\Models\\User', 1, '{"role": "super_admin", "agency_id": null, "description": "Mise à jour du profil utilisateur superadmin@vizaflow.cm", "target_user_id": 1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/livewire/update', 'POST', '2026-01-15 16:22:45', '2026-01-15 16:22:45'),
	(3, 1, NULL, 'user.updated', 'App\\Models\\User', 1, '{"role": "super_admin", "agency_id": null, "description": "Mise à jour du profil utilisateur superadmin@vizaflow.cm", "target_user_id": 1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/livewire/update', 'POST', '2026-01-15 16:23:42', '2026-01-15 16:23:42');

-- Dumping structure for table vizaflow_db.agencies
CREATE TABLE IF NOT EXISTS `agencies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CM',
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agencies_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.agencies: ~2 rows (approximately)
INSERT INTO `agencies` (`id`, `name`, `code`, `country`, `city`, `address`, `phone`, `email`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'EMYO Facilitator - Simbock', 'EMYO-YDE-SIM', 'CM', 'Yaoundé', 'Simbock, Yaoundé', NULL, NULL, 1, '2026-02-02 04:13:12', '2026-02-02 04:13:12'),
	(2, 'EMYO Facilitator - Mokolo', 'EMYO-YDE-MOK', 'CM', 'Yaoundé', 'Mokolo, Yaoundé', NULL, NULL, 1, '2026-02-02 04:13:12', '2026-02-02 04:13:12');

-- Dumping structure for table vizaflow_db.applications
CREATE TABLE IF NOT EXISTS `applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agency_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `country_id` bigint unsigned NOT NULL,
  `visa_type_id` bigint unsigned NOT NULL,
  `applicant_full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_passport_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_passport_expiry_date` date DEFAULT NULL,
  `applicant_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `stay_duration_days` int DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `current_step` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'creation',
  `progress_percentage` int NOT NULL DEFAULT '0',
  `total_amount` decimal(12,2) DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'XAF',
  `metadata` json DEFAULT NULL,
  `internal_notes` text COLLATE utf8mb4_unicode_ci,
  `submission_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_reference_unique` (`reference`),
  KEY `applications_agency_id_foreign` (`agency_id`),
  KEY `applications_user_id_foreign` (`user_id`),
  KEY `applications_country_id_foreign` (`country_id`),
  KEY `applications_visa_type_id_foreign` (`visa_type_id`),
  CONSTRAINT `applications_agency_id_foreign` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applications_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applications_visa_type_id_foreign` FOREIGN KEY (`visa_type_id`) REFERENCES `visa_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.applications: ~5 rows (approximately)
INSERT INTO `applications` (`id`, `agency_id`, `user_id`, `country_id`, `visa_type_id`, `applicant_full_name`, `applicant_last_name`, `applicant_passport_number`, `applicant_passport_expiry_date`, `applicant_email`, `applicant_phone`, `travel_date`, `stay_duration_days`, `reference`, `status`, `payment_status`, `current_step`, `progress_percentage`, `total_amount`, `currency`, `metadata`, `internal_notes`, `submission_date`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 3, 20, 'Super Admin', NULL, NULL, NULL, NULL, '674269135', NULL, NULL, 'VF-C4C-0001', 'draft', 'unpaid', 'creation', 0, NULL, 'XAF', '{"purpose": "Visite Familiale", "duration": "15", "travel_date": "2026-02-26"}', NULL, NULL, '2026-02-06 01:17:47', '2026-02-06 01:17:47'),
	(2, 1, 1, 3, 20, 'Super Admin', NULL, NULL, NULL, NULL, '674269135', NULL, NULL, 'VF-C4C-0002', 'draft', 'unpaid', 'creation', 0, NULL, 'XAF', '{"purpose": "Visite Familiale", "duration": "15", "travel_date": "2026-02-28"}', NULL, NULL, '2026-02-06 01:36:39', '2026-02-06 01:36:39'),
	(3, 1, 1, 3, 20, 'Super Admin', NULL, 'A012345B', '2031-01-06', 'superadmin@vizaflow.cm', '674269135', NULL, NULL, 'VF-C4C-0003', 'draft', 'unpaid', 'creation', 0, NULL, 'XAF', '{"purpose": "Visite Familiale", "duration": "15", "travel_date": "2026-02-20"}', NULL, NULL, '2026-02-06 01:45:40', '2026-02-06 02:15:47'),
	(4, 1, 1, 3, 20, 'Joel', NULL, 'A012345B', '2030-12-30', 'superadmin@vizaflow.cm', '674269135', NULL, NULL, 'VF-C4C-0004', 'draft', 'unpaid', 'creation', 0, NULL, 'XAF', '{"purpose": "Rencontrer mon frere", "duration": "15", "travel_date": "2026-02-21"}', NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:39:21'),
	(5, 1, 1, 3, 20, 'Joel', NULL, 'A012345B', '2031-01-07', 'superadmin@vizaflow.cm', '674269135', NULL, NULL, 'VF-C4C-0005', 'draft', 'paid', 'creation', 40, NULL, 'XAF', '{"purpose": "Rencontrer mon frere cadet", "duration": "30", "travel_date": "2026-02-21"}', NULL, NULL, '2026-02-07 04:06:16', '2026-02-07 04:48:52');

-- Dumping structure for table vizaflow_db.application_documents
CREATE TABLE IF NOT EXISTS `application_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `doc_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doc_label` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mime_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned DEFAULT NULL,
  `review_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `review_comment` text COLLATE utf8mb4_unicode_ci,
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_documents_application_id_doc_key_index` (`application_id`,`doc_key`),
  KEY `application_documents_application_id_review_status_index` (`application_id`,`review_status`),
  CONSTRAINT `application_documents_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.application_documents: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.application_messages
CREATE TABLE IF NOT EXISTS `application_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `sender_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'client',
  `sender_user_id` bigint unsigned DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_messages_sender_user_id_foreign` (`sender_user_id`),
  KEY `application_messages_application_id_sender_type_index` (`application_id`,`sender_type`),
  CONSTRAINT `application_messages_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `application_messages_sender_user_id_foreign` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.application_messages: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.application_status_histories
CREATE TABLE IF NOT EXISTS `application_status_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `changed_by` bigint unsigned DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `application_status_histories_application_id_status_index` (`application_id`,`status`),
  KEY `application_status_histories_application_id_changed_at_index` (`application_id`,`changed_at`),
  CONSTRAINT `application_status_histories_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.application_status_histories: ~3 rows (approximately)
INSERT INTO `application_status_histories` (`id`, `application_id`, `status`, `label`, `comment`, `is_public`, `changed_by`, `changed_at`, `created_at`, `updated_at`) VALUES
	(1, 3, 'draft', 'Draft', 'Dossier créé', 1, 1, '2026-02-06 01:45:41', '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(2, 4, 'draft', 'Draft', 'Dossier créé', 1, 1, '2026-02-07 01:38:24', '2026-02-07 01:38:24', '2026-02-07 01:38:24'),
	(3, 5, 'draft', 'Draft', 'Dossier créé', 1, 1, '2026-02-07 04:06:18', '2026-02-07 04:06:18', '2026-02-07 04:06:18');

-- Dumping structure for table vizaflow_db.application_steps
CREATE TABLE IF NOT EXISTS `application_steps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `key` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_steps_application_id_key_unique` (`application_id`,`key`),
  KEY `application_steps_application_id_state_index` (`application_id`,`state`),
  CONSTRAINT `application_steps_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.application_steps: ~25 rows (approximately)
INSERT INTO `application_steps` (`id`, `application_id`, `key`, `label`, `state`, `sort_order`, `started_at`, `completed_at`, `created_at`, `updated_at`) VALUES
	(19, 3, 'draft', 'Création du dossier', 'in_progress', 10, '2026-02-06 01:45:41', NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(20, 3, 'profile', 'Informations du demandeur', 'pending', 20, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(21, 3, 'documents', 'Pièces justificatives', 'pending', 30, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(22, 3, 'payment', 'Paiement des frais', 'pending', 40, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(23, 3, 'appointment', 'Rendez-vous (centre/biométrie)', 'pending', 50, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(24, 3, 'biometrics', 'Biométrie effectuée', 'pending', 60, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(25, 3, 'review', 'Analyse du dossier', 'pending', 70, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(26, 3, 'decision', 'Décision / résultat', 'pending', 80, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(27, 3, 'delivery', 'Passeport prêt / livraison', 'pending', 90, NULL, NULL, '2026-02-06 01:45:41', '2026-02-06 01:45:41'),
	(28, 4, 'draft', 'Création du dossier', 'in_progress', 10, '2026-02-07 01:38:23', NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(29, 4, 'profile', 'Informations du demandeur', 'pending', 20, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(30, 4, 'documents', 'Pièces justificatives', 'pending', 30, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(31, 4, 'payment', 'Paiement des frais', 'pending', 40, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(32, 4, 'appointment', 'Rendez-vous (centre/biométrie)', 'pending', 50, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(33, 4, 'biometrics', 'Biométrie effectuée', 'pending', 60, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(34, 4, 'review', 'Analyse du dossier', 'pending', 70, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(35, 4, 'decision', 'Décision / résultat', 'pending', 80, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(36, 4, 'delivery', 'Passeport prêt / livraison', 'pending', 90, NULL, NULL, '2026-02-07 01:38:23', '2026-02-07 01:38:23'),
	(37, 5, 'draft', 'Création du dossier', 'in_progress', 10, '2026-02-07 04:06:17', NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(38, 5, 'profile', 'Informations du demandeur', 'pending', 20, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(39, 5, 'documents', 'Pièces justificatives', 'pending', 30, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(40, 5, 'payment', 'Paiement des frais', 'pending', 40, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(41, 5, 'appointment', 'Rendez-vous (centre/biométrie)', 'pending', 50, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(42, 5, 'biometrics', 'Biométrie effectuée', 'pending', 60, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(43, 5, 'review', 'Analyse du dossier', 'pending', 70, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(44, 5, 'decision', 'Décision / résultat', 'pending', 80, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17'),
	(45, 5, 'delivery', 'Passeport prêt / livraison', 'pending', 90, NULL, NULL, '2026-02-07 04:06:17', '2026-02-07 04:06:17');

-- Dumping structure for table vizaflow_db.appointments
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agency_id` bigint unsigned NOT NULL,
  `application_id` bigint unsigned NOT NULL,
  `slot_id` bigint unsigned DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `slot_capacity` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointments_agency_id_foreign` (`agency_id`),
  KEY `appointments_application_id_foreign` (`application_id`),
  KEY `appointments_slot_id_foreign` (`slot_id`),
  CONSTRAINT `appointments_agency_id_foreign` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_slot_id_foreign` FOREIGN KEY (`slot_id`) REFERENCES `appointment_slots` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.appointments: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.appointment_slots
CREATE TABLE IF NOT EXISTS `appointment_slots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `center_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `capacity` int NOT NULL DEFAULT '1',
  `booked` int NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `appointment_slots_center_id_date_time_unique` (`center_id`,`date`,`time`),
  KEY `appointment_slots_date_is_available_index` (`date`,`is_available`),
  CONSTRAINT `appointment_slots_center_id_foreign` FOREIGN KEY (`center_id`) REFERENCES `centers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.appointment_slots: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cache: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cache_locks: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.centers
CREATE TABLE IF NOT EXISTS `centers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CM',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `daily_capacity` int NOT NULL DEFAULT '50',
  `opening_time` time NOT NULL DEFAULT '08:00:00',
  `closing_time` time NOT NULL DEFAULT '17:00:00',
  `working_days` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `centers_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.centers: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.cms_articles
CREATE TABLE IF NOT EXISTS `cms_articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `intro_text` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `ordering` int unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_articles_slug_unique` (`slug`),
  KEY `cms_articles_section_id_foreign` (`section_id`),
  KEY `cms_articles_created_by_foreign` (`created_by`),
  KEY `cms_articles_updated_by_foreign` (`updated_by`),
  CONSTRAINT `cms_articles_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cms_articles_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `cms_sections` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cms_articles_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cms_articles: ~5 rows (approximately)
INSERT INTO `cms_articles` (`id`, `section_id`, `title`, `slug`, `intro_text`, `content`, `status`, `published_at`, `created_by`, `updated_by`, `ordering`, `is_featured`, `is_published`, `meta`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Bienvenue sur VizaFlow', 'bienvenue-vizaflow', 'La plateforme moderne qui simplifie la gestion de vos processus de demande de visa.', '<p>VizaFlow est une plateforme numérique développée par &lt;strong&gt;EMYO Facilitator&lt;/strong&gt; pour simplifier, moderniser et sécuriser le suivi des dossiers de visa dans plusieurs ambassades (France, Belgique, Canada, Émirats Arabes Unis…). &nbsp;<br>&lt;p&gt;<br>Grâce à une interface intuitive et un tableau de bord intelligent, vous pouvez :<br>&lt;/p&gt;<br><br>&lt;ul&gt;<br>&nbsp; &lt;li&gt;Créer votre demande en ligne&lt;/li&gt;<br>&nbsp; &lt;li&gt;Préparer vos documents avec des check-lists interactives&lt;/li&gt;<br>&nbsp; &lt;li&gt;Choisir votre centre d’enregistrement&lt;/li&gt;<br>&nbsp; &lt;li&gt;Recevoir des notifications en temps réel&lt;/li&gt;<br>&nbsp; &lt;li&gt;Suivre l’évolution de votre dossier jusqu’à la décision finale&lt;/li&gt;<br>&lt;/ul&gt;<br><br>&lt;p&gt;<br>VizaFlow place l’utilisateur au centre du système : rapide, fiable, transparent.<br>&lt;/p&gt;<br><br></p>', 'published', '2026-01-20 23:00:00', 1, 1, 1, 1, 1, '{"meta_title": null, "meta_description": null}', '2026-01-20 23:00:00', '2026-01-23 05:25:53'),
	(2, 4, 'Check-list des documents', 'checklist-documents', 'Vérifiez que votre dossier est complet avant votre dépôt.', 'Avant de déposer votre dossier, assurez-vous qu\'il est complet : formulaire de demande rempli, passeport valide, photos au bon format, justificatifs financiers, assurances et pièces spécifiques au type de visa demandé (tourisme, études, visite familiale, travail, etc.). VizaFlow vous aide à visualiser et vérifier chaque étape.', 'published', '2026-01-20 23:00:00', 1, 1, 1, 0, 1, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(3, 5, 'Organisation du rendez-vous', 'organisation-rdv', 'Tout savoir sur la réservation de créneaux dans les centres partenaires.', 'Depuis votre compte VizaFlow, vous pouvez consulter les créneaux disponibles dans les centres partenaires, choisir la date et l\'heure qui vous conviennent, puis recevoir une confirmation par e-mail ou SMS avec les informations pratiques pour vous présenter au centre.', 'published', '2026-01-20 23:00:00', 1, 1, 1, 0, 1, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(4, 6, 'Suivre l\'avancement de ma demande', 'suivi-avancement', 'Un suivi transparent, du dépôt du dossier jusqu’au retour du passeport.', 'Une fois votre dossier déposé, VizaFlow vous permet de suivre les changements d\'état : dossier reçu au centre, transmis à l\'ambassade, en cours d\'instruction, décision prise, passeport disponible pour retrait. Vous restez informé à chaque étape, sans avoir à vous déplacer inutilement.', 'published', '2026-01-20 23:00:00', 1, 1, 1, 0, 1, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(5, 1, 'Mentions légales VizaFlow', 'mentions-legales-vizaflow', 'Informations légales sur la plateforme VizaFlow.', 'VizaFlow est un produit d\'EMYO Facilitator. La plateforme a pour objectif de faciliter le suivi des dossiers de visa auprès des ambassades partenaires (France, Belgique, Canada, etc.). Pour toute question juridique ou demande spécifique, veuillez utiliser la page de contact officielle.', 'published', '2026-01-20 23:00:00', 1, 1, 2, 0, 1, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00');

-- Dumping structure for table vizaflow_db.cms_menus
CREATE TABLE IF NOT EXISTS `cms_menus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'main menu',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `ordering` int NOT NULL DEFAULT (0),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_menus_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cms_menus: ~2 rows (approximately)
INSERT INTO `cms_menus` (`id`, `name`, `title`, `location`, `description`, `slug`, `is_active`, `ordering`, `created_at`, `updated_at`) VALUES
	(1, 'main menu', 'Menu principal', 'header', NULL, 'main', 1, 0, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(2, 'main menu', 'Menu pied de page', 'footer', NULL, 'footer', 1, 0, '2026-01-20 23:00:00', '2026-01-20 23:00:00');

-- Dumping structure for table vizaflow_db.cms_menu_items
CREATE TABLE IF NOT EXISTS `cms_menu_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `menu_id` bigint unsigned NOT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('article','section','url') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'article',
  `reference_id` bigint unsigned DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `ordering` int unsigned NOT NULL DEFAULT '0',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sort_order` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `cms_menu_items_menu_id_foreign` (`menu_id`),
  KEY `cms_menu_items_parent_id_foreign` (`parent_id`),
  CONSTRAINT `cms_menu_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `cms_menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cms_menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `cms_menu_items` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cms_menu_items: ~14 rows (approximately)
INSERT INTO `cms_menu_items` (`id`, `menu_id`, `parent_id`, `title`, `type`, `reference_id`, `url`, `target`, `ordering`, `is_visible`, `is_published`, `created_at`, `updated_at`, `sort_order`) VALUES
	(1, 1, NULL, 'Accueil', 'url', NULL, '/', '_self', 1, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(2, 1, NULL, 'Demande de visa', 'url', NULL, '/visa/demande', '_self', 2, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(3, 1, 2, 'Court séjour', 'url', NULL, '/visa/types/court-sejour', '_self', 1, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(4, 1, 2, 'Long séjour', 'url', NULL, '/visa/types/long-sejour', '_self', 2, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(5, 1, 2, 'Visa famille / visite', 'url', NULL, '/visa/types/famille', '_self', 3, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(6, 1, NULL, 'Préparer mon dossier', 'url', NULL, '/visa/preparer', '_self', 3, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(7, 1, NULL, 'Prendre rendez-vous', 'url', NULL, '/appointments/reservation', '_self', 4, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(8, 1, NULL, 'Suivre ma demande', 'url', NULL, '/applications/suivi', '_self', 5, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(9, 1, NULL, 'Centres partenaires', 'url', NULL, '/centres', '_self', 6, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(10, 1, NULL, 'Aide & FAQ', 'url', NULL, '/aide', '_self', 7, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(11, 2, NULL, 'Mentions légales', 'url', NULL, '/mentions-legales', '_self', 1, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(12, 2, NULL, 'Politique de confidentialité', 'url', NULL, '/confidentialite', '_self', 2, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(13, 2, NULL, 'Cookies', 'url', NULL, '/cookies', '_self', 3, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1),
	(14, 2, NULL, 'Contact', 'url', NULL, '/contact', '_self', 4, 1, 1, '2026-01-20 23:00:00', '2026-01-20 23:00:00', 1);

-- Dumping structure for table vizaflow_db.cms_modules
CREATE TABLE IF NOT EXISTS `cms_modules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('custom_html') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom_html',
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `ordering` int unsigned NOT NULL DEFAULT '0',
  `visibility_rules` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cms_modules_page_index` (`page`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cms_modules: ~4 rows (approximately)
INSERT INTO `cms_modules` (`id`, `title`, `position`, `page`, `type`, `content`, `is_published`, `ordering`, `visibility_rules`, `created_at`, `updated_at`) VALUES
	(1, 'Bloc Hero accueil', 'hero', 'home', 'custom_html', '<section class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white py-16">\r\n      <div class="container mx-auto px-4 max-w-5xl">\r\n        <h1 class="text-3xl md:text-4xl font-bold mb-4">\r\n          Suivez vos démarches de visa en toute sérénité\r\n        </h1>\r\n        <p class="text-lg md:text-xl mb-6">\r\n          VizaFlow, la plateforme d\'EMYO Facilitator, centralise la création, la préparation et le suivi de vos dossiers de visa\r\n          pour plusieurs ambassades (France, Belgique, Canada, etc.).\r\n        </p>\r\n        <div class="flex flex-wrap gap-4">\r\n          <a href="/visa/demande" class="bg-white text-indigo-700 font-semibold px-6 py-3 rounded-lg shadow">\r\n            Commencer ma demande\r\n          </a>\r\n          <a href="/applications/suivi" class="border border-white text-white font-semibold px-6 py-3 rounded-lg">\r\n            Suivre ma demande\r\n          </a>\r\n        </div>\r\n      </div>\r\n    </section>', 1, 1, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(2, 'Blocs rapides accueil', 'home-top', 'home', 'custom_html', '<section class="py-10 bg-gray-50">\r\n      <div class="container mx-auto px-4 grid md:grid-cols-3 gap-6">\r\n        <div class="bg-white rounded-lg shadow p-5">\r\n          <h3 class="font-semibold mb-2">Prendre un rendez-vous</h3>\r\n          <p class="text-sm mb-3">\r\n            Choisissez un centre partenaire et réservez un créneau en quelques clics via VizaFlow.\r\n          </p>\r\n          <a href="/appointments/reservation" class="text-indigo-600 font-semibold text-sm">\r\n            Réserver un créneau →\r\n          </a>\r\n        </div>\r\n        <div class="bg-white rounded-lg shadow p-5">\r\n          <h3 class="font-semibold mb-2">Préparer mon dossier</h3>\r\n          <p class="text-sm mb-3">\r\n            Consultez la liste des pièces à fournir et vérifiez votre check-list avant le dépôt de votre dossier.\r\n          </p>\r\n          <a href="/visa/preparer" class="text-indigo-600 font-semibold text-sm">\r\n            Voir la check-list →\r\n          </a>\r\n        </div>\r\n        <div class="bg-white rounded-lg shadow p-5">\r\n          <h3 class="font-semibold mb-2">Suivre ma demande</h3>\r\n          <p class="text-sm mb-3">\r\n            Accédez en temps réel au statut de traitement de votre dossier de visa.\r\n          </p>\r\n          <a href="/applications/suivi" class="text-indigo-600 font-semibold text-sm">\r\n            Suivre mon dossier →\r\n          </a>\r\n        </div>\r\n      </div>\r\n    </section>', 1, 2, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(3, 'Étapes de la demande', 'home-middle', 'home', 'custom_html', '<section class="py-12">\r\n      <div class="container mx-auto px-4 max-w-4xl">\r\n        <h2 class="text-2xl font-bold mb-6">Les 4 étapes de votre demande de visa</h2>\r\n        <ol class="list-decimal list-inside space-y-2 text-sm">\r\n          <li><strong>Créer mon compte :</strong> je crée mon compte VizaFlow et remplis le formulaire en ligne.</li>\r\n          <li><strong>Préparer mes documents :</strong> je rassemble les justificatifs demandés selon mon type de visa.</li>\r\n          <li><strong>Me rendre au centre :</strong> je dépose mon dossier et, si nécessaire, mes données biométriques dans un centre partenaire.</li>\r\n          <li><strong>Suivre le traitement :</strong> je suis l\'avancement de mon dossier jusqu\'à la décision de l\'ambassade.</li>\r\n        </ol>\r\n      </div>\r\n    </section>', 1, 3, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(4, 'Centres partenaires', 'home-bottom', 'home', 'custom_html', '<section class="py-10 bg-gray-50">\r\n      <div class="container mx-auto px-4 max-w-4xl">\r\n        <h2 class="text-2xl font-bold mb-3">Centres partenaires</h2>\r\n        <p class="text-sm mb-4">\r\n          VizaFlow s\'appuie sur un réseau de centres partenaires pour la collecte des dossiers et, le cas échéant, des données biométriques.\r\n          Choisissez le centre le plus proche de chez vous pour déposer votre dossier dans les meilleures conditions.\r\n        </p>\r\n        <a href="/centres" class="text-indigo-600 font-semibold text-sm">\r\n          Voir la liste des centres →\r\n        </a>\r\n      </div>\r\n    </section>', 1, 4, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00');

-- Dumping structure for table vizaflow_db.cms_module_menu_item
CREATE TABLE IF NOT EXISTS `cms_module_menu_item` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cms_module_id` bigint unsigned NOT NULL,
  `cms_menu_item_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cms_module_menu_item_cms_module_id_foreign` (`cms_module_id`),
  KEY `cms_module_menu_item_cms_menu_item_id_foreign` (`cms_menu_item_id`),
  CONSTRAINT `cms_module_menu_item_cms_menu_item_id_foreign` FOREIGN KEY (`cms_menu_item_id`) REFERENCES `cms_menu_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cms_module_menu_item_cms_module_id_foreign` FOREIGN KEY (`cms_module_id`) REFERENCES `cms_modules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cms_module_menu_item: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.cms_sections
CREATE TABLE IF NOT EXISTS `cms_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint unsigned DEFAULT '1',
  `ordering` int unsigned NOT NULL DEFAULT '0',
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_sections_slug_unique` (`slug`),
  KEY `cms_sections_parent_id_foreign` (`parent_id`),
  CONSTRAINT `cms_sections_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `cms_sections` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.cms_sections: ~8 rows (approximately)
INSERT INTO `cms_sections` (`id`, `parent_id`, `title`, `slug`, `description`, `is_published`, `is_active`, `ordering`, `meta`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'Accueil', 'home', 'Page d\'accueil VizaFlow, portail unique pour le suivi de vos dossiers de visa.', 1, NULL, 1, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(2, 1, 'Demande de visa', 'visa-demande', '<h2>Comprendre votre demande de visa</h2>\n<p>\nVizaFlow vous accompagne étape par étape dans la création et la gestion de votre demande. \nVous bénéficiez d’un espace personnel sécurisé et d’un système automatisé qui vous guide jusqu’au dépôt du dossier.\n</p>\n\n<h3>Documents requis</h3>\n<ul>\n  <li>Formulaire rempli en ligne</li>\n  <li>Passeport valide</li>\n  <li>Justificatifs financiers</li>\n  <li>Documents dépendant du type de visa choisi</li>\n</ul>\n\n<p>\nLa plateforme vous alerte automatiquement si un document manque ou n’est pas conforme.\n</p>\n', 1, NULL, 2, '{"meta_title": null, "meta_description": null}', '2026-01-20 23:00:00', '2026-01-23 05:27:03'),
	(3, 2, 'Types de visa', 'visa-types', 'Présentation des différents types de visa gérés via VizaFlow (tourisme, famille, études, etc.).', 1, NULL, 3, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(4, 1, 'Préparer mon dossier', 'preparer-dossier', '<p>\nLa qualité et la complétude de votre dossier conditionnent la rapidité de traitement.  \nVizaFlow propose une <strong>Check-List intelligente</strong> qui s’adapte au pays et au type de visa.\n</p>\n\n<ul>\n  <li>Liste des pièces obligatoires</li>\n  <li>Validité du passeport</li>\n  <li>Formats photos acceptés</li>\n  <li>Modèles de lettres et attestations à télécharger</li>\n</ul>', 1, NULL, 4, '{"meta_title": null, "meta_description": null}', '2026-01-20 23:00:00', '2026-01-23 05:27:45'),
	(5, 1, 'Prendre rendez-vous', 'prendre-rdv', '<p>\nDepuis votre espace personnel, sélectionnez votre centre d’enrôlement, choisissez la date souhaitée, et recevez immédiatement la confirmation de votre rendez-vous.\n</p>\n\n<p>\nLes créneaux affichés sont mis à jour en temps réel.\n</p>', 1, NULL, 5, '{"meta_title": null, "meta_description": null}', '2026-01-20 23:00:00', '2026-01-23 05:28:19'),
	(6, 1, 'Suivre ma demande', 'suivre-demande', 'Suivi en ligne de l\'avancement du traitement du dossier de visa.', 1, NULL, 6, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(7, 1, 'Centres partenaires', 'centres-partenaires', 'Carte et liste des centres partenaires habilités à recevoir les dossiers de visa.', 1, NULL, 7, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(8, 1, 'Aide & FAQ', 'aide-faq', 'Questions fréquentes sur la procédure de visa et l\'utilisation de VizaFlow.', 1, NULL, 8, NULL, '2026-01-20 23:00:00', '2026-01-20 23:00:00'),
	(9, 1, 'Contact', 'contact', '<h2>Contacter EMYO Facilitator</h2>\r\n   <p>Une question sur votre dossier de visa, un accompagnement personnalisé ou un partenariat ? Utilisez le formulaire de contact ci-dessous ou écrivez-nous directement.</p>\r\n   <ul>\r\n     <li><strong>E-mail :</strong> contact@emyofacilitator.com</li>\r\n     <li><strong>Téléphone :</strong> +237 6XX XX XX XX</li>\r\n     <li><strong>Horaires :</strong> Lundi – Vendredi, 8h00 – 17h00</li>\r\n   </ul>', 1, 1, 9, NULL, '2026-01-27 15:26:50', '2026-01-27 15:26:50');

-- Dumping structure for table vizaflow_db.contact_messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `read_at` timestamp NULL DEFAULT NULL,
  `handled_at` timestamp NULL DEFAULT NULL,
  `handled_by_user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.contact_messages: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.countries
CREATE TABLE IF NOT EXISTS `countries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_fr` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `countries_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.countries: ~3 rows (approximately)
INSERT INTO `countries` (`id`, `code`, `name_fr`, `name_en`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'FR', 'France', 'France', 1, '2026-02-04 02:24:15', '2026-02-04 02:24:15'),
	(2, 'CA', 'Canada', 'Canada', 1, '2026-02-04 02:24:15', '2026-02-04 02:24:15'),
	(3, 'BE', 'Belgique', 'Belgium', 1, '2026-02-04 02:24:15', '2026-02-04 02:24:15');

-- Dumping structure for table vizaflow_db.document_requirements
CREATE TABLE IF NOT EXISTS `document_requirements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `country_id` bigint unsigned NOT NULL,
  `visa_type_id` bigint unsigned NOT NULL,
  `doc_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `sample_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_requirements_country_id_visa_type_id_doc_key_unique` (`country_id`,`visa_type_id`,`doc_key`),
  KEY `document_requirements_visa_type_id_foreign` (`visa_type_id`),
  KEY `document_requirements_country_id_visa_type_id_active_index` (`country_id`,`visa_type_id`,`active`),
  CONSTRAINT `document_requirements_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `document_requirements_visa_type_id_foreign` FOREIGN KEY (`visa_type_id`) REFERENCES `visa_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.document_requirements: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.jobs: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.job_batches: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.migrations: ~31 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_01_12_180100_create_personal_access_tokens_table', 2),
	(5, '2026_01_12_191854_create_agencies_table', 3),
	(6, '2026_01_12_192016_add_agency_role_locale_to_users_table', 3),
	(7, '2026_01_12_192439_create_activity_logs_table', 3),
	(8, '2026_01_13_040924_create_countries_table', 4),
	(9, '2026_01_13_041038_create_visa_types_table', 4),
	(10, '2026_01_13_041138_create_applications_table', 4),
	(11, '2026_01_13_043812_create_payments_table', 5),
	(12, '2026_01_13_044258_create_appointments_table', 5),
	(13, '2026_01_14_121120_create_permission_tables', 6),
	(14, '2026_01_19_071538_create_cms_sections_table', 7),
	(15, '2026_01_19_071840_create_cms_articles_table', 7),
	(16, '2026_01_19_071853_create_cms_menus_table', 7),
	(17, '2026_01_19_071904_create_cms_menu_items_table', 7),
	(18, '2026_01_19_071917_create_cms_modules_table', 7),
	(19, '2026_01_27_170637_create_contact_messages_table', 8),
	(20, '2026_01_29_020148_create_visa_applications_table', 9),
	(21, '2026_01_30_020842_add_page_to_cms_modules_table', 10),
	(22, '2026_01_31_015840_create_application_steps_table', 11),
	(23, '2026_01_31_015846_create_application_status_histories_table', 11),
	(24, '2026_01_31_015856_create_application_documents_table', 11),
	(25, '2026_01_31_015911_create_document_requirements_table', 11),
	(26, '2026_01_31_015922_create_application_messages_table', 11),
	(27, '2026_01_31_031420_add_applicant_last_name_to_applications_table', 12),
	(28, '2026_01_31_031420_create_application_status_histories_table', 13),
	(29, '2026_01_31_031421_create_application_documents_table', 14),
	(30, '2026_01_31_031421_create_application_status_histories_table', 15),
	(31, '2026_01_31_231131_fix_schema_issues', 16);

-- Dumping structure for table vizaflow_db.model_has_permissions
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.model_has_permissions: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.model_has_roles
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.model_has_roles: ~0 rows (approximately)
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
	(1, 'App\\Models\\User', 1);

-- Dumping structure for table vizaflow_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agency_id` bigint unsigned NOT NULL,
  `application_id` bigint unsigned NOT NULL,
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'XAF',
  `internal_reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_payload` json DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_internal_reference_unique` (`internal_reference`),
  KEY `payments_agency_id_foreign` (`agency_id`),
  KEY `payments_application_id_foreign` (`application_id`),
  CONSTRAINT `payments_agency_id_foreign` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.payments: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.permissions: ~35 rows (approximately)
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
	(1, 'dashboard.view', 'web', '2026-01-14 11:17:55', '2026-01-14 11:17:55'),
	(2, 'activity_logs.view', 'web', '2026-01-14 11:17:55', '2026-01-14 11:17:55'),
	(3, 'agencies.view_any', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(4, 'agencies.view', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(5, 'agencies.create', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(6, 'agencies.update', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(7, 'agencies.delete', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(8, 'users.view_any', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(9, 'users.view', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(10, 'users.create', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(11, 'users.update', 'web', '2026-01-14 11:17:56', '2026-01-14 11:17:56'),
	(12, 'users.delete', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(13, 'countries.view_any', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(14, 'countries.manage', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(15, 'visa_types.view_any', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(16, 'visa_types.manage', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(17, 'applications.view_any', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(18, 'applications.view_agency', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(19, 'applications.view_own', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(20, 'applications.create', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(21, 'applications.update', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(22, 'applications.delete', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(23, 'appointments.view_any', 'web', '2026-01-14 11:17:57', '2026-01-14 11:17:57'),
	(24, 'appointments.view_agency', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(25, 'appointments.create', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(26, 'appointments.update', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(27, 'appointments.delete', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(28, 'payments.view_any', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(29, 'payments.view_agency', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(30, 'payments.create', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(31, 'payments.refund', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(32, 'payments.export', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(33, 'reports.view', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(34, 'reports.export', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58'),
	(35, 'settings.manage', 'web', '2026-01-14 11:17:58', '2026-01-14 11:17:58');

-- Dumping structure for table vizaflow_db.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table vizaflow_db.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.roles: ~5 rows (approximately)
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
	(1, 'super_admin', 'web', '2026-01-14 11:17:59', '2026-01-14 11:17:59'),
	(2, 'agency_admin', 'web', '2026-01-14 11:17:59', '2026-01-14 11:17:59'),
	(3, 'agent', 'web', '2026-01-14 11:17:59', '2026-01-14 11:17:59'),
	(4, 'accountant', 'web', '2026-01-14 11:17:59', '2026-01-14 11:17:59'),
	(5, 'auditor', 'web', '2026-01-14 11:17:59', '2026-01-14 11:17:59');

-- Dumping structure for table vizaflow_db.role_has_permissions
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.role_has_permissions: ~72 rows (approximately)
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
	(1, 1),
	(2, 1),
	(3, 1),
	(4, 1),
	(5, 1),
	(6, 1),
	(7, 1),
	(8, 1),
	(9, 1),
	(10, 1),
	(11, 1),
	(12, 1),
	(13, 1),
	(14, 1),
	(15, 1),
	(16, 1),
	(17, 1),
	(18, 1),
	(19, 1),
	(20, 1),
	(21, 1),
	(22, 1),
	(23, 1),
	(24, 1),
	(25, 1),
	(26, 1),
	(27, 1),
	(28, 1),
	(29, 1),
	(30, 1),
	(31, 1),
	(32, 1),
	(33, 1),
	(34, 1),
	(35, 1),
	(1, 2),
	(2, 2),
	(4, 2),
	(8, 2),
	(9, 2),
	(10, 2),
	(11, 2),
	(18, 2),
	(20, 2),
	(21, 2),
	(24, 2),
	(25, 2),
	(26, 2),
	(29, 2),
	(30, 2),
	(32, 2),
	(33, 2),
	(34, 2),
	(1, 3),
	(19, 3),
	(20, 3),
	(21, 3),
	(24, 3),
	(25, 3),
	(26, 3),
	(29, 3),
	(1, 4),
	(29, 4),
	(32, 4),
	(33, 4),
	(34, 4),
	(1, 5),
	(2, 5),
	(18, 5),
	(29, 5),
	(33, 5),
	(34, 5);

-- Dumping structure for table vizaflow_db.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.sessions: ~2 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('BerWBUQXGHvJzJjFk7VG6bRwe9WBTX2LTgAtEqTv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2gwOE81eWlmS01DN2dsNnhEOUg5UVlHRkxKWkE5RkU5SUl5ZHNjZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcHBsaWNhdGlvbnMvc3VpdmkiO3M6NToicm91dGUiO3M6MjQ6ImZyb250LmFwcGxpY2F0aW9ucy5zdWl2aSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770548610),
	('RGOxoxig9j8TgboC60xpW8a2cW0cxBCbgXi5V4WZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieUhZNUs3bnRGU1M3N0RVUFdsc3VzRkpTV091dERiZGlYT1JnSlNnOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcHBsaWNhdGlvbnMvc3VpdmkiO3M6NToicm91dGUiO3M6MTg6ImFwcGxpY2F0aW9ucy5zdWl2aSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770529945);

-- Dumping structure for table vizaflow_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agency_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `language` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '00000000',
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme_preference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'agent',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `locale` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_agency_id_foreign` (`agency_id`),
  CONSTRAINT `users_agency_id_foreign` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `agency_id`, `name`, `email`, `language`, `phone`, `profile_photo_path`, `theme_preference`, `role`, `is_active`, `locale`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'Super Admin', 'superadmin@vizaflow.cm', 'en', '674269135', 'avatars/01KF17EVKC41D9A3G0T9KMK3P0.png', 'system', 'super_admin', 1, 'fr', NULL, '$2y$12$JmfZx1T/6KQOZT1P3NlIx.aRIlqjilLaUEXeLt7H44Oscv4JYHv5q', NULL, '2026-01-13 03:34:43', '2026-01-15 16:22:45');

-- Dumping structure for table vizaflow_db.visa_applications
CREATE TABLE IF NOT EXISTS `visa_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `embassy` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visa_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `appointment_at` timestamp NULL DEFAULT NULL,
  `decision_at` timestamp NULL DEFAULT NULL,
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `visa_applications_reference_unique` (`reference`),
  KEY `visa_applications_user_id_foreign` (`user_id`),
  CONSTRAINT `visa_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.visa_applications: ~2 rows (approximately)
INSERT INTO `visa_applications` (`id`, `user_id`, `reference`, `country`, `embassy`, `visa_type`, `status`, `submitted_at`, `appointment_at`, `decision_at`, `meta`, `created_at`, `updated_at`) VALUES
	(1, 1, 'VF-TEST-0001', 'France', 'Ambassade de France à Yaoundé', 'court-sejour', 'submitted', NULL, NULL, NULL, NULL, '2026-01-29 01:12:49', '2026-01-29 01:12:49'),
	(2, 1, 'VF-YMS-0002', 'BE', 'Ambassade de Belgique à Yaoundé', 'family', 'draft', NULL, NULL, NULL, '"{\\"travel_date\\":\\"2026-02-15\\",\\"duration\\":\\"14\\",\\"purpose\\":\\"RAS\\"}"', '2026-02-01 05:02:42', '2026-02-01 05:02:42');

-- Dumping structure for table vizaflow_db.visa_types
CREATE TABLE IF NOT EXISTS `visa_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `country_id` bigint unsigned NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_fr` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `default_duration_days` int DEFAULT NULL,
  `requires_appointment` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `visa_types_code_unique` (`code`),
  KEY `visa_types_country_id_foreign` (`country_id`),
  CONSTRAINT `visa_types_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table vizaflow_db.visa_types: ~7 rows (approximately)
INSERT INTO `visa_types` (`id`, `country_id`, `code`, `name_fr`, `name_en`, `default_duration_days`, `requires_appointment`, `is_active`, `created_at`, `updated_at`) VALUES
	(15, 1, 'FR-court-sejour', 'Court séjour (Schengen)', 'Short stay (Schengen)', 90, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13'),
	(16, 1, 'FR-long-sejour', 'Long séjour', 'Long stay', 365, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13'),
	(17, 1, 'FR-famille', 'Visite familiale', 'Family visit', 90, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13'),
	(18, 2, 'CA-visiteur', 'Visa de visiteur', 'Visitor visa', 180, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13'),
	(19, 2, 'CA-etudes', 'Permis d\'études', 'Study permit', NULL, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13'),
	(20, 3, 'BE-court-sejour', 'Court séjour (Schengen)', 'Short stay (Schengen)', 90, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13'),
	(21, 3, 'BE-famille', 'Regroupement familial', 'Family reunification', NULL, 1, 1, '2026-02-04 03:18:13', '2026-02-04 03:18:13');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
