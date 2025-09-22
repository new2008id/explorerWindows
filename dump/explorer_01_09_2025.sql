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
  PRIMARY KEY (`id`),
  KEY `fk_file_folder_idx` (`folder_id`),
  KEY `fk_file_created_by_idx` (`created_by`),
  CONSTRAINT `fk_file_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_file_folder` FOREIGN KEY (`folder_id`) REFERENCES `folder` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `file`
--

LOCK TABLES `file` WRITE;
/*!40000 ALTER TABLE `file` DISABLE KEYS */;
INSERT INTO `file` VALUES (52,'Заявление.docx',NULL,206,14653,'docx','application/vnd.openxmlformats-officedocument.wordprocessingml.document',1756445101,1,1756370574,1,NULL),(58,'readme_en.txt','r8iYsxl_ke5wvkM_.txt',257,7368,'txt','text/plain',1756446500,1,NULL,NULL,NULL),(59,'readme_en.txt',NULL,258,7368,'txt','text/plain',1756463002,1,NULL,NULL,NULL),(60,'readme_en (1).txt','GerHLanenFvayG3k.txt',258,7368,'txt','text/plain',1756463036,1,NULL,NULL,NULL),(61,'Заявление.docx',NULL,259,14653,'docx','application/vnd.openxmlformats-officedocument.wordprocessingml.document',1756468158,1,1756370574,1,NULL),(62,'1.jpg','nrI5Adb640B7WPxQ.jpg',3,1685372,'jpg','image/jpeg',1756705545,1,NULL,NULL,NULL),(63,'readme_en.txt',NULL,272,7368,'txt','text/plain',1756705585,1,NULL,NULL,NULL),(64,'readme_en (1).txt',NULL,272,7368,'txt','text/plain',1756705585,1,NULL,NULL,NULL),(65,'1.jpg','Dr2nWEdPqTUu93ml.jpg',273,745294,'jpg','image/jpeg',1756714576,1,1756714585,1,NULL),(66,'1 (1).jpg','GvZKXI6vT4I2PT_w.jpg',273,745294,'jpg','image/jpeg',1756714600,1,1756714585,1,NULL);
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
  `created_at` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_folder_parent_idx` (`parent_id`),
  KEY `fk_folder_created_by_idx` (`created_by`),
  KEY `idx_folder_path` (`path`(255)),
  CONSTRAINT `fk_folder_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_folder_parent` FOREIGN KEY (`parent_id`) REFERENCES `folder` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=274 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `folder`
--

LOCK TABLES `folder` WRITE;
/*!40000 ALTER TABLE `folder` DISABLE KEYS */;
INSERT INTO `folder` VALUES (3,'Корневая папка',NULL,'/',1755697459,1,NULL,NULL),(71,'test',NULL,'/test/',1756106595,1,NULL,NULL),(72,'temp',NULL,'/temp/',1756118850,1,NULL,NULL),(73,'1234',72,'/temp/1234/',1756118858,1,NULL,NULL),(206,'13241341111',3,'/13241341111/',1756295811,1,1756363441,1),(207,'12',206,'/1324134/12/',1756295811,1,1756361841,1),(208,'2',207,'/2 (6)_test (2) (2)/1/2/',1756295811,1,1756294156,1),(209,'4',206,'/2 (6)_test (2) (2)/4/',1756295811,1,NULL,NULL),(212,'111',206,'/1324134/111/',1756297642,1,NULL,NULL),(215,'test',206,'/1324134/test/',1756298162,1,NULL,NULL),(216,'123',215,'/1324134/test/123/',1756298174,1,NULL,NULL),(217,'234',215,'/1324134/test/234/',1756298184,1,NULL,NULL),(218,'456',215,'/1324134/test/456/',1756298187,1,NULL,NULL),(220,'test',207,'/2 (6)_test (2) (2)/1/test/',1756298892,1,NULL,NULL),(221,'test_1',207,'/2 (6)_test (2) (2)/1/test_1/',1756298897,1,NULL,NULL),(222,'test_2',207,'/2 (6)_test (2) (2)/1/test_2/',1756298902,1,NULL,NULL),(257,'12',3,'/12/',1756445505,1,1756445511,1),(258,'12 (1)',3,'/12 (1)/',1756463002,1,1756445511,1),(259,'13241341111 (1)',3,'/13241341111 (1)/',1756468158,1,1756363441,1),(260,'12',259,'/13241341111 (1)/12/',1756468158,1,1756361841,1),(261,'2',260,'/13241341111 (1)/12/2/',1756468158,1,1756294156,1),(262,'test',260,'/13241341111 (1)/12/test/',1756468158,1,NULL,NULL),(263,'test_1',260,'/13241341111 (1)/12/test_1/',1756468158,1,NULL,NULL),(264,'test_2',260,'/13241341111 (1)/12/test_2/',1756468158,1,NULL,NULL),(265,'4',259,'/13241341111 (1)/4/',1756468158,1,NULL,NULL),(266,'111',259,'/13241341111 (1)/111/',1756468158,1,NULL,NULL),(267,'test',259,'/13241341111 (1)/test/',1756468158,1,NULL,NULL),(268,'123',267,'/13241341111 (1)/test/123/',1756468158,1,NULL,NULL),(269,'234',267,'/13241341111 (1)/test/234/',1756468158,1,NULL,NULL),(270,'456',267,'/13241341111 (1)/test/456/',1756468158,1,NULL,NULL),(271,'1234',3,'/1234/',1756705572,1,NULL,NULL),(272,'12 (1) (1)',3,'/12 (1) (1)/',1756705585,1,1756445511,1),(273,'111',3,'/111/',1756714562,1,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group`
--

