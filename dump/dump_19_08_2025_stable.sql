-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: untitled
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
-- Table structure for table `computer`
--

DROP TABLE IF EXISTS `computer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `computer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `network_name` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `initial_cost` decimal(10,2) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'На складе',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `idx-computer-user_id` (`user_id`),
  CONSTRAINT `fk-computer-user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `computer`
--

LOCK TABLES `computer` WRITE;
/*!40000 ALTER TABLE `computer` DISABLE KEYS */;
INSERT INTO `computer` VALUES (5,'5431000','Компьютер','AFORIS',9,0.00,'2025-07-23','Приемная','Установлен','2025-07-23 13:12:35','2025-07-23 13:12:35'),(6,'11111115','Компьютер','IT-SARANA',1,0.00,'2025-07-24','Кабинет службы по информационным технологиям','Установлен','2025-07-24 06:56:45','2025-07-24 06:56:53'),(7,'935100','Компьютер','BARIBIN-D-A',10,4559.41,'2025-07-28','каб. №54','Установлен','2025-07-28 11:59:22','2025-07-28 11:59:22'),(8,'7424000','Компьютер','DAVIDENKO-O-L',11,4553.00,'2025-07-29','каб. №21 (Новое здание)','Установлен','2025-07-29 06:12:03','2025-07-29 06:12:03'),(9,'5429000','Компьютер','LESCHENKO-E-S',13,4055.00,'2025-07-29','Кабинет №21','Установлен','2025-07-29 09:02:18','2025-07-29 09:02:18'),(10,'8184000','Компьютер','SHATALOV-O-A',15,1533.50,'2025-07-29','каб. Нач. СВЛ на территории механического цеха','Установлен','2025-07-29 09:46:13','2025-07-29 11:00:19'),(11,'214000','Компьютер','TKACH-L-G',16,2147.51,'2025-08-06','Управление №2 каб. СОТ','Установлен','2025-08-06 05:14:35','2025-08-06 05:14:35'),(14,'1204000','Компьютер','EXAMINE-SOT',NULL,2445.46,'2025-08-07','Управление №2 каб. СОТ','Установлен','2025-08-07 10:45:09','2025-08-07 10:45:09'),(44,'413000','Компьютер','ABURNAEV',NULL,8536.17,'2025-08-11','Кабинет начальника подразделения службы программного сопровождения','На складе','2025-08-11 12:24:15','2025-08-11 12:24:15'),(49,'4339000','computer','FOMIN',21,4210.05,'2025-08-14','Кабинет №30','Установлен','2025-08-14 07:11:28','2025-08-14 11:35:48'),(52,'1234567890','computer','IT-TEST',NULL,0.00,'2025-08-18','Кабинет начальника подразделения службы программного сопровождения','Установлен','2025-08-18 07:29:46','2025-08-18 10:53:11');
/*!40000 ALTER TABLE `computer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document`
--

DROP TABLE IF EXISTS `document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `number` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `type` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `equipment_id` int(11) DEFAULT NULL,
  `equipment_type` varchar(50) DEFAULT NULL,
  `content` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk-document-created_by` (`created_by`),
  KEY `fk-document-equipment_id` (`equipment_id`),
  CONSTRAINT `fk-document-created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document`
--

LOCK TABLES `document` WRITE;
/*!40000 ALTER TABLE `document` DISABLE KEYS */;
INSERT INTO `document` VALUES (12,'DOC-2025-000001','2025-08-13','new_computer','test',1,'2025-08-13 12:54:17',NULL,NULL,NULL),(13,'DOC-2025-000013','2025-08-13','install_gpu','',1,'2025-08-13 12:57:04',NULL,'computer',NULL),(14,'DOC-2025-000014','2025-08-13','install_hdd','',1,'2025-08-13 13:21:51',NULL,'computer',NULL),(15,'DOC-2025-000015','2025-08-13','install_hdd','Для Бурнаева',1,'2025-08-13 13:23:08',44,'computer',NULL),(16,'DOC-2025-000016','2025-08-13','install_sound','',1,'2025-08-13 13:29:58',NULL,'computer',NULL),(87,'DOC-2025-000017','2025-08-19','install_new_printer','',1,'2025-08-19 08:33:21',52,'computer','{\"action\":\"new_printer_install\",\"printer_id\":39,\"computer_id\":52}'),(88,'DOC-2025-000088','2025-08-19','new_printer','',1,'2025-08-19 08:49:21',40,'printer','{\"printer_id\":40}'),(89,'DOC-2025-000089','2025-08-19','install_printer_to_computer','Подтвержденный документ по установки принтера',1,'2025-08-19 08:50:13',52,'computer','{\"action\":\"printer_install_to_computer\",\"printer_id\":40,\"to_computer_id\":52}'),(90,'DOC-2025-000090','2025-08-19','install_printer_to_computer','',1,'2025-08-19 08:53:42',52,'computer','{\"action\":\"printer_install_to_computer\",\"printer_id\":14,\"to_computer_id\":52}'),(91,'DOC-2025-000091','2025-08-19','install_printer_to_computer','',1,'2025-08-19 10:18:42',52,'computer','{\"action\":\"printer_install_to_computer\",\"printer_id\":40,\"to_computer_id\":52}');
/*!40000 ALTER TABLE `document` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipment_category`
--

DROP TABLE IF EXISTS `equipment_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipment_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipment_category`
--

