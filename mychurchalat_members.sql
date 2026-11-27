-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: mychurchalat_membership
-- ------------------------------------------------------
-- Server version	8.0.39

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ca_approval_requests`
--

DROP TABLE IF EXISTS `ca_approval_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_approval_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `approval_type` enum('NEW_MEMBERSHIP','TRANSFER','RESTORATION','PROFILE_UPDATE') DEFAULT 'NEW_MEMBERSHIP',
  `status` enum('PENDING','APPROVED','REJECTED','CANCELLED') DEFAULT 'PENDING',
  `requested_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `requested_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `approved_at` datetime DEFAULT NULL,
  `rejection_reason` text,
  `remarks` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_approval_org` (`organization_id`),
  KEY `idx_approval_branch` (`branch_id`),
  KEY `idx_approval_member` (`member_id`),
  KEY `idx_approval_status` (`status`),
  KEY `idx_approval_type` (`approval_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_approval_requests`
--

LOCK TABLES `ca_approval_requests` WRITE;
/*!40000 ALTER TABLE `ca_approval_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_approval_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_connect_group_members`
--

DROP TABLE IF EXISTS `ca_connect_group_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_connect_group_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `connect_group_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `role` enum('LEADER','ASSISTANT_LEADER','SECRETARY','MEMBER') DEFAULT 'MEMBER',
  `joined_at` date DEFAULT NULL,
  `status` enum('ACTIVE','INACTIVE','LEFT') DEFAULT 'ACTIVE',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_connect_group_member` (`connect_group_id`,`member_id`),
  KEY `idx_connect_group` (`connect_group_id`),
  KEY `idx_member` (`member_id`),
  KEY `idx_role` (`role`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_connect_group_members`
--

LOCK TABLES `ca_connect_group_members` WRITE;
/*!40000 ALTER TABLE `ca_connect_group_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_connect_group_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_connect_groups`
--

DROP TABLE IF EXISTS `ca_connect_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_connect_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text,
  `meeting_day` enum('SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY') DEFAULT NULL,
  `meeting_time` time DEFAULT NULL,
  `meeting_location` varchar(255) DEFAULT NULL,
  `leader_member_id` bigint unsigned DEFAULT NULL,
  `max_members` int DEFAULT NULL,
  `status` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_connect_groups_leader` (`leader_member_id`),
  KEY `idx_connect_org` (`organization_id`),
  KEY `idx_connect_branch` (`branch_id`),
  KEY `idx_connect_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_connect_groups`
--

LOCK TABLES `ca_connect_groups` WRITE;
/*!40000 ALTER TABLE `ca_connect_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_connect_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_custom_form_fields`
--

DROP TABLE IF EXISTS `ca_custom_form_fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_custom_form_fields` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `form_id` bigint unsigned NOT NULL,
  `label` varchar(150) NOT NULL,
  `field_name` varchar(100) NOT NULL,
  `field_type` enum('TEXT','TEXTAREA','NUMBER','EMAIL','PHONE','DATE','TIME','DATETIME','SELECT','MULTISELECT','CHECKBOX','RADIO','FILE','IMAGE') NOT NULL,
  `placeholder` varchar(255) DEFAULT NULL,
  `help_text` text,
  `default_value` text,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `validation_rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `is_required` tinyint(1) DEFAULT '0',
  `is_readonly` tinyint(1) DEFAULT '0',
  `sort_order` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_form_field_name` (`form_id`,`field_name`),
  KEY `idx_form` (`form_id`),
  KEY `idx_field_type` (`field_type`),
  KEY `idx_sort_order` (`sort_order`),
  CONSTRAINT `ca_custom_form_fields_chk_1` CHECK (json_valid(`options`)),
  CONSTRAINT `ca_custom_form_fields_chk_2` CHECK (json_valid(`validation_rules`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_custom_form_fields`
--

LOCK TABLES `ca_custom_form_fields` WRITE;
/*!40000 ALTER TABLE `ca_custom_form_fields` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_custom_form_fields` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_custom_form_responses`
--

DROP TABLE IF EXISTS `ca_custom_form_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_custom_form_responses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `form_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned DEFAULT NULL,
  `visitor_id` bigint unsigned DEFAULT NULL,
  `response_reference` varchar(100) NOT NULL,
  `submitted_by` bigint unsigned DEFAULT NULL,
  `response_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `submitted_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('SUBMITTED','UNDER_REVIEW','APPROVED','REJECTED') DEFAULT 'SUBMITTED',
  `remarks` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_response_reference` (`response_reference`),
  KEY `idx_form` (`form_id`),
  KEY `idx_member` (`member_id`),
  KEY `idx_visitor` (`visitor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_submitted_at` (`submitted_at`),
  CONSTRAINT `ca_custom_form_responses_chk_1` CHECK (json_valid(`response_data`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_custom_form_responses`
--

LOCK TABLES `ca_custom_form_responses` WRITE;
/*!40000 ALTER TABLE `ca_custom_form_responses` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_custom_form_responses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_custom_forms`
--

DROP TABLE IF EXISTS `ca_custom_forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_custom_forms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text,
  `form_type` enum('MEMBERSHIP','VISITOR','WORKER','VOLUNTEER','BAPTISM','FOUNDATION_CLASS','CUSTOM') DEFAULT 'CUSTOM',
  `is_active` tinyint(1) DEFAULT '1',
  `allow_multiple_submissions` tinyint(1) DEFAULT '0',
  `publish_start` datetime DEFAULT NULL,
  `publish_end` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_custom_forms_org` (`organization_id`),
  KEY `idx_custom_forms_branch` (`branch_id`),
  KEY `idx_custom_forms_type` (`form_type`),
  KEY `idx_custom_forms_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_custom_forms`
--

LOCK TABLES `ca_custom_forms` WRITE;
/*!40000 ALTER TABLE `ca_custom_forms` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_custom_forms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_department_members`
--

DROP TABLE IF EXISTS `ca_department_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_department_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `role` enum('HEAD','ASSISTANT_HEAD','SECRETARY','TREASURER','MEMBER') DEFAULT 'MEMBER',
  `joined_at` date DEFAULT NULL,
  `status` enum('ACTIVE','INACTIVE','LEFT') DEFAULT 'ACTIVE',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_department_member` (`department_id`,`member_id`),
  KEY `idx_department` (`department_id`),
  KEY `idx_member` (`member_id`),
  KEY `idx_role` (`role`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_department_members`
--

LOCK TABLES `ca_department_members` WRITE;
/*!40000 ALTER TABLE `ca_department_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_department_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_departments`
--

DROP TABLE IF EXISTS `ca_departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `description` text,
  `leader_member_id` bigint unsigned DEFAULT NULL,
  `meeting_day` enum('SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY') DEFAULT NULL,
  `meeting_time` time DEFAULT NULL,
  `meeting_location` varchar(255) DEFAULT NULL,
  `status` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_department_name` (`organization_id`,`branch_id`,`name`),
  KEY `fk_departments_leader` (`leader_member_id`),
  KEY `idx_department_branch` (`branch_id`),
  KEY `idx_department_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_departments`
--

LOCK TABLES `ca_departments` WRITE;
/*!40000 ALTER TABLE `ca_departments` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_member_addresses`
--

DROP TABLE IF EXISTS `ca_member_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_member_addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `address_type` enum('HOME','WORK','MAILING','OTHER') DEFAULT 'HOME',
  `address_line_1` varchar(255) NOT NULL,
  `address_line_2` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_member_address` (`member_id`),
  KEY `idx_city` (`city`),
  KEY `idx_state` (`state`),
  KEY `idx_country` (`country`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_member_addresses`
--

LOCK TABLES `ca_member_addresses` WRITE;
/*!40000 ALTER TABLE `ca_member_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_member_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_member_contacts`
--

DROP TABLE IF EXISTS `ca_member_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_member_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `contact_type` enum('EMERGENCY','NEXT_OF_KIN','SPOUSE','PARENT','GUARDIAN','CHILD','SIBLING','OTHER') NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `relationship` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text,
  `is_primary` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_member_contact` (`member_id`),
  KEY `idx_contact_type` (`contact_type`),
  KEY `idx_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_member_contacts`
--

LOCK TABLES `ca_member_contacts` WRITE;
/*!40000 ALTER TABLE `ca_member_contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_member_contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_member_notes`
--

DROP TABLE IF EXISTS `ca_member_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_member_notes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `note_type` enum('GENERAL','PASTORAL','COUNSELLING','DISCIPLINE','FOLLOW_UP','PRAYER','CONFIDENTIAL') DEFAULT 'GENERAL',
  `title` varchar(200) DEFAULT NULL,
  `note` text NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `is_private` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_member_notes_member` (`member_id`),
  KEY `idx_member_notes_type` (`note_type`),
  KEY `idx_member_notes_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_member_notes`
--

LOCK TABLES `ca_member_notes` WRITE;
/*!40000 ALTER TABLE `ca_member_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_member_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_member_profiles`
--

DROP TABLE IF EXISTS `ca_member_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_member_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned NOT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `state_of_origin` varchar(100) DEFAULT NULL,
  `local_government` varchar(100) DEFAULT NULL,
  `residential_status` enum('OWNER','TENANT','FAMILY','OTHER') DEFAULT NULL,
  `education_level` varchar(100) DEFAULT NULL,
  `profession` varchar(150) DEFAULT NULL,
  `employer` varchar(200) DEFAULT NULL,
  `workplace_address` text,
  `baptism_status` enum('NOT_BAPTIZED','WATER_BAPTIZED','HOLY_GHOST_BAPTIZED','BOTH') DEFAULT 'NOT_BAPTIZED',
  `born_again` tinyint(1) DEFAULT '0',
  `salvation_date` date DEFAULT NULL,
  `foundation_class_completed` tinyint(1) DEFAULT '0',
  `foundation_completion_date` date DEFAULT NULL,
  `worker_status` tinyint(1) DEFAULT '0',
  `ordination_status` varchar(100) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `medical_notes` text,
  `special_needs` text,
  `bio` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_member_profile` (`member_id`),
  KEY `idx_worker_status` (`worker_status`),
  KEY `idx_foundation_completed` (`foundation_class_completed`),
  KEY `idx_baptism_status` (`baptism_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_member_profiles`
--

LOCK TABLES `ca_member_profiles` WRITE;
/*!40000 ALTER TABLE `ca_member_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_member_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_member_tags`
--

DROP TABLE IF EXISTS `ca_member_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_member_tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `tag_name` varchar(100) NOT NULL,
  `tag_color` varchar(20) DEFAULT NULL,
  `description` text,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_member_tag` (`member_id`,`tag_name`),
  KEY `idx_member_tags_org` (`organization_id`),
  KEY `idx_member_tags_member` (`member_id`),
  KEY `idx_member_tags_name` (`tag_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_member_tags`
--

LOCK TABLES `ca_member_tags` WRITE;
/*!40000 ALTER TABLE `ca_member_tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_member_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_members`
--

DROP TABLE IF EXISTS `ca_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `membership_category_id` bigint unsigned NOT NULL,
  `membership_number` varchar(50) DEFAULT NULL,
  `title` varchar(20) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `gender` enum('MALE','FEMALE') NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `marital_status` enum('SINGLE','MARRIED','DIVORCED','WIDOWED','SEPARATED') DEFAULT 'SINGLE',
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) NOT NULL,
  `occupation` varchar(150) DEFAULT NULL,
  `date_joined` date DEFAULT NULL,
  `date_baptized` date DEFAULT NULL,
  `membership_status` enum('VISITOR','PENDING','ACTIVE','INACTIVE','TRANSFERRED','SUSPENDED','DECEASED') DEFAULT 'PENDING',
  `profile_photo` varchar(255) DEFAULT NULL,
  `qr_code` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_membership_number` (`membership_number`),
  KEY `idx_members_org` (`organization_id`),
  KEY `idx_members_branch` (`branch_id`),
  KEY `idx_members_category` (`membership_category_id`),
  KEY `idx_members_status` (`membership_status`),
  KEY `idx_members_phone` (`phone`),
  KEY `idx_members_email` (`email`),
  KEY `idx_members_name` (`last_name`,`first_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_members`
--

LOCK TABLES `ca_members` WRITE;
/*!40000 ALTER TABLE `ca_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_membership_categories`
--

DROP TABLE IF EXISTS `ca_membership_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_membership_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `color` varchar(20) DEFAULT NULL,
  `sort_order` int DEFAULT '0',
  `is_default` tinyint(1) DEFAULT '0',
  `status` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_membership_category` (`organization_id`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_membership_categories`
--

LOCK TABLES `ca_membership_categories` WRITE;
/*!40000 ALTER TABLE `ca_membership_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_membership_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ca_visitor_records`
--

DROP TABLE IF EXISTS `ca_visitor_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ca_visitor_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `gender` enum('MALE','FEMALE') NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text,
  `date_of_birth` date DEFAULT NULL,
  `marital_status` enum('SINGLE','MARRIED','DIVORCED','WIDOWED','SEPARATED') DEFAULT 'SINGLE',
  `occupation` varchar(150) DEFAULT NULL,
  `first_visit_date` date NOT NULL,
  `invited_by_member_id` bigint unsigned DEFAULT NULL,
  `visit_purpose` varchar(255) DEFAULT NULL,
  `follow_up_status` enum('PENDING','CONTACTED','VISITED','CONVERTED','CLOSED') DEFAULT 'PENDING',
  `converted_member_id` bigint unsigned DEFAULT NULL,
  `remarks` text,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_visitor_invited_by` (`invited_by_member_id`),
  KEY `fk_visitor_converted_member` (`converted_member_id`),
  KEY `idx_visitor_org` (`organization_id`),
  KEY `idx_visitor_branch` (`branch_id`),
  KEY `idx_visitor_phone` (`phone`),
  KEY `idx_visitor_email` (`email`),
  KEY `idx_follow_up_status` (`follow_up_status`),
  KEY `idx_first_visit` (`first_visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ca_visitor_records`
--

LOCK TABLES `ca_visitor_records` WRITE;
/*!40000 ALTER TABLE `ca_visitor_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `ca_visitor_records` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 13:09:13