LOCK TABLES `group` WRITE;
/*!40000 ALTER TABLE `group` DISABLE KEYS */;
INSERT INTO `group` VALUES (1,'Администраторы','Полный доступ ко всей системе',1755690470,1),(2,'Пользователи','Обычные пользователи системы',1755690470,1),(5,'Все пользователи','Базовая группа для всех пользователей системы',1756381520,1),(6,'Техническая группа редактирования','Группа с правами на редактирование контента',1756381520,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=401 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_folder_permission`
--

LOCK TABLES `group_folder_permission` WRITE;
/*!40000 ALTER TABLE `group_folder_permission` DISABLE KEYS */;
INSERT INTO `group_folder_permission` VALUES (2,1,1,'full'),(6,1,71,'full'),(7,1,72,'full'),(8,1,73,'full'),(12,1,207,'full'),(13,1,208,'full'),(14,1,209,'full'),(15,1,212,'full'),(18,1,215,'full'),(19,1,216,'full'),(20,1,217,'full'),(21,1,218,'full'),(22,1,220,'full'),(23,1,221,'full'),(24,1,222,'full'),(84,1,206,'full'),(95,1,3,'full'),(97,5,3,'read'),(98,6,3,'read'),(380,2,3,'read'),(382,2,212,'read'),(383,2,207,'read'),(384,2,215,'read'),(385,2,216,'read'),(386,2,217,'read'),(387,2,218,'read'),(388,2,206,'read'),(389,2,208,'read'),(390,2,221,'read'),(391,2,222,'read'),(392,2,220,'read'),(393,2,209,'read'),(398,2,72,'read'),(399,2,73,'read'),(400,2,71,'read');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','some_random_generated_auth_key_h','$2y$13$7tWTbGJaXLAGzMs..KLSx.uh4EPIaP60PyI6HGsiK3AGdgfEUhwC2',NULL,'admin@example.com',10,1755690563,1755693906,'Администратор Системы',1),(5,'aburnaev','AS706B2dEuXaNeQWflMB1JPJ8vpUeD8b','$2y$13$XTiovtDCEz0DdskbDX2qdu.n8hrK7Zo88/oY4lLx0SaeasibSQxYu',NULL,'aburnaev@test.ru',10,1756384021,1756388532,'Бурнаев Андрей Николаевич',2),(6,'test','KaR5hH0Cnvbj72oADxewIxWZBIqj8Osk','$2y$13$8nZlNkmfTvK8JnHfnJNEO.sQ4KsuIxgrBRfoEKkZNg9LS.KkYzjTC',NULL,'test',10,1756388593,1756388593,'test',2);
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

-- Dump completed on 2025-09-01 11:20:24