LOCK TABLES `equipment_category` WRITE;
/*!40000 ALTER TABLE `equipment_category` DISABLE KEYS */;
INSERT INTO `equipment_category` VALUES (1,'Компьютеры','2025-07-15 11:42:59'),(2,'Мониторы','2025-07-15 11:42:59'),(3,'Принтеры','2025-07-15 11:42:59'),(4,'Сканеры','2025-07-15 11:42:59'),(5,'ИБП','2025-07-15 11:42:59'),(6,'МФУ','2025-07-15 11:42:59'),(7,'Устройства связи','2025-07-15 11:42:59');
/*!40000 ALTER TABLE `equipment_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mfu`
--

DROP TABLE IF EXISTS `mfu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mfu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `manufacturer` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `copy_speed` decimal(10,2) DEFAULT NULL,
  `power_consumption` decimal(10,2) DEFAULT NULL,
  `scanner_type` varchar(100) DEFAULT NULL,
  `max_scan_resolution` varchar(20) DEFAULT NULL,
  `connection_interface` varchar(100) DEFAULT NULL,
  `printer_type` varchar(100) DEFAULT NULL,
  `printing_element` varchar(100) DEFAULT NULL,
  `paper_format` varchar(100) DEFAULT NULL,
  `printer_resolution` varchar(50) DEFAULT NULL,
  `duplex_printing` tinyint(1) DEFAULT 0,
  `fax_number` varchar(50) DEFAULT NULL,
  `initial_price` decimal(10,2) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `responsible_person_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `idx-mfu-responsible_person_id` (`responsible_person_id`),
  KEY `idx-mfu-user_id` (`user_id`),
  CONSTRAINT `fk-mfu-responsible_person_id` FOREIGN KEY (`responsible_person_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk-mfu-user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mfu`
--

LOCK TABLES `mfu` WRITE;
/*!40000 ALTER TABLE `mfu` DISABLE KEYS */;
INSERT INTO `mfu` VALUES (2,'7406000','','Hewlett Packard','Laser Jet M2727nf',26.00,410.00,'Планшетный','1200x1200','Ethernet','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',7891.00,'2025-08-07',1,14,NULL,'Каб. Нач. сл. ПС на территории мех. Цеха','diOjJZQw5hNYlOBVgPgnYQrB91aVOgCE.jpg','2025-08-07 12:18:43','2025-08-07 12:18:43'),(3,'5476000','CNDT833HQ3','Hewlett Packard','Laser Jet M2727nf',26.00,0.00,'Планшетный','1200x1200','Ethernet','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',4022.12,'2025-08-07',1,12,NULL,'каб. ОМТС на территории автоколонны','H_6q1HnjO1PS7ozF28DTINCaPidiWm39.jpg','2025-08-07 12:23:30','2025-08-07 12:23:30'),(4,'3723100','','Hewlett Packard','Laser Jet 3052',18.00,0.00,'','','','Лазерный','Картридж Q2612A( №12A)','A4','',0,'',1654.00,'2025-08-07',1,12,17,'каб.№2 СОТ','Q7XTFomBXclDfhyb98DiLVqFmbemkUCu.jpg','2025-08-07 12:25:40','2025-08-07 12:31:19'),(5,'5477000','CNDT7CTH5L','Hewlett Packard','Laser Jet M2727nf',26.00,0.00,'Планшетный','1200x1200','USB','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',4022.12,'2025-08-07',1,NULL,NULL,'каб. Техника на территории автоколонны','Leqq_5x3m6s_T6r-mh67FwGkQ2eqRWws.jpg','2025-08-07 12:41:06','2025-08-07 12:41:06'),(6,'7178000','S6309320041','Gestetner','afcio sp1100S',20.00,450.00,'Ручной','600 x 2400','USB','','','A4','600 x 600 dpi, 1200 x 600 dpi',0,'',NULL,'2025-08-07',2,NULL,12,'Кабинет кассы',NULL,'2025-08-07 13:16:18','2025-08-07 13:16:18'),(7,'7405000','','Hewlett Packard','Laser Jet M2727nf',26.00,410.00,'Планшетный','1200x1200','USB','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',7891.00,'2025-08-07',1,18,NULL,'каб. Нач. Молодогвардейской гр. ПС',NULL,'2025-08-07 13:19:10','2025-08-07 13:19:36'),(8,'7411000','','Hewlett Packard','Laser Jet M2727nf',26.00,410.00,'Планшетный','1200x1200','USB','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',7891.00,'2025-08-07',0,19,NULL,'ПС Лутугинская-35','rx7EAB3QQn8wM1Q8GDpkUSmdt5YiTDEN.jpg','2025-08-07 13:22:24','2025-08-07 13:22:51'),(9,'7412000','','Hewlett Packard','Laser Jet M2727nf',26.00,410.00,'Планшетный','1200x1200','USB','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',7891.00,'2025-08-07',1,20,NULL,'каб. Нач Свердловской гр.ПС','vK5E6F9EaCvCrRiqh6iqZvoC6ec8EBVz.jpg','2025-08-07 13:25:18','2025-08-07 13:25:31'),(10,'7415000','','Hewlett Packard','Laser Jet M2727nf',26.00,410.00,'Планшетный','1200x1200','','Лазерный','Картридж Q7553A, Q7553X (экономичный)','A4','1200x1200',1,'да',7891.00,'2025-08-07',0,NULL,NULL,'ПС Должанка',NULL,'2025-08-07 13:26:51','2025-08-07 13:26:51');
/*!40000 ALTER TABLE `mfu` ENABLE KEYS */;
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
INSERT INTO `migration` VALUES ('m000000_000000_base',1752579778),('m250715_110101_create_computers_table',1752579779),('m250715_110606_create_equipment_categories',1752579779),('m250715_110740_create_documents_table',1752579780),('m250715_112227_create_monitors_table',1752579780),('m250715_123425_create_user_table',1752583512),('m250716_091721_create_mol_table',1752658015),('m250716_102959_create_system_unit_details_table',1752662201),('m250716_114910_create_system_unit_storages_table',1752666597),('m250716_115630_add_serial_numbers_to_system_unit_details',1752667029),('m250716_120255_add_missing_fields_to_system_unit',1752667407),('m250716_121442_create_system_unit_storages_table',1752668149),('m250721_115717_add_monitor_fields',1753099148),('m250724_071915_create_printers_table',1753341607),('m250729_063718_create_scanners_table',1753771522),('m250730_100341_create_ups_table',1753872135),('m250730_100511_create_ups_device_table',1753872136),('m250801_111122_add_photo_to_ups_table',1754046716),('m250805_070946_create_ups_table',1754378069),('m250805_071037_create_ups_device_table',1754378070),('m250805_072827_create_ups_device_table',1754378989),('m250807_114649_create_mfu_table',1754567263),('m250808_064004_create_network_device_table',1754635539),('m250808_105227_add_fields_to_document',1754650396),('m250811_063628_add_comment_to_document',1754894637),('m250811_100525_add_to_system_unit_details_video',1754906900),('m250811_114151_add_hdd_fields',1754912891),('m250811_121423_add_sound_card_fields',1754914685),('m250811_123955_add_sound_card_fields_test',1754916298),('m250812_050239_add_fields_to_document',1754975310),('m250812_061141_add_comment_to_document',1754979960),('m250812_125417_add_motherboard_bios_fields',1755003520),('m250814_063543_add_network_fields',1755153380),('m250815_083133_update_tables_monitor',1755246772);
/*!40000 ALTER TABLE `migration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mol`
--

DROP TABLE IF EXISTS `mol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mol` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `computer_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `division` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk-mol-computer_id` (`computer_id`),
  CONSTRAINT `fk-mol-computer_id` FOREIGN KEY (`computer_id`) REFERENCES `computer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mol`
--

LOCK TABLES `mol` WRITE;
/*!40000 ALTER TABLE `mol` DISABLE KEYS */;
INSERT INTO `mol` VALUES (2,5,'Титаренко Кристина Владимировна','0','0','0',NULL,NULL),(3,7,'Боровик Виталий Федорович','Начальник','Краснодонский регион','Подразделение службы телекоммуникаций',NULL,NULL),(4,8,'Олейникова Тамара Ивановна','Начальник группы','Краснодонский РЭС','Группа хозяйственного обслуживания',NULL,NULL),(5,9,'Олейникова Тамара Ивановна','Начальник группы','Краснодонский РЭС','Группа хозяйственного обслуживания',NULL,NULL),(6,10,'Поляков Виталий Александрович','Начальник','Краснодонский регион','Подразделение по обслуживанию линий 35Кв и выше',NULL,NULL),(7,14,'Олейникова Тамара Ивановна','Начальник группы','Краснодонский РЭС','Группа хозяйственного обслуживания',NULL,NULL),(8,49,'Бурнаев Андрей Николаевич','Начальник подразделения','Краснодонский регион','Подразделение службы программного сопровождения',NULL,NULL);
/*!40000 ALTER TABLE `mol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `monitor`
--

DROP TABLE IF EXISTS `monitor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `monitor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `manufacturer` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `diagonal` decimal(4,1) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `computer_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'На складе',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `resolution` varchar(255) DEFAULT NULL,
  `refresh_rate` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `initial_price` decimal(10,2) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `responsible_person_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `comment` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `fk-monitor-computer_id` (`computer_id`),
  KEY `fk-monitor-responsible_person_id` (`responsible_person_id`),
  CONSTRAINT `fk-monitor-computer_id` FOREIGN KEY (`computer_id`) REFERENCES `computer` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk-monitor-responsible_person_id` FOREIGN KEY (`responsible_person_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `monitor`
--

LOCK TABLES `monitor` WRITE;
/*!40000 ALTER TABLE `monitor` DISABLE KEYS */;
INSERT INTO `monitor` VALUES (1,'1','LG Electronics Inc. (GoldStar Technology, Inc.)','S/T 77/76BDF ',22.5,'LCD',NULL,'Установлен','2025-07-22 10:40:20','2025-08-11 10:28:34','','','HVBWA12844',10.00,'2025-07-22',NULL,' STN.0007.414E3137 (41/2003)',''),(3,'0','ViewSonic Corporation','575E',19.5,'LED',NULL,'На складе','2025-07-22 11:11:23','2025-08-15 11:45:43','','','',0.00,'2025-07-22',1,'',''),(6,'6','Samsung ','SyncMaster',19.5,'OLED',NULL,'Установлен','2025-07-23 12:45:50','2025-08-11 10:28:34','','','HJET801286',NULL,'2025-07-22',1,'SAM.002E.41513139 (33/2002)',''),(7,'7','(Стандартные мониторы)','Стандартный монитор',19.5,'LCD',5,'Установлен','2025-07-23 13:16:58','2025-07-23 13:24:53','','','HVBWA12844_Test',NULL,'2025-07-23',2,'Стандартный монитор',''),(9,'8','Philips','243V',23.8,'OLED',10,'Установлен','2025-07-24 07:01:56','2025-08-15 10:46:45','','','HWTC241V8L',0.00,'2025-07-24',1,'Philips 23.8\" Монитор 241V8L(00/01)',''),(10,'9','Samtron','575E575E575E',19.5,'LED',NULL,'На складе','2025-07-28 11:23:01','2025-07-28 11:23:33','','','HVBWA12844_TestHVBWA12844_Test',NULL,'2025-07-28',NULL,'Тестовый',''),(11,'935100','Samsung','Samtron',17.0,'LCD',7,'Установлен','2025-07-28 12:06:19','2025-07-28 12:06:19',NULL,NULL,'AN17HSAWB29064P',NULL,'2025-07-28',10,'Монитор по умолчанию',''),(12,'7139000','Samsung','SME1920NR',19.0,'LCD',8,'Установлен','2025-07-29 06:13:26','2025-07-29 06:13:26',NULL,NULL,'CB19H9FZ831007T',NULL,'2025-07-29',11,'SAM.06A4.43423139 (33/2010)',''),(13,'204000','Samsung','SyncMaster',17.0,'LED',NULL,'Установлен','2025-08-06 05:10:29','2025-08-06 05:10:42','','','HVDW210785',NULL,'2025-08-06',NULL,'SAM.0059.43413137 (9/2003)',''),(14,'1179000','Samtron','SyncMaster',17.0,'LCD',NULL,'На складе','2025-08-07 10:50:23','2025-08-15 12:01:21',NULL,NULL,'HVAX716362',0.00,'2025-08-07',12,'STN.001F.4C453137 (30/2004)',''),(21,'5440000','ViewSonic Corporation','VA703-4SERIES',17.0,'CRT',NULL,'На складе','2025-08-15 07:43:32','2025-08-15 07:43:32','1280 х 1024','60','QAN080522620',1375.32,'2025-08-15',12,'',''),(23,'5150000','ViewSonic Corporation','VA703-3Series',17.0,'LCD',NULL,'На складе','2025-08-15 09:25:22','2025-08-15 09:25:22','Не указано','Не указано','QAN080522932',0.00,'2025-08-15',6,'Не указано','Не указано'),(24,'7131000','Samsung','SME1920NR',17.0,'LCD',NULL,'Установлен','2025-08-15 10:59:51','2025-08-15 12:02:26','Не указано','Не указано','CB19H9FZ831118J',0.00,'2025-08-15',NULL,'Не указано','Не указано'),(28,'7134000','Samsung','SME1920NR',17.0,'LCD',6,'Установлен','2025-08-15 11:27:32','2025-08-18 06:19:45','1280 х 1024','60','CB19H9FZ831118J',1623.30,'2025-08-15',12,'Не указано','Не указано');
/*!40000 ALTER TABLE `monitor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `network_device`
--

DROP TABLE IF EXISTS `network_device`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `network_device` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `manufacturer` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `lan_ports` int(11) DEFAULT NULL,
  `lan_10mb` int(11) DEFAULT NULL,
  `lan_100mb` int(11) DEFAULT NULL,
  `lan_1gb` int(11) DEFAULT NULL,
  `wifi` tinyint(1) DEFAULT 0,
  `usb` tinyint(1) DEFAULT 0,
  `com` tinyint(1) DEFAULT 0,
  `phone_line` tinyint(1) DEFAULT 0,
  `speed` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `initial_price` decimal(10,2) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `responsible_person_id` int(11) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `fk-network_device-responsible_person_id` (`responsible_person_id`),
  CONSTRAINT `fk-network_device-responsible_person_id` FOREIGN KEY (`responsible_person_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `network_device`
--

LOCK TABLES `network_device` WRITE;
/*!40000 ALTER TABLE `network_device` DISABLE KEYS */;
INSERT INTO `network_device` VALUES (3,'111214','Не указано','D-Link','DES-1008D',1,8,0,8,0,0,0,0,0,100.00,'каб. №6','2025-08-08',0.00,1,12,'ju8PcgYzj7Gi6ShBgCwWIim0Un3Cy2CW.jpg','2025-08-08 08:10:45','2025-08-08 08:12:38'),(4,'153211','Не указано','D-Link','DKVM-4к',1,0,0,0,0,0,0,0,0,0.00,'каб. №25 (Новое здание)','2025-08-08',0.00,1,6,NULL,'2025-08-08 08:16:15','2025-08-08 08:16:15'),(5,'410000','Не указано','D-Link','DES-1008D',1,8,0,8,0,0,0,0,0,100.00,'каб. Сл ПС на территории механического цеха','2025-08-08',952.75,1,14,NULL,'2025-08-08 08:25:51','2025-08-08 08:25:51'),(6,'416000','Не указано','ZyXEL','V 336R',3,0,0,0,0,0,0,1,1,0.00,'каб. №25 (Новое здание)','2025-08-08',1209.40,1,6,NULL,'2025-08-08 08:27:13','2025-08-08 08:27:13'),(7,'3746000','Не указано','CISCO','CISCO-1841',2,2,0,2,0,0,0,0,0,4.00,'каб. №25 (Новое здание)','2025-08-08',14904.45,1,6,'DFxXLKbC4FedjQHzcj9sneyiYjzHTdTo.jpg','2025-08-08 08:28:34','2025-08-08 08:29:54');
/*!40000 ALTER TABLE `network_device` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `printer`
--

DROP TABLE IF EXISTS `printer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `printer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `manufacturer` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `printing_element` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `paper_format` varchar(255) DEFAULT NULL,
  `max_print_speed` varchar(255) DEFAULT NULL,
  `max_print_resolution` varchar(255) DEFAULT NULL,
  `connection_type` varchar(255) DEFAULT NULL,
  `color_print` tinyint(1) DEFAULT NULL,
  `duplex_print` tinyint(1) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `initial_price` decimal(10,2) DEFAULT NULL,
  `power_consumption` decimal(5,2) DEFAULT NULL,
  `responsible_person_id` int(11) DEFAULT NULL,
  `computer_id` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `fk-printer-computer_id` (`computer_id`),
  KEY `fk-printer-responsible_person_id` (`responsible_person_id`),
  CONSTRAINT `fk-printer-computer_id` FOREIGN KEY (`computer_id`) REFERENCES `computer` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk-printer-responsible_person_id` FOREIGN KEY (`responsible_person_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `printer`
--

LOCK TABLES `printer` WRITE;
/*!40000 ALTER TABLE `printer` DISABLE KEYS */;
INSERT INTO `printer` VALUES (10,'1205000','Hewlett Packard','LaserJet 1010','Лазерный','Картридж 12А (Q2612A)','Установлен','CNFD786069','A4','12 листов/минута','600x600 dpi','USB',0,0,'0000-00-00',871.25,250.00,1,5,'Управление №2 каб. СОТ','','10.png','2025-07-24 10:44:33','2025-08-18 10:52:04'),(11,'1351000','Hewlett Packard','LaserJet 1010','Лазерный','Картридж 12A (Q2612A)','На складе','CNFF188569','A4','12 листов/минута','600x600 dpi','USB',0,0,'0000-00-00',951.15,250.00,1,NULL,'Каб. Нач. ЮА на территории центрального гаража','','11.jpg','2025-07-24 10:46:21','2025-08-18 11:21:47'),(12,'1419000','Hewlett Packard','LaserJet 1010','Лазерный',NULL,'На складе',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'12.jpg','2025-07-24 10:47:08','2025-08-18 10:57:36'),(14,'3659000','Xerox','3150n','Лазерный',NULL,'На складе',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'14.jpg','2025-07-24 11:04:52','2025-08-19 10:17:46'),(15,'7598000','Epson','FX-1170','Матричный','Лента','Установлен',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,6,NULL,NULL,'15.jpg','2025-07-28 13:45:36','2025-08-18 11:23:17'),(16,'5558000','Hewlett Packard','LaserJet P2015','Лазерный','Картридж 53A (Q7553A)','Установлен','CNBW81Y15L','A4','26 листов/минута','1200x1200 dpi','USB',0,0,'0000-00-00',NULL,350.00,6,8,'','','16.png','2025-07-29 06:16:21','2025-07-29 06:19:10'),(40,'78945612111','test1','TEST_Model','Лазерный','test1','Установлен','78945612test12','A4','1','600x600','LAN',0,0,'2025-08-19',0.00,0.00,NULL,52,NULL,'','40_1755593361.jpg','2025-08-19 08:49:21','2025-08-19 10:18:42');
/*!40000 ALTER TABLE `printer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scanner`
--

DROP TABLE IF EXISTS `scanner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `scanner` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `manufacturer` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `format` varchar(255) DEFAULT NULL,
  `resolution` varchar(255) DEFAULT NULL,
  `connection_type` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `initial_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'На складе',
  `location` varchar(255) DEFAULT NULL,
  `responsible_person_id` int(11) DEFAULT NULL,
  `computer_id` int(11) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `fk-scanner-user_id` (`user_id`),
  KEY `fk-scanner-computer_id` (`computer_id`),
  KEY `fk-scanner-responsible_person_id` (`responsible_person_id`),
  CONSTRAINT `fk-scanner-computer_id` FOREIGN KEY (`computer_id`) REFERENCES `computer` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk-scanner-responsible_person_id` FOREIGN KEY (`responsible_person_id`) REFERENCES `user` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk-scanner-user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scanner`
--

LOCK TABLES `scanner` WRITE;
/*!40000 ALTER TABLE `scanner` DISABLE KEYS */;
INSERT INTO `scanner` VALUES (6,'3103000',12,'Hewlett Packard','HP ScanJet 2400','Планшетный','A4','1200x1200 dpi','','',505.50,'Установлен','каб. №21 (Новое здание)',12,8,'2025-07-29','-XNLg6MFkoUVFdnRzLUiu9d3foeD4nLz.png','2025-07-29 08:34:45','2025-07-29 10:54:51'),(7,'3108000',NULL,'Hewlett Packard','HP ScanJet 2400','Планшетный','A4','1200x1200 dpi','','',505.50,'Установлен','каб. №21 (Новое здание)',12,9,'2025-07-29','hbJryPyAfHZ00pt6Uu1KXcb0USIZWYzd.png','2025-07-29 09:00:00','2025-07-29 09:38:25'),(8,'807000',14,'Hewlett Packard','HP ScanJet 2400','Планшетный','A4','1200x1200 dpi','USB','',377.40,'Установлен','каб. Нач. СВЛ на территории механического цеха',NULL,10,'2025-07-29','U6LCHSZIIWr3SY2GWAh_oZ0WKYlckQxz.png','2025-07-29 09:44:29','2025-07-29 09:49:34');
/*!40000 ALTER TABLE `scanner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_unit_details`
--

DROP TABLE IF EXISTS `system_unit_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `system_unit_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `computer_id` int(11) NOT NULL,
  `processor` varchar(255) DEFAULT NULL,
  `processor_frequency` varchar(255) DEFAULT NULL,
  `memory` varchar(255) DEFAULT NULL,
  `storage` varchar(255) DEFAULT NULL,
  `video_card` varchar(255) DEFAULT NULL,
  `sound_card` varchar(255) DEFAULT NULL,
  `network_card` varchar(255) DEFAULT NULL,
  `bios` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `processor_serial` varchar(255) DEFAULT NULL,
  `memory_serial` varchar(255) DEFAULT NULL,
  `motherboard_serial` varchar(255) DEFAULT NULL,
  `storage_serial` varchar(255) DEFAULT NULL,
  `video_serial` varchar(255) DEFAULT NULL,
  `memory_type` varchar(255) DEFAULT NULL,
  `storage_type` varchar(255) DEFAULT NULL,
  `video_memory` varchar(255) DEFAULT NULL,
  `motherboard` varchar(255) DEFAULT NULL,
  `video_chipset` varchar(255) DEFAULT NULL,
  `video_resolution` varchar(50) DEFAULT NULL,
  `hdd_model` varchar(255) DEFAULT NULL,
  `hdd_type` varchar(50) DEFAULT NULL,
  `hdd_serial` varchar(100) DEFAULT NULL,
  `hdd_capacity` varchar(20) DEFAULT NULL,
  `sound_card_model` varchar(255) DEFAULT NULL,
  `sound_card_manufacturer` varchar(255) DEFAULT NULL,
  `motherboard_manufacturer` varchar(255) DEFAULT NULL,
  `motherboard_model` varchar(255) DEFAULT NULL,
  `bios_vendor` varchar(255) DEFAULT NULL,
  `bios_version` varchar(255) DEFAULT NULL,
  `bios_date` varchar(255) DEFAULT NULL,
  `network_type` varchar(255) DEFAULT NULL,
  `network_speed` varchar(255) DEFAULT NULL,
  `mac_address` varchar(255) DEFAULT NULL,
  `network_status` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `gateway` varchar(255) DEFAULT NULL,
  `dhcp` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk-system_unit_details-computer_id` (`computer_id`),
  CONSTRAINT `fk-system_unit_details-computer_id` FOREIGN KEY (`computer_id`) REFERENCES `computer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_unit_details`
--

LOCK TABLES `system_unit_details` WRITE;
/*!40000 ALTER TABLE `system_unit_details` DISABLE KEYS */;
INSERT INTO `system_unit_details` VALUES (5,5,'Intel(R) Core(TM)2 Duo CPU E4500 @ 2.20GHz [1 core(s) x86]','2194 Mhz','1024 Mb',NULL,'Intel(R) 946GZ Express Chipset Family 	 Intel(R) GMA 3000 	 128Mb	 1280 x 1024 ','Realtek High Definition Audio 	 Realtek Semiconductor Corp.','Intel(R) PRO/100 VE Network Connection 	100 Mb/s 	00:1D:92:6E:67:06 	10.115.97.125 	10.115.97.1 	10.115.97.5 	Up ','ver:MS7336 1.09','2025-07-23 12:23:50','2025-07-23 12:23:50',NULL,NULL,NULL,NULL,NULL,'WDC WD1600AAJS-60WAA0 	 Дисковый накопитель 	 152625Mb	 WD-WCAS20257113 ',NULL,'128Mb','CZC80900Z2 	Hewlett-Packard 	Phoenix Technologies, LTD 	HP Compaq dx2300 Microtower  (ver:MS7336 1.09) 	09/11/2007 ',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(6,7,'Intel(R) Pentium(R) 4 CPU 2.00GHz [1 core(s) x86]','2000 Mhz','512 Mb',NULL,'Intel(R) Extreme Graphics Controller 	 Intel(R) 82845G/GL Chip 	 64Mb	 1024 x 768 ','MPU-401 совместимое MIDI-устройство 	 Microsoft','Realtek RTL8139 Family PCI Fast Ethernet NIC 	100 Mb/s 	00:80:1E:14:54:AD 	10.115.97.48 	10.115.97.1 	10.115.97.5 	Up ','ver:6.00 PG','2025-07-28 11:03:49','2025-07-28 11:03:49',NULL,NULL,NULL,NULL,NULL,'SRAM',NULL,'64Mb','INTELR 	Phoenix Technologies, LTD 	AWRDACPI  (ver:6.00 PG) 	13/01/2003 ',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(7,8,'Intel(R) Core(TM)2 Duo CPU E7500 @ 2.93GHz [2 core(s) x86]','2933 Mhz','2013 Mb',NULL,' Intel(R) G41 Express Chipset 	 Intel(R) 4 Series Express Chipset Family 	 256Mb	 1280 x 1024 ','Realtek High Definition Audio 	 Realtek','Realtek PCIe FE Family Controller 	100 Mb/s 	78:AC:C0:9F:00:E6 	10.115.97.53 	10.115.97.1 	10.115.97.5 	Up ','ver:6.07','2025-07-29 05:21:38','2025-07-29 05:21:38',NULL,NULL,NULL,NULL,NULL,'SRAM',NULL,' 256Mb','CZC118BRYJ 	Hewlett-Packard 	American Megatrends Inc. 	HP 500B Microtower  (ver:6.07) 	03/21/2011',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(8,9,'Intel(R) Core(TM)2 Duo CPU E4500 @ 2.20GHz [2 core(s) x86]','2194 Mhz','1024 Mb',NULL,'Intel(R) 946GZ Express Chipset Family 	 Intel(R) GMA 3000 	 128Mb	 1280 x 1024 ','Realtek High Definition Audio 	 Realtek Semiconductor Corp.','Intel(R) PRO/100 VE Network Connection 	100 Mb/s 	00:1D:92:6E:67:68 	10.115.97.49 	10.115.97.1 	10.115.97.5 	Up','ver:MS7336 1.09','2025-07-29 08:36:19','2025-07-29 08:36:19',NULL,NULL,NULL,NULL,NULL,'SRAM',NULL,'128Mb','CZC809010P 	Hewlett-Packard 	Phoenix Technologies, LTD 	HP Compaq dx2300 Microtower  (ver:MS7336 1.09) 	09/11/2007 ',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(9,10,'Intel(R) Celeron(R) CPU E3400 @ 2.60GHz [2 core(s) x86]','2599 Mhz','989 Mb',NULL,'Intel(R) G41 Express Chipset 	 Intel(R) 4 Series Express Chipset Family 	 256Mb	 1280 x 1024  ','Realtek High Definition Audio 	 Realtek','Realtek RTL8168D(P)/8111D(P) PCI-E Gigabit Ethernet NIC 	100 Mb/s 	8C:89:A5:65:1F:C4 	10.115.97.84 	10.115.97.1 	10.115.97.5 	Up','ver:V28.10','2025-07-29 08:51:08','2025-07-29 08:53:18',NULL,NULL,NULL,NULL,NULL,'SRAM',NULL,'256Mb','To Be Filled By O.E.M. 	MSI 	American Megatrends Inc. 	MS-7592  (ver:V28.10) 	04/08/2011 ',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(10,14,'Intel(R) Pentium(R) 4 CPU 2.80GHz [1 core(s) x86]','2799 Mhz','256 Mb',NULL,'NVIDIA RIVA TNT2/TNT2 Pro (Microsoft Corporation) 	 RIVA TNT2/TNT2 Pro 	 32Mb	 1024 x 768 ','Realtek AC\'97 Audio 	 Realtek','Realtek RTL8139 Family PCI Fast Ethernet NIC 	100 Mb/s 	00:04:61:66:7B:46 	10.115.97.79 	10.115.97.1 	10.115.97.5 	Up ','ver:6.00 PG','2025-08-07 09:46:30','2025-08-07 09:46:30',NULL,NULL,NULL,NULL,NULL,'SRAM',NULL,' 32Mb','INTELR 	Phoenix Technologies, LTD 	AWRDACPI  (ver:6.00 PG) 	19/03/2004 ',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(37,44,'Intel(R) Pentium(R) Dual CPU E2160 @ 1.80GHz [2 core(s) x86]',NULL,'32','1',NULL,NULL,NULL,NULL,'2025-08-11 12:24:15','2025-08-13 12:23:08',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Seagate Barracuda','SSD','7894561Test','500','Realtek High Definition Audio ','Realtek Semiconductor Corp.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(42,49,'Intel(R) Pentium(R) D CPU 3.00GHz [2 core(s) x86]',NULL,'2048','150','Radeon X1300/X1550 Series',NULL,'Intel(R) PRO/1000 PT Desktop Adapter ',NULL,'2025-08-14 07:11:28','2025-08-14 07:37:52',NULL,NULL,'HUB74209RW',NULL,NULL,NULL,NULL,' 256Mb',NULL,'ATI Radeon Graphics Processor (0x7183)','1680 x 1050','Hitachi HDS721680PLA380 ','Дисковый накопитель','PVF804Z32Z5ZMN','75','Realtek High Definition Audio ','Realtek','Hewlett-Packard','HP Compaq dx2300 Microtower  (ver:MS7336 1.08) ','Phoenix Technologies, LTD ','ver:MS7336 1.08','2007-07-15','Ethernet','100','00:15:17:3D:31:74','Up','10.115.97.55','10.115.97.1','10.115.97.5'),(45,52,'Intel(R) Pentium(R) Dual CPU E2160 @ 1.80GHz [2 core(s) x86]',NULL,'32','100',NULL,NULL,NULL,NULL,'2025-08-18 07:29:46','2025-08-18 07:29:46',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `system_unit_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_unit_storages`
--

DROP TABLE IF EXISTS `system_unit_storages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `system_unit_storages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `system_unit_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL COMMENT 'Тип накопителя (HDD/SSD)',
  `model` varchar(100) NOT NULL,
  `size` varchar(20) NOT NULL,
  `serial` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk-storage-system_unit` (`system_unit_id`),
  CONSTRAINT `fk-storage-system_unit` FOREIGN KEY (`system_unit_id`) REFERENCES `system_unit_details` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_unit_storages`
--

LOCK TABLES `system_unit_storages` WRITE;
/*!40000 ALTER TABLE `system_unit_storages` DISABLE KEYS */;
/*!40000 ALTER TABLE `system_unit_storages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ups`
--

DROP TABLE IF EXISTS `ups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_number` varchar(255) NOT NULL,
  `manufacturer` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `battery_count` int(11) DEFAULT NULL,
  `ups_type` varchar(50) DEFAULT NULL,
  `min_input_voltage` int(11) DEFAULT NULL,
  `max_input_voltage` int(11) DEFAULT NULL,
  `output_power` int(11) DEFAULT NULL,
  `battery_type` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'На складе',
  `initial_price` decimal(10,2) DEFAULT NULL,
  `commissioning_date` date DEFAULT NULL,
  `responsible_person_id` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_number` (`inventory_number`),
  KEY `fk-ups-responsible_person_id` (`responsible_person_id`),
  CONSTRAINT `fk-ups-responsible_person_id` FOREIGN KEY (`responsible_person_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ups`
--

LOCK TABLES `ups` WRITE;
/*!40000 ALTER TABLE `ups` DISABLE KEYS */;
INSERT INTO `ups` VALUES (6,'201000','APC','BACK-UPS 500',1,'Backup',160,300,300,'Свинцово-кислотная','Установлен',365.00,'2025-08-06',12,'Управление №2 каб. СОТ','','6nmcFYRM6kC96qPX69cKNnpuL3rAIAC7.png','2025-08-06 05:06:13','2025-08-06 05:56:36'),(7,'422000','APC','SMART-UPS 2200VA',2,'Smart',151,302,1980,'Свинцово-кислотная','Установлен',3927.73,'2025-08-06',6,'каб. №25 (Новое здание)','','OGXKNlTMS7LnyyT9_9HB1nX9NZejsFKO.png','2025-08-06 08:50:53','2025-08-06 08:50:53'),(8,'423000','APC','SMART-UPS 2200VA',2,'Smart',151,302,1980,'Свинцово-кислотная','Установлен',3927.73,'2025-08-06',6,'каб. №25 (Новое здание)','','w4Z_Z1nMIoitEcH1nN3TxltfldSSLjF0.png','2025-08-06 08:52:19','2025-08-06 08:52:19'),(9,'802000','EATON','PowerWare 5115 RM 1000VA',4,'Smart',175,296,670,'Свинцово-кислотная','Установлен',4939.36,'2025-08-06',6,'каб. №25 (Новое здание)','','rjBcTQgF_HvwSqXIdiKQsw3cZuVKmfLF.png','2025-08-06 08:53:42','2025-08-06 08:53:42'),(10,'1180000','Powercom','KIN-425A',1,'Backup',175,255,255,'Свинцово-кислотная','Установлен',395.25,'2025-08-07',12,'Управление №2 каб. СОТ','','sprzJLxT7FBBXkqcSw5x8RkQtx3z9ZUb.png','2025-08-07 10:43:33','2025-08-07 10:43:45');
/*!40000 ALTER TABLE `ups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ups_device`
--

DROP TABLE IF EXISTS `ups_device`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ups_device` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ups_id` int(11) NOT NULL,
  `device_type` varchar(50) NOT NULL,
  `device_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk-ups_device-ups_id` (`ups_id`),
  CONSTRAINT `fk-ups_device-ups_id` FOREIGN KEY (`ups_id`) REFERENCES `ups` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ups_device`
--

LOCK TABLES `ups_device` WRITE;
/*!40000 ALTER TABLE `ups_device` DISABLE KEYS */;
INSERT INTO `ups_device` VALUES (5,6,'monitor',13,'2025-08-06 05:10:58'),(6,6,'computer',11,'2025-08-06 05:14:58'),(7,10,'computer',14,'2025-08-07 10:47:53'),(8,10,'monitor',14,'2025-08-07 11:08:14');
/*!40000 ALTER TABLE `ups_device` ENABLE KEYS */;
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
  `password_hash` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `access_token` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `access_token` (`access_token`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','$2y$13$cyBt15fc9iQzZjKh1XWpK.iHvNuhnHK5AH6PI.rugXniEv2UHTtbS','KHYyslnvCC7YDOQUHh0nT0kKYh55wsGd',NULL,'admin','2025-07-15 12:45:12','2025-07-15 12:45:12'),(2,'manager','$2y$13$uL78PuTTl7i6oQbZYhPCsu2ZtvNAeBkU704K0fwcOOIO9vxYPJtnO','AW5H3QgZ85-xSzvAUpk5nsyLzN_jZku4',NULL,'manager','2025-07-15 12:45:12','2025-07-15 12:45:12'),(6,'aburnaev','$2y$13$uMgMYyfrdIMIFlHllMWuYelMxxRedabbAiqyqQVVvDuyjfvbfkTZC','gCyExNU9IVXFllGR2BQNuGA01YgmWAl3',NULL,'user','2025-07-16 06:41:20','2025-07-16 06:41:20'),(7,'alimov_a_p','$2y$13$7pvxga2V9gwqWzVOHB2NG.SjCQL5q/EVY4JfxdKeCeblWifkCY3Yy','wcNhjIW1OSZ_cbQyeolymoTt0ZD8yd_r',NULL,'user','2025-07-16 08:46:40','2025-07-16 08:46:40'),(8,'artamonov_v_a','$2y$13$YoJD9w/3VJFj3MN9L3qiqeLyHQSg0pMn2pcvhVp9FOVeZu1IkBwia','nlNzunkD1eqKoAdIcOxEKOh5UQlvcIYX',NULL,'user','2025-07-16 08:47:01','2025-07-16 08:47:01'),(9,'aforis','$2y$13$AIzuQlpFsKr6Y9PK77lPs.DdZlGtdN.YAjCgeqMW3uciGkiCoaRne','hpcuKTgcGLo7u00OLmw4F3ZejGJp4Vaq',NULL,'user','2025-07-23 13:10:50','2025-07-23 13:10:50'),(10,'dbaribin','$2y$13$R2vEI3z6Yv0IyUf9o7Y1QuR.ni91KjeooUha0ZhcatyQgaG8q5V6i','XcU6_79k_ueSaBhcnnbFRAMqZb56q-RP',NULL,'user','2025-07-28 11:58:08','2025-07-28 11:58:08'),(11,'oldavidenko','$2y$13$CdBd0OJzZXJEnyWWCGwvXOBe2HWjTLCjBvyBCTuuWIdXBwEADkAlm','5CHlBJ_FQAqeQPATAwtLB1uixgfttToP',NULL,'user','2025-07-29 06:10:51','2025-07-29 06:10:51'),(12,'tioleynikova','$2y$13$8Vz6/jrt5Q3yI95fBo7Qd.6VASDFsaPvKk1vS./cE6yCkgSKMir2m','NDemwwosNG4BXXDMm53BKuI9IoW3yHTT',NULL,'user','2025-07-29 07:42:05','2025-07-29 07:42:05'),(13,'esleschenko','$2y$13$2yqhvgcX745gnanJe15Kk.wr14y8HIw3pJ/3oUhHPg8Ci.Bih2xSe','XtXLUZzVw-FmhX00-7zfmLFk42bbp8Zt',NULL,'user','2025-07-29 09:00:45','2025-07-29 09:00:45'),(14,'avmakarenko','$2y$13$1DsFBlSYYpQ7640kOZ3wrecDGw3lQU7loBsNG6cibI5qcJ5bU1/S6','5KloTDkiKYBqdNB5N6-P6Mdz9WF9pv-x',NULL,'user','2025-07-29 09:40:27','2025-07-29 09:40:27'),(15,'oashatalov','$2y$13$JZvj6zJJUCZOUszYAw7f3eHOfl1xWSLHjTGJsVakvseO0I2ThHV96','TxZ-WuUUK4RpRVu-3SWEjn4lyTC2dB2G',NULL,'user','2025-07-29 09:41:09','2025-07-29 09:41:09'),(16,'tkachlg','$2y$13$IU.1Bd9ty5D9IU6ZHf6SjOqhgBTqs5P4ZWwFfUGasZYMZnkm.tFH.','1bs9WuyUwwDQXGZwQZKAepyxivmfDJ9o',NULL,'user','2025-08-06 05:13:13','2025-08-06 05:13:13'),(17,'akimov-v-i','$2y$13$kNLd1m6/Synm07eoPKUjdOSAxJoXPEUlaJv4tZV3Db9Qsm73o6Xse','N_J_VPLSul4vvQQFErN8oAOPIkmGrXzu',NULL,'user','2025-08-07 12:30:44','2025-08-07 12:30:44'),(18,'ishutin-o-p','$2y$13$lvOP0rDB/FywweKYJASBp.AAm3HyIErHMt3Q8fCYyEiky9KKC3GiW','uQIRvYbhlLDFh76zanS26tURtGDEF-cn',NULL,'user','2025-08-07 13:18:59','2025-08-07 13:18:59'),(19,'shevtsova-s-s','$2y$13$yEpUnk1wdl2J2Vz3FuPCMebroXu61lMMhBZYN74QcIU6CUn5TU.hW','YmwJgwMIf_XYrTo7TJRRakIb4w6Yag_j',NULL,'user','2025-08-07 13:22:14','2025-08-07 13:22:14'),(20,'derechin','$2y$13$dGplhoKuS9Bqm7y.Js5tuu2F4EOrKFxhPMKo.AHCU8eg/ghXdgTx6','hmYfoKcG0d1FMuckk-wVGSReM52pdSc_',NULL,'user','2025-08-07 13:24:50','2025-08-07 13:24:50'),(21,'fomin','$2y$13$McWuRPCNZK1j4rmkXGPjPOoUkXNJEk89YQVEFaYAS6jIKcJ4UT/Py','MfA4NpfyqHvUlYIeGuVAAOdsirjvT6i8',NULL,'user','2025-08-14 11:35:31','2025-08-14 11:35:31');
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

-- Dump completed on 2025-08-19 16:26:00
