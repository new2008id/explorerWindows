-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: explorer
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `file`
--

DROP TABLE IF EXISTS `file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `file` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `folder_id` int(11) NOT NULL,
  `size` int(11) NOT NULL DEFAULT 0,
  `extension` varchar(10) NOT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_file_folder_idx` (`folder_id`),
  KEY `fk_file_created_by_idx` (`created_by`),
  CONSTRAINT `fk_file_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_file_folder` FOREIGN KEY (`folder_id`) REFERENCES `folder` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=109 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `file`
--

LOCK TABLES `file` WRITE;
/*!40000 ALTER TABLE `file` DISABLE KEYS */;
INSERT INTO `file` VALUES (84,'laserJet 1010.jpg','aV7xc-B9qxS2efYe.jpg',287,60350,'jpg','image/jpeg',1757068049,1,NULL,NULL,NULL,NULL),(98,'evgene (1).jpg','GwpSwwKy7n_kbOE-.jpg',304,325647,'jpg','image/jpeg',1757330626,18,NULL,NULL,NULL,NULL),(108,'eventnt_1_3.zip','tpVJkneVc8oaWAXW.zip',287,59245,'zip','application/x-zip-compressed',1757419424,1,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `file` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `folder`
--

DROP TABLE IF EXISTS `folder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `folder` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `path` varchar(4000) NOT NULL,
  `original_path` varchar(4000) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_folder_parent_idx` (`parent_id`),
  KEY `fk_folder_created_by_idx` (`created_by`),
  KEY `idx_folder_path` (`path`(255)),
  CONSTRAINT `fk_folder_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_folder_parent` FOREIGN KEY (`parent_id`) REFERENCES `folder` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=311 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `folder`
--

LOCK TABLES `folder` WRITE;
/*!40000 ALTER TABLE `folder` DISABLE KEYS */;
INSERT INTO `folder` VALUES (3,'Корневая папка',NULL,'/',NULL,1755697459,1,NULL,NULL,NULL,NULL),(287,'users',3,'/users/',NULL,1756902294,1,1757329005,1,NULL,NULL),(296,'ekramskov',3,'/ekramskov/',NULL,1756906288,1,NULL,NULL,NULL,NULL),(299,'dborisenko',3,'/dborisenko/',NULL,1756986523,1,NULL,NULL,NULL,NULL),(304,'222',296,'/ekramskov/222/',NULL,1757330592,18,1757338581,18,NULL,NULL),(306,'dsarana',3,'/dsarana/',NULL,1757335793,1,NULL,NULL,NULL,NULL),(309,'123',296,'/ekramskov/123/',NULL,1757338574,18,NULL,NULL,NULL,NULL),(310,'1',296,'/ekramskov/1/',NULL,1757399087,18,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `folder` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group`
--

DROP TABLE IF EXISTS `group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group`
--

LOCK TABLES `group` WRITE;
/*!40000 ALTER TABLE `group` DISABLE KEYS */;
INSERT INTO `group` VALUES (1,'Администраторы','Полный доступ ко всей системе',1755690470,1),(2,'Пользователи','Обычные пользователи системы',1755690470,1),(5,'Все пользователи','Базовая группа для всех пользователей системы',1756381520,1),(6,'Техническая группа редактирования','Группа с правами на редактирование контента',1756381520,1),(11,'ekramskov','Группа Для Крамскова Евгения Сергеевича',1756906266,1),(12,'Доступ к users','Для доступа к users',1756985878,1),(13,'для Сарана Дениса Вячеславовича','Доступ для dsarana',1757332062,1);
/*!40000 ALTER TABLE `group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_folder_permission`
--

DROP TABLE IF EXISTS `group_folder_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `group_folder_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `folder_id` int(11) NOT NULL,
  `permission` enum('read','write','full') NOT NULL DEFAULT 'read',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_group_folder` (`group_id`,`folder_id`),
  KEY `fk_group_permission_folder_idx` (`folder_id`),
  CONSTRAINT `fk_group_permission_folder` FOREIGN KEY (`folder_id`) REFERENCES `folder` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_group_permission_group` FOREIGN KEY (`group_id`) REFERENCES `group` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=570 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_folder_permission`
--

LOCK TABLES `group_folder_permission` WRITE;
/*!40000 ALTER TABLE `group_folder_permission` DISABLE KEYS */;
INSERT INTO `group_folder_permission` VALUES (2,1,1,'full'),(95,1,3,'full'),(98,6,3,'read'),(523,12,3,'read'),(524,12,287,'full'),(526,12,296,'full'),(535,5,3,'read'),(536,5,287,'read'),(546,2,3,'read'),(547,2,287,'read'),(550,2,296,'read'),(552,2,299,'read'),(553,2,304,'read'),(559,13,3,'read'),(561,13,296,'read'),(563,13,299,'read'),(564,13,304,'read'),(565,2,306,'full'),(566,11,3,'read'),(567,11,296,'full'),(568,11,304,'full'),(569,11,309,'full');
/*!40000 ALTER TABLE `group_folder_permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migration`
--

DROP TABLE IF EXISTS `migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migration`
--

LOCK TABLES `migration` WRITE;
/*!40000 ALTER TABLE `migration` DISABLE KEYS */;
INSERT INTO `migration` VALUES ('m000000_000000_base',1755697356),('m250828_113555_add_default_groups',1756381520),('m250828_114313_add_default_groups',1756381520),('m250828_123823_init_permissions',1756384893),('m250828_124311_add_default_groups',1756385340),('m250829_050631_fix_existing_folders_permissions',1756444034);
/*!40000 ALTER TABLE `migration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username_UNIQUE` (`username`),
  UNIQUE KEY `email_UNIQUE` (`email`),
  UNIQUE KEY `password_reset_token_UNIQUE` (`password_reset_token`),
  KEY `fk_user_group_idx` (`group_id`),
  CONSTRAINT `fk_user_group` FOREIGN KEY (`group_id`) REFERENCES `group` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','some_random_generated_auth_key_h','$2y$13$7tWTbGJaXLAGzMs..KLSx.uh4EPIaP60PyI6HGsiK3AGdgfEUhwC2',NULL,'admin@example.com',10,1755690563,1755693906,'Администратор Системы',1),(5,'aburnaev','AS706B2dEuXaNeQWflMB1JPJ8vpUeD8b','$2y$13$oUyCP5wwnspO161S3whsd.weK/X1XO8OTPJ0.p54iza8Sx1OUV9lW',NULL,'aburnaev@test.ru',10,1756384021,1756905809,'Бурнаев Андрей Николаевич',2),(18,'ekramskov','lBFqE5ZNxSs6Bogddc2NRG_hmjZ8Nf8l','$2y$13$ROAoGnzAzmvOOiFtSkQOQ.znxc6PbTaEsIvQHpPpGGgnbXe6WBLiW',NULL,'ekramskov@test.ru',10,1756906181,1756906339,'Крамсков Евгений Сергеевич',11),(20,'dborisenko','eadi9RPIUMuTscoh13opcI_qmF9DonKq','$2y$13$YiXrGagQIFG.o83YmY6e9.Fyg2VB9dwqlEM/KeFxkwienVfJ941yq',NULL,'dborisenko@test.ru',10,1756986523,1756986523,'Борисенко Дмитрий Александрович',2),(22,'dsarana','-wEgvEkNbAYItzOk7IodvHFG156R7ozU','$2y$13$QI2lWPLJq2hkWTdTCl4tr.mRbxVCKZV95rNv8bB0JEO0.AK0SMZ4.',NULL,'dsarana@gmail.com',10,1757335793,1757335793,'Сарана Денис Вячеславович',2);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-10  8:58:44
