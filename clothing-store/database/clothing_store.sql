-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: clothing_store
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
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) unsigned DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) unsigned DEFAULT NULL,
  `batch_uuid` varchar(255) DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`),
  KEY `activity_log_batch_uuid_index` (`batch_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `areas`
--

DROP TABLE IF EXISTS `areas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `areas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `district_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) NOT NULL,
  `is_inside_city` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `areas_district_id_foreign` (`district_id`),
  CONSTRAINT `areas_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `areas`
--

LOCK TABLES `areas` WRITE;
/*!40000 ALTER TABLE `areas` DISABLE KEYS */;
INSERT INTO `areas` VALUES (1,1,'Mirpur','মিরপুর',1,1,NULL,NULL),(2,1,'Uttara','উত্তরা',1,1,NULL,NULL),(3,1,'Dhanmondi','ধানমন্ডি',1,1,NULL,NULL),(4,1,'Mohammadpur','মোহাম্মদপুর',1,1,NULL,NULL),(5,1,'Gulshan','গুলশান',1,1,NULL,NULL),(6,1,'Banani','বনানী',1,1,NULL,NULL),(7,1,'Baridhara','বরিধারা',1,1,NULL,NULL),(8,1,'Badda','বাড্ডা',1,1,NULL,NULL),(9,1,'Jatrabari','যাত্রাবাড়ী',1,1,NULL,NULL),(10,1,'Motijheel','মতিঝিল',1,1,NULL,NULL),(11,1,'Shahbagh','শাহবাগ',1,1,NULL,NULL),(12,1,'Ramna','রমনা',1,1,NULL,NULL),(13,1,'Tejgaon','তেজগাঁও',1,1,NULL,NULL),(14,1,'Kafrul','কাফরুল',1,1,NULL,NULL),(15,1,'Pallabi','পল্লবী',1,1,NULL,NULL),(16,1,'Shah Ali','শাহ আলী',1,1,NULL,NULL),(17,1,'Khilgaon','খিলগাঁও',1,1,NULL,NULL),(18,1,'Sabujbagh','সবুজবাগ',1,1,NULL,NULL),(19,1,'Demra','ডেমরা',1,1,NULL,NULL),(20,1,'Shyampur','শ্যামপুর',1,1,NULL,NULL),(21,1,'Hazaribagh','হাজারীবাগ',1,1,NULL,NULL),(22,1,'Lalbagh','লালবাগ',1,1,NULL,NULL),(23,1,'Kotwali','কোতোয়ালি',1,1,NULL,NULL),(24,1,'Sutrapur','সুত্রাপুর',1,1,NULL,NULL),(25,1,'Savar','সাভার',0,1,NULL,NULL),(26,1,'Keraniganj','কেরানীগঞ্জ',0,1,NULL,NULL),(27,1,'Dohar','দোহার',0,1,NULL,NULL),(28,1,'Nawabganj','নবাবগঞ্জ',0,1,NULL,NULL),(29,2,'Gazipur Sadar','গাজীপুর সদর',0,1,NULL,NULL),(30,2,'Tongi','টঙ্গি',0,1,NULL,NULL),(31,2,'Kaliakair','কালিয়াকৈর',0,1,NULL,NULL),(32,2,'Kaliganj','কালীগঞ্জ',0,1,NULL,NULL),(33,2,'Kapasia','কাপাসিয়া',0,1,NULL,NULL),(34,2,'Sreepur','শ্রীপুর',0,1,NULL,NULL),(35,3,'Narayanganj Sadar','নারায়ণগঞ্জ সদর',0,1,NULL,NULL),(36,3,'Bandar','বন্দর',0,1,NULL,NULL),(37,3,'Sonargaon','সোনারগাঁও',0,1,NULL,NULL),(38,3,'Rupganj','রূপগঞ্জ',0,1,NULL,NULL),(39,3,'Araihazar','আড়াইহাজার',0,1,NULL,NULL),(40,4,'Narsingdi Sadar','নরসিংদী সদর',0,1,NULL,NULL),(41,5,'Munshiganj Sadar','মুন্সিগঞ্জ সদর',0,1,NULL,NULL),(42,6,'Manikganj Sadar','মানিকগঞ্জ সদর',0,1,NULL,NULL),(43,7,'Faridpur Sadar','ফরিদপুর সদর',0,1,NULL,NULL),(44,8,'Rajbari Sadar','রাজবাড়ী সদর',0,1,NULL,NULL),(45,9,'Madaripur Sadar','মাদারীপুর সদর',0,1,NULL,NULL),(46,10,'Shariatpur Sadar','শরীয়তপুর সদর',0,1,NULL,NULL),(47,11,'Gopalganj Sadar','গোপালগঞ্জ সদর',0,1,NULL,NULL),(48,12,'Tangail Sadar','টাঙ্গাইল সদর',0,1,NULL,NULL),(49,13,'Kishoreganj Sadar','কিশোরগঞ্জ সদর',0,1,NULL,NULL),(50,14,'Mymensingh Sadar','ময়মনসিংহ সদর',0,1,NULL,NULL),(51,15,'Netrokona Sadar','নেত্রকোনা সদর',0,1,NULL,NULL),(52,16,'Sherpur Sadar','শেরপুর সদর',0,1,NULL,NULL),(53,17,'Jamalpur Sadar','জামালপুর সদর',0,1,NULL,NULL),(54,18,'Comilla Sadar','কুমিল্লা সদর',0,1,NULL,NULL),(55,19,'Brahmanbaria Sadar','ব্রাহ্মণবাড়িয়া সদর',0,1,NULL,NULL),(56,20,'Chandpur Sadar','চাঁদপুর সদর',0,1,NULL,NULL),(57,21,'Lakshmipur Sadar','লক্ষ্মীপুর সদর',0,1,NULL,NULL),(58,22,'Noakhali Sadar','নোয়াখালী সদর',0,1,NULL,NULL),(59,23,'Feni Sadar','ফেনী সদর',0,1,NULL,NULL),(60,24,'Chattogram Sadar','চট্টগ্রাম সদর',0,1,NULL,NULL),(61,25,'Cox\'s Bazar Sadar','কক্সবাজার সদর',0,1,NULL,NULL),(62,26,'Khagrachhari Sadar','খাগড়াছড়ি সদর',0,1,NULL,NULL),(63,27,'Rangamati Sadar','রাঙ্গামাটি সদর',0,1,NULL,NULL),(64,28,'Bandarban Sadar','বান্দরবান সদর',0,1,NULL,NULL),(65,29,'Sylhet Sadar','সিলেট সদর',0,1,NULL,NULL),(66,30,'Moulvibazar Sadar','মৌলভীবাজার সদর',0,1,NULL,NULL),(67,31,'Habiganj Sadar','হবিগঞ্জ সদর',0,1,NULL,NULL),(68,32,'Sunamganj Sadar','সুনামগঞ্জ সদর',0,1,NULL,NULL),(69,33,'Rajshahi Sadar','রাজশাহী সদর',0,1,NULL,NULL),(70,34,'Natore Sadar','নাটোর সদর',0,1,NULL,NULL),(71,35,'Naogaon Sadar','নওগাঁ সদর',0,1,NULL,NULL),(72,36,'Chapainawabganj Sadar','চাঁপাইনবাবগঞ্জ সদর',0,1,NULL,NULL),(73,37,'Pabna Sadar','পাবনা সদর',0,1,NULL,NULL),(74,38,'Sirajganj Sadar','সিরাজগঞ্জ সদর',0,1,NULL,NULL),(75,39,'Bogra Sadar','বগুড়া সদর',0,1,NULL,NULL),(76,40,'Joypurhat Sadar','জয়পুরহাট সদর',0,1,NULL,NULL),(77,41,'Dinajpur Sadar','দিনাজপুর সদর',0,1,NULL,NULL),(78,42,'Thakurgaon Sadar','ঠাকুরগাঁও সদর',0,1,NULL,NULL),(79,43,'Panchagarh Sadar','পঞ্চগড় সদর',0,1,NULL,NULL),(80,44,'Rangpur Sadar','রংপুর সদর',0,1,NULL,NULL),(81,45,'Gaibandha Sadar','গাইবান্ধা সদর',0,1,NULL,NULL),(82,46,'Kurigram Sadar','কুড়িগ্রাম সদর',0,1,NULL,NULL),(83,47,'Lalmonirhat Sadar','লালমনিরহাট সদর',0,1,NULL,NULL),(84,48,'Nilphamari Sadar','নীলফামারী সদর',0,1,NULL,NULL),(85,49,'Khulna Sadar','খুলনা সদর',0,1,NULL,NULL),(86,50,'Bagerhat Sadar','বাগেরহাট সদর',0,1,NULL,NULL),(87,51,'Satkhira Sadar','সাতক্ষীরা সদর',0,1,NULL,NULL),(88,52,'Jessore Sadar','যশোর সদর',0,1,NULL,NULL),(89,53,'Narail Sadar','নড়াইল সদর',0,1,NULL,NULL),(90,54,'Magura Sadar','মাগুরা সদর',0,1,NULL,NULL),(91,55,'Jhenaidah Sadar','ঝিনাইদহ সদর',0,1,NULL,NULL),(92,56,'Chuadanga Sadar','চুয়াডাঙ্গা সদর',0,1,NULL,NULL),(93,57,'Meherpur Sadar','মেহেরপুর সদর',0,1,NULL,NULL),(94,58,'Kushtia Sadar','কুষ্টিয়া সদর',0,1,NULL,NULL),(95,59,'Barishal Sadar','বরিশাল সদর',0,1,NULL,NULL),(96,60,'Barguna Sadar','বরগুনা সদর',0,1,NULL,NULL),(97,61,'Bhola Sadar','ভোলা সদর',0,1,NULL,NULL),(98,62,'Jhalokati Sadar','ঝালকাঠি সদর',0,1,NULL,NULL),(99,63,'Patuakhali Sadar','পটুয়াখালী সদর',0,1,NULL,NULL),(100,64,'Pirojpur Sadar','পিরোজপুর সদর',0,1,NULL,NULL);
/*!40000 ALTER TABLE `areas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `placement` varchar(255) NOT NULL DEFAULT 'hero',
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'Multi-Brand Men\'s Denim & Winter Edit','American Eagle, Woodland, Nostrum & Kingfisher denim alongside winter layers — delivered nationwide across Bangladesh.','Shop the collection','/shop','banners/svlRx3Do2Dlwt6q4dfpsGaK7NbcYY3WgcK7DynnE.png','home_primary',1,NULL,NULL,1,'2026-12-20 10:01:23','2026-12-20 10:11:43'),(2,'Signature denim collection','Waist 30–40 · 100% colour guarantee · 6-month guarantee.','Shop jeans','/shop?category=jeans','banners/GkIM1eNGAisUSyRuRUxczmR8M8Z5chBnUfpnyJN0.png','home_support_1',2,NULL,NULL,1,'2026-12-20 10:01:23','2026-12-20 10:13:06'),(3,'Winter essentials','Windbreakers, hoodies & fleece tees — up to 52% off.','See new arrivals','/shop?sort=newest','banners/aNQTNFvGIgi0xATSfZ60B1vYXphiu9R4AX9WaVFs.png','home_support_2',3,NULL,NULL,1,'2026-12-20 10:01:23','2026-12-20 10:14:29'),(4,'Denim from ৳990 · Winter Hoodies up to 52% Off','Nationwide Cash on Delivery & bKash dispatch from Khulna.','Shop Jeans','/shop?category=jeans','banners/tr5eRvq0tbJUQIf2Q2oEJIx6CSSx1vxmiQgludnf.png','shop_top',4,NULL,NULL,1,'2026-12-20 10:01:23','2026-12-20 11:05:25'),(5,'Limited Stock: Hooded Windbreaker Jacket','24% off — now ৳1,550. Limited pieces remaining.','View Jacket','/product/minimalist-hooded-windbreaker-jacket','banners/OMLAcm12EMydTc79MN4CJtKL6228BMbrI5OB9ZjY.png','home_mid',5,NULL,NULL,1,'2026-12-20 10:01:23','2026-12-20 11:09:59'),(6,'Welcome to R M Fashion House','Explore multi-brand denim (Waist 30–40) & winter essentials with nationwide COD & bKash.','Shop Now','/shop','banners/pdsqyDc4yinNOJUvLZ54gyB9xcnNMjj55cltzxus.png','popup',6,NULL,NULL,1,'2026-12-20 10:01:23','2026-12-20 11:06:56'),(7,'Upgrade Your Everyday Wardrobe','Quality men\'s denim, chinos, joggers & winter essentials — delivered nationwide with COD & bKash.','Browse All Products','/shop','banners/5UID3k2TsEmsQogFvyYdiGb69XoUWnFYagjfnc0Y.png','home_bottom',7,NULL,NULL,1,'2026-12-20 10:05:48','2026-12-20 11:11:16'),(8,'Visit Our Facebook Page','Follow R M Fashion House for live drops, new arrivals, customer reviews & instant inbox support.','Visit Facebook','https://www.facebook.com/','banners/ViMrmgQFCJDNDp1pIgBh4Nl6O4BJxo4t8dWO8p91.png','facebook_cta',8,NULL,NULL,1,'2026-12-20 10:05:48','2026-12-20 11:13:33');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blacklists`
--

DROP TABLE IF EXISTS `blacklists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blacklists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('phone','ip','address_keyword') NOT NULL,
  `value` varchar(191) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blacklists_type_value_unique` (`type`,`value`),
  KEY `blacklists_created_by_foreign` (`created_by`),
  CONSTRAINT `blacklists_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blacklists`
--

LOCK TABLES `blacklists` WRITE;
/*!40000 ALTER TABLE `blacklists` DISABLE KEYS */;
/*!40000 ALTER TABLE `blacklists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('r_m_fashion_house_cache_store_settings','a:90:{s:10:\"store_name\";s:17:\"R M Fashion House\";s:11:\"store_phone\";s:16:\"+880 1713-993667\";s:11:\"store_email\";s:23:\"shop@rmfashionhouse.com\";s:13:\"store_website\";s:26:\"https://rmfashionhouse.com\";s:17:\"store_description\";s:0:\"\";s:10:\"store_logo\";s:53:\"branding/nPppR6t8NqpqG6UOSU1e5M9Mad6emeUtD1tDrCUS.png\";s:13:\"store_favicon\";s:0:\"\";s:15:\"whatsapp_number\";s:16:\"+880 1713-993667\";s:19:\"whatsapp_api_number\";s:13:\"8801713993667\";s:12:\"facebook_url\";s:0:\"\";s:13:\"instagram_url\";s:0:\"\";s:10:\"tiktok_url\";s:0:\"\";s:13:\"messenger_url\";s:0:\"\";s:13:\"store_address\";s:97:\"Opposite Pother Bazar Clinic\nDighalia Road, Pother Bazar\nUpazila: Dighalia, District: Khulna-9220\";s:12:\"bkash_number\";s:11:\"01713993667\";s:21:\"bkash_instructions_bn\";s:194:\"বিকাশ পেমেন্টের জন্য 01713993667 নম্বরে Send Money করুন। তারপর TrxID এবং প্রেরক নম্বর দিন।\";s:21:\"bkash_instructions_en\";s:72:\"Send money to 01713993667 via bKash. Then enter TrxID and sender number.\";s:18:\"bkash_verify_hours\";i:24;s:11:\"cod_enabled\";b:1;s:13:\"bkash_enabled\";b:1;s:21:\"delivery_inside_dhaka\";i:70;s:22:\"delivery_outside_dhaka\";i:130;s:18:\"free_delivery_over\";i:500000;s:19:\"low_stock_threshold\";i:5;s:36:\"max_pending_orders_per_phone_per_day\";i:3;s:16:\"min_order_amount\";i:0;s:17:\"announcement_text\";s:0:\"\";s:20:\"announcement_enabled\";b:0;s:17:\"announcement_link\";s:0:\"\";s:18:\"announcement_speed\";s:6:\"normal\";s:13:\"meta_pixel_id\";s:0:\"\";s:17:\"pixel_purchase_on\";s:8:\"approved\";s:19:\"invoice_footer_note\";s:31:\"Thank you for shopping with us!\";s:14:\"invoice_prefix\";s:4:\"INV-\";s:18:\"invoice_paper_size\";s:2:\"A4\";s:17:\"invoice_show_logo\";b:1;s:28:\"invoice_show_payment_details\";b:1;s:21:\"invoice_auto_email_on\";s:6:\"placed\";s:13:\"invoice_terms\";s:89:\"Items may be exchanged within 7 days of delivery if unworn and with original tags intact.\";s:12:\"mail_enabled\";b:1;s:11:\"mail_driver\";s:0:\"\";s:9:\"mail_host\";s:0:\"\";s:9:\"mail_port\";i:587;s:15:\"mail_encryption\";s:3:\"tls\";s:13:\"mail_username\";s:0:\"\";s:13:\"mail_password\";s:0:\"\";s:17:\"mail_from_address\";s:0:\"\";s:14:\"mail_from_name\";s:0:\"\";s:13:\"mail_reply_to\";s:0:\"\";s:25:\"maintenance_orders_paused\";b:0;s:22:\"offers_landing_enabled\";b:0;s:11:\"header_menu\";a:0:{}s:11:\"footer_menu\";a:0:{}s:18:\"home_trust_enabled\";b:0;s:18:\"home_trust_1_title\";s:0:\"\";s:21:\"home_trust_1_subtitle\";s:0:\"\";s:18:\"home_trust_2_title\";s:0:\"\";s:21:\"home_trust_2_subtitle\";s:0:\"\";s:22:\"home_spotlight_enabled\";b:0;s:22:\"home_spotlight_eyebrow\";s:0:\"\";s:20:\"home_spotlight_title\";s:0:\"\";s:23:\"home_spotlight_subtitle\";s:0:\"\";s:24:\"home_spotlight_cta_label\";s:0:\"\";s:22:\"home_spotlight_cta_url\";s:0:\"\";s:30:\"home_spotlight_secondary_label\";s:0:\"\";s:28:\"home_spotlight_secondary_url\";s:0:\"\";s:22:\"delivery_inside_khulna\";i:70;s:9:\"seo_title\";s:67:\"R M Fashion House — Men\'s Denim, Jackets & Clothing in Bangladesh\";s:15:\"seo_description\";s:178:\"Shop men\'s multi-brand denim jeans (American Eagle, Woodland, Nostrum, Kingfisher, Tommy Jeans), chinos, hoodies & windbreakers in Bangladesh. Cash on Delivery & bKash available.\";s:12:\"seo_keywords\";s:258:\"R M Fashion House, men\'s fashion Bangladesh, denim jeans Bangladesh, American Eagle jeans BD, Woodland jeans BD, Nostrum denim, Kingfisher jeans, Tommy Jeans BD, winter hoodies BD, windbreaker jacket BD, mens clothing Khulna, online clothing store Bangladesh\";s:10:\"seo_author\";s:17:\"R M Fashion House\";s:16:\"seo_website_name\";s:17:\"R M Fashion House\";s:18:\"canonical_base_url\";s:16:\"http://localhost\";s:19:\"default_meta_robots\";s:13:\"index, follow\";s:17:\"default_seo_image\";s:0:\"\";s:11:\"favicon_url\";s:0:\"\";s:18:\"homepage_seo_title\";s:65:\"R M Fashion House — Multi-Brand Men\'s Denim & Winter Fashion BD\";s:24:\"homepage_seo_description\";s:197:\"Discover American Eagle, Woodland, Nostrum, Kingfisher & Tommy Jeans (Waist 30–40) plus hoodies, fleece tees & windbreakers. 100% colour guarantee on core denim & nationwide delivery from Khulna.\";s:21:\"homepage_seo_keywords\";s:179:\"R M Fashion House, men\'s denim Bangladesh, jeans waist 30 to 40, men\'s winter hoodie BD, fleece t-shirt Bangladesh, windbreaker jacket BD, Khulna clothing store, COD bKash fashion\";s:22:\"homepage_canonical_url\";s:0:\"\";s:17:\"homepage_og_image\";s:0:\"\";s:15:\"homepage_robots\";s:13:\"index, follow\";s:11:\"youtube_url\";s:0:\"\";s:11:\"twitter_url\";s:0:\"\";s:16:\"default_og_title\";s:52:\"R M Fashion House — Men\'s Fashion & Denim Store BD\";s:22:\"default_og_description\";s:110:\"Quality men\'s denim jeans, chinos, joggers, windbreakers & hoodies with nationwide delivery across Bangladesh.\";s:16:\"default_og_image\";s:0:\"\";s:17:\"twitter_card_type\";s:19:\"summary_large_image\";s:10:\"robots_txt\";s:168:\"User-agent: *\nAllow: /\n\nDisallow: /admin\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order/\nDisallow: /track\nDisallow: /search\n\nSitemap: http://localhost/sitemap.xml\";s:15:\"sitemap_enabled\";b:1;}',1797790981);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `show_on_home` tinyint(1) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_sort_order_index` (`parent_id`,`sort_order`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Clothing',NULL,'clothing','Men\'s clothing and apparel',NULL,1,1,1,'Clothing — Buy Online in Bangladesh | R M Fashion House','Men\'s clothing and apparel. Shop Clothing online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(2,1,'T-Shirts',NULL,'t-shirts','Comfortable cotton t-shirts',NULL,1,1,1,'T-Shirts — Clothing | R M Fashion House','Comfortable cotton t-shirts. Shop T-Shirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(3,1,'Polo Shirts',NULL,'polo-shirts','Smart casual polo shirts',NULL,2,1,1,'Polo Shirts — Clothing | R M Fashion House','Smart casual polo shirts. Shop Polo Shirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(4,1,'Casual Shirts',NULL,'casual-shirts','Casual button-down shirts',NULL,3,1,1,'Casual Shirts — Clothing | R M Fashion House','Casual button-down shirts. Shop Casual Shirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(5,1,'Formal Shirts',NULL,'formal-shirts','Formal dress shirts',NULL,4,1,1,'Formal Shirts — Clothing | R M Fashion House','Formal dress shirts. Shop Formal Shirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(6,1,'Jeans',NULL,'jeans','Denim jeans in various fits',NULL,5,1,1,'Jeans — Clothing | R M Fashion House','Denim jeans in various fits. Shop Jeans online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(7,1,'Trousers & Chinos',NULL,'trousers-chinos','Formal trousers and casual chinos',NULL,6,1,1,'Trousers & Chinos — Clothing | R M Fashion House','Formal trousers and casual chinos. Shop Trousers & Chinos online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(8,1,'Shorts',NULL,'shorts','Casual and sports shorts',NULL,7,1,1,'Shorts — Clothing | R M Fashion House','Casual and sports shorts. Shop Shorts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(9,1,'Hoodies & Sweatshirts',NULL,'hoodies-sweatshirts','Warm hoodies and sweatshirts',NULL,8,1,1,'Hoodies & Sweatshirts — Clothing | R M Fashion House','Warm hoodies and sweatshirts. Shop Hoodies & Sweatshirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(10,1,'Jackets & Coats',NULL,'jackets-coats','Jackets, coats and outerwear',NULL,9,1,1,'Jackets & Coats — Clothing | R M Fashion House','Jackets, coats and outerwear. Shop Jackets & Coats online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(11,1,'Sweaters',NULL,'sweaters','Knitwear and sweaters',NULL,10,1,1,'Sweaters — Clothing | R M Fashion House','Knitwear and sweaters. Shop Sweaters online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(12,1,'Blazers & Suits',NULL,'blazers-suits','Formal blazers and suits',NULL,11,1,1,'Blazers & Suits — Clothing | R M Fashion House','Formal blazers and suits. Shop Blazers & Suits online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(13,NULL,'Shoes',NULL,'shoes','Men\'s footwear',NULL,2,1,1,'Shoes — Buy Online in Bangladesh | R M Fashion House','Men\'s footwear. Shop Shoes online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(14,13,'Sneakers',NULL,'sneakers','Casual and sports sneakers',NULL,1,1,1,'Sneakers — Shoes | R M Fashion House','Casual and sports sneakers. Shop Sneakers online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(15,13,'Formal Shoes',NULL,'formal-shoes','Dress shoes and oxfords',NULL,2,1,1,'Formal Shoes — Shoes | R M Fashion House','Dress shoes and oxfords. Shop Formal Shoes online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(16,13,'Loafers',NULL,'loafers','Slip-on loafers and moccasins',NULL,3,1,0,'Loafers — Shoes | R M Fashion House','Slip-on loafers and moccasins. Shop Loafers online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(17,13,'Casual Shoes',NULL,'casual-shoes','Everyday casual footwear',NULL,4,1,0,'Casual Shoes — Shoes | R M Fashion House','Everyday casual footwear. Shop Casual Shoes online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(18,13,'Boots',NULL,'boots','Ankle boots, Chelsea boots, work boots',NULL,5,1,0,'Boots — Shoes | R M Fashion House','Ankle boots, Chelsea boots, work boots. Shop Boots online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(19,13,'Sandals',NULL,'sandals','Open sandals for casual wear',NULL,6,1,0,'Sandals — Shoes | R M Fashion House','Open sandals for casual wear. Shop Sandals online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(20,13,'Slippers',NULL,'slippers','Comfortable slippers for everyday wear',NULL,7,1,0,'Slippers — Shoes | R M Fashion House','Comfortable slippers for everyday wear. Shop Slippers online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(21,13,'Sports Shoes',NULL,'sports-shoes','Running, training and gym shoes',NULL,8,1,0,'Sports Shoes — Shoes | R M Fashion House','Running, training and gym shoes. Shop Sports Shoes online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(22,NULL,'Accessories',NULL,'accessories','Men\'s accessories',NULL,3,1,1,'Accessories — Buy Online in Bangladesh | R M Fashion House','Men\'s accessories. Shop Accessories online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(23,22,'Watches',NULL,'watches','Wrist watches for men',NULL,1,1,0,'Watches — Accessories | R M Fashion House','Wrist watches for men. Shop Watches online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(24,22,'Belts',NULL,'belts','Leather and fabric belts',NULL,2,1,0,'Belts — Accessories | R M Fashion House','Leather and fabric belts. Shop Belts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(25,22,'Wallets',NULL,'wallets','Leather wallets and card holders',NULL,3,1,0,'Wallets — Accessories | R M Fashion House','Leather wallets and card holders. Shop Wallets online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(26,22,'Sunglasses',NULL,'sunglasses','UV protection sunglasses',NULL,4,1,0,'Sunglasses — Accessories | R M Fashion House','UV protection sunglasses. Shop Sunglasses online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(27,22,'Caps & Hats',NULL,'caps-hats','Baseball caps, beanies, fedoras',NULL,5,1,0,'Caps & Hats — Accessories | R M Fashion House','Baseball caps, beanies, fedoras. Shop Caps & Hats online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(28,22,'Bags & Backpacks',NULL,'bags-backpacks','Messenger bags, backpacks, duffels',NULL,6,1,0,'Bags & Backpacks — Accessories | R M Fashion House','Messenger bags, backpacks, duffels. Shop Bags & Backpacks online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(29,22,'Ties & Bow Ties',NULL,'ties-bow-ties','Formal neckwear',NULL,7,1,0,'Ties & Bow Ties — Accessories | R M Fashion House','Formal neckwear. Shop Ties & Bow Ties online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(30,22,'Bracelets',NULL,'bracelets','Wrist bracelets and bands',NULL,8,1,0,'Bracelets — Accessories | R M Fashion House','Wrist bracelets and bands. Shop Bracelets online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(31,22,'Keychains',NULL,'keychains','Keychains and key rings',NULL,9,1,0,'Keychains — Accessories | R M Fashion House','Keychains and key rings. Shop Keychains online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(32,NULL,'Innerwear & Sleepwear',NULL,'innerwear-sleepwear','Men\'s innerwear and sleepwear',NULL,4,1,1,'Innerwear & Sleepwear — Buy Online in Bangladesh | R M Fashi','Men\'s innerwear and sleepwear. Shop Innerwear & Sleepwear online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(33,32,'Boxers',NULL,'boxers','Men\'s boxers',NULL,1,1,0,'Boxers — Innerwear & Sleepwear | R M Fashion House','Men\'s boxers. Shop Boxers online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(34,32,'Briefs',NULL,'briefs','Men\'s briefs',NULL,2,1,0,'Briefs — Innerwear & Sleepwear | R M Fashion House','Men\'s briefs. Shop Briefs online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(35,32,'Vests',NULL,'vests','Men\'s innerwear vests',NULL,3,1,0,'Vests — Innerwear & Sleepwear | R M Fashion House','Men\'s innerwear vests. Shop Vests online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:50','2026-12-20 09:46:03',NULL),(36,32,'Undershirts',NULL,'undershirts','Men\'s undershirts',NULL,4,1,0,'Undershirts — Innerwear & Sleepwear | R M Fashion House','Men\'s undershirts. Shop Undershirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(37,32,'Socks',NULL,'socks','Cotton, wool and dress socks',NULL,5,1,0,'Socks — Innerwear & Sleepwear | R M Fashion House','Cotton, wool and dress socks. Shop Socks online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(38,32,'Pajamas',NULL,'pajamas','Men\'s pajamas',NULL,6,1,0,'Pajamas — Innerwear & Sleepwear | R M Fashion House','Men\'s pajamas. Shop Pajamas online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(39,32,'Nightwear',NULL,'nightwear','Men\'s sleepwear and nightwear',NULL,7,1,0,'Nightwear — Innerwear & Sleepwear | R M Fashion House','Men\'s sleepwear and nightwear. Shop Nightwear online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(40,NULL,'Grooming & Fragrance',NULL,'grooming-fragrance','Men\'s grooming and fragrance products',NULL,5,1,1,'Grooming & Fragrance — Buy Online in Bangladesh | R M Fashio','Men\'s grooming and fragrance products. Shop Grooming & Fragrance online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(41,40,'Perfumes',NULL,'perfumes','Men\'s fragrances and colognes',NULL,1,1,0,'Perfumes — Grooming & Fragrance | R M Fashion House','Men\'s fragrances and colognes. Shop Perfumes online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(42,40,'Deodorants',NULL,'deodorants','Body sprays and roll-ons',NULL,2,1,0,'Deodorants — Grooming & Fragrance | R M Fashion House','Body sprays and roll-ons. Shop Deodorants online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(43,40,'Face Wash',NULL,'face-wash','Face washes and facial cleansers',NULL,3,1,0,'Face Wash — Grooming & Fragrance | R M Fashion House','Face washes and facial cleansers. Shop Face Wash online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(44,40,'Beard Care',NULL,'beard-care','Beard oils, balms, trimmers',NULL,4,1,0,'Beard Care — Grooming & Fragrance | R M Fashion House','Beard oils, balms, trimmers. Shop Beard Care online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(45,40,'Hair Styling',NULL,'hair-styling','Gels, waxes, pomades, sprays',NULL,5,1,0,'Hair Styling — Grooming & Fragrance | R M Fashion House','Gels, waxes, pomades, sprays. Shop Hair Styling online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(46,40,'Skincare',NULL,'skincare','Body lotions, sunscreen, treatments',NULL,6,1,0,'Skincare — Grooming & Fragrance | R M Fashion House','Body lotions, sunscreen, treatments. Shop Skincare online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(47,40,'Grooming Kits',NULL,'grooming-kits','Complete grooming sets',NULL,7,1,0,'Grooming Kits — Grooming & Fragrance | R M Fashion House','Complete grooming sets. Shop Grooming Kits online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(48,NULL,'Sportswear & Activewear',NULL,'sportswear-activewear','Sports and activewear for men',NULL,6,1,1,'Sportswear & Activewear — Buy Online in Bangladesh | R M Fas','Sports and activewear for men. Shop Sportswear & Activewear online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(49,48,'Gym T-Shirts',NULL,'gym-t-shirts','Performance workout t-shirts',NULL,1,1,0,'Gym T-Shirts — Sportswear & Activewear | R M Fashion House','Performance workout t-shirts. Shop Gym T-Shirts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(50,48,'Track Pants',NULL,'track-pants','Athletic track pants',NULL,2,1,0,'Track Pants — Sportswear & Activewear | R M Fashion House','Athletic track pants. Shop Track Pants online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(51,48,'Joggers',NULL,'joggers','Tapered jogger pants',NULL,3,1,0,'Joggers — Sportswear & Activewear | R M Fashion House','Tapered jogger pants. Shop Joggers online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(52,48,'Sports Shorts',NULL,'sports-shorts','Running and training shorts',NULL,4,1,0,'Sports Shorts — Sportswear & Activewear | R M Fashion House','Running and training shorts. Shop Sports Shorts online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(53,48,'Tracksuits',NULL,'tracksuits','Matching jacket and pants sets',NULL,5,1,0,'Tracksuits — Sportswear & Activewear | R M Fashion House','Matching jacket and pants sets. Shop Tracksuits online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(54,48,'Compression Wear',NULL,'compression-wear','Base layers and compression gear',NULL,6,1,0,'Compression Wear — Sportswear & Activewear | R M Fashion Hou','Base layers and compression gear. Shop Compression Wear online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(55,48,'Sports Jerseys',NULL,'sports-jerseys','Team and athletic jerseys',NULL,7,1,0,'Sports Jerseys — Sportswear & Activewear | R M Fashion House','Team and athletic jerseys. Shop Sports Jerseys online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(56,NULL,'Traditional Wear',NULL,'traditional-wear','Traditional men\'s wear',NULL,7,1,1,'Traditional Wear — Buy Online in Bangladesh | R M Fashion Ho','Traditional men\'s wear. Shop Traditional Wear online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(57,56,'Panjabi',NULL,'panjabi','Traditional and modern panjabis',NULL,1,1,1,'Panjabi — Traditional Wear | R M Fashion House','Traditional and modern panjabis. Shop Panjabi online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(58,56,'Kurta',NULL,'kurta','Traditional kurtas',NULL,2,1,1,'Kurta — Traditional Wear | R M Fashion House','Traditional kurtas. Shop Kurta online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(59,56,'Pajama',NULL,'pajama','Traditional pajamas',NULL,3,1,1,'Pajama — Traditional Wear | R M Fashion House','Traditional pajamas. Shop Pajama online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(60,56,'Sherwani',NULL,'sherwani','Formal sherwanis for occasions',NULL,4,1,0,'Sherwani — Traditional Wear | R M Fashion House','Formal sherwanis for occasions. Shop Sherwani online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(61,56,'Waistcoats',NULL,'waistcoats','Traditional waistcoats',NULL,5,1,0,'Waistcoats — Traditional Wear | R M Fashion House','Traditional waistcoats. Shop Waistcoats online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL),(62,56,'Ethnic Sets',NULL,'ethnic-sets','Complete traditional outfits',NULL,6,1,0,'Ethnic Sets — Traditional Wear | R M Fashion House','Complete traditional outfits. Shop Ethnic Sets online at R M Fashion House with nationwide delivery, Cash on Delivery & bKash in Bangladesh.','2026-12-20 08:55:51','2026-12-20 09:46:03',NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `colors`
--

DROP TABLE IF EXISTS `colors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `colors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `hex` varchar(7) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `colors`
--

LOCK TABLES `colors` WRITE;
/*!40000 ALTER TABLE `colors` DISABLE KEYS */;
INSERT INTO `colors` VALUES (1,'Black','কালো','#000000',1,1,NULL,NULL),(2,'White','সাদা','#FFFFFF',2,1,NULL,NULL),(3,'Navy','নেভি','#000080',3,1,NULL,NULL),(4,'Olive','অলিভ','#808000',4,1,NULL,NULL),(5,'Grey','গ্রে','#808080',5,1,NULL,NULL),(6,'Maroon','মারুন','#800000',6,1,NULL,NULL),(7,'Sky Blue','স্কাই ব্লু','#87CEEB',7,1,NULL,NULL),(8,'Beige','বেজ','#F5F5DC',8,1,NULL,NULL),(9,'Brown','ব্রাউন','#A52A2A',9,1,NULL,NULL),(10,'Cream','ক্রিম','#FFFDD0',10,1,NULL,NULL),(11,'Charcoal','চারকোল','#36454F',11,1,NULL,NULL),(12,'Dark Blue','ডার্ক ব্লু','#1F3A5F',12,1,NULL,NULL),(13,'Medium Blue','মিডিয়াম ব্লু','#4A77A8',13,1,NULL,NULL),(14,'Light Camel','লাইট ক্যামেল','#C9A982',14,1,NULL,NULL);
/*!40000 ALTER TABLE `colors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `combo_items`
--

DROP TABLE IF EXISTS `combo_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `combo_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `combo_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `product_variant_id` bigint(20) unsigned DEFAULT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `combo_items_combo_id_product_id_product_variant_id_unique` (`combo_id`,`product_id`,`product_variant_id`),
  KEY `combo_items_product_id_foreign` (`product_id`),
  KEY `combo_items_product_variant_id_foreign` (`product_variant_id`),
  KEY `combo_items_combo_id_sort_order_index` (`combo_id`,`sort_order`),
  CONSTRAINT `combo_items_combo_id_foreign` FOREIGN KEY (`combo_id`) REFERENCES `combos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `combo_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `combo_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `combo_items`
--

LOCK TABLES `combo_items` WRITE;
/*!40000 ALTER TABLE `combo_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `combo_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `combos`
--

DROP TABLE IF EXISTS `combos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `combos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `offer_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `combo_price` int(10) unsigned NOT NULL,
  `individual_total_price` int(10) unsigned NOT NULL DEFAULT 0,
  `savings_amount` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `promo_starts_at` datetime DEFAULT NULL,
  `promo_ends_at` datetime DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `og_image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `combos_slug_unique` (`slug`),
  KEY `combos_offer_id_foreign` (`offer_id`),
  KEY `combos_is_active_is_featured_index` (`is_active`,`is_featured`),
  KEY `combos_promo_starts_at_promo_ends_at_index` (`promo_starts_at`,`promo_ends_at`),
  KEY `combos_sort_order_index` (`sort_order`),
  CONSTRAINT `combos_offer_id_foreign` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `combos`
--

LOCK TABLES `combos` WRITE;
/*!40000 ALTER TABLE `combos` DISABLE KEYS */;
/*!40000 ALTER TABLE `combos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupon_usages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `phone` varchar(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupon_usages_coupon_id_phone_unique` (`coupon_id`,`phone`),
  KEY `coupon_usages_order_id_foreign` (`order_id`),
  KEY `coupon_usages_coupon_id_phone_index` (`coupon_id`,`phone`),
  CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `value` int(10) unsigned NOT NULL,
  `min_order_amount` int(10) unsigned NOT NULL DEFAULT 0,
  `max_discount` int(10) unsigned DEFAULT NULL,
  `usage_limit` int(10) unsigned DEFAULT NULL,
  `used_count` int(10) unsigned NOT NULL DEFAULT 0,
  `per_user_limit` int(10) unsigned DEFAULT NULL,
  `allowed_payment_methods` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_payment_methods`)),
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `coupons_is_active_starts_at_ends_at_index` (`is_active`,`starts_at`,`ends_at`),
  KEY `coupons_code_index` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `phone` varchar(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `default_address` varchar(255) DEFAULT NULL,
  `district_id` bigint(20) unsigned DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `total_orders` int(10) unsigned NOT NULL DEFAULT 0,
  `delivered_orders` int(10) unsigned NOT NULL DEFAULT 0,
  `cancelled_orders` int(10) unsigned NOT NULL DEFAULT 0,
  `total_spent` int(10) unsigned NOT NULL DEFAULT 0,
  `is_blacklisted` tinyint(1) NOT NULL DEFAULT 0,
  `blacklist_reason` text DEFAULT NULL,
  `pending_orders_today` int(10) unsigned NOT NULL DEFAULT 0,
  `last_order_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_phone_unique` (`phone`),
  KEY `customers_district_id_foreign` (`district_id`),
  KEY `customers_is_blacklisted_index` (`is_blacklisted`),
  CONSTRAINT `customers_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `daily_counters`
--

DROP TABLE IF EXISTS `daily_counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `daily_counters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `sequence` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `daily_counters_date_unique` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `daily_counters`
--

LOCK TABLES `daily_counters` WRITE;
/*!40000 ALTER TABLE `daily_counters` DISABLE KEYS */;
/*!40000 ALTER TABLE `daily_counters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_zones`
--

DROP TABLE IF EXISTS `delivery_zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivery_zones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `charge` int(10) unsigned NOT NULL,
  `free_over` int(10) unsigned DEFAULT NULL,
  `est_days_min` int(10) unsigned NOT NULL DEFAULT 1,
  `est_days_max` int(10) unsigned NOT NULL DEFAULT 5,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `delivery_zones_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_zones`
--

LOCK TABLES `delivery_zones` WRITE;
/*!40000 ALTER TABLE `delivery_zones` DISABLE KEYS */;
INSERT INTO `delivery_zones` VALUES (1,'inside_dhaka','Inside Dhaka',70,0,1,2,1,NULL,'2026-12-20 09:20:38'),(2,'inside_khulna','Inside Khulna',70,0,1,2,1,NULL,'2026-12-20 09:20:38'),(3,'outside_dhaka','Outside Dhaka',130,0,2,5,1,NULL,'2026-12-20 09:20:38');
/*!40000 ALTER TABLE `delivery_zones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `districts`
--

DROP TABLE IF EXISTS `districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `districts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) NOT NULL,
  `zone` varchar(50) NOT NULL DEFAULT 'outside_dhaka',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `districts`
--

LOCK TABLES `districts` WRITE;
/*!40000 ALTER TABLE `districts` DISABLE KEYS */;
INSERT INTO `districts` VALUES (1,'Dhaka','ঢাকা','inside_dhaka',1,1,NULL,NULL),(2,'Gazipur','গাজীপুর','outside_dhaka',1,2,NULL,NULL),(3,'Narayanganj','নারায়ণগঞ্জ','outside_dhaka',1,3,NULL,NULL),(4,'Narsingdi','নরসিংদী','outside_dhaka',1,4,NULL,NULL),(5,'Munshiganj','মুন্সিগঞ্জ','outside_dhaka',1,5,NULL,NULL),(6,'Manikganj','মানিকগঞ্জ','outside_dhaka',1,6,NULL,NULL),(7,'Faridpur','ফরিদপুর','outside_dhaka',1,7,NULL,NULL),(8,'Rajbari','রাজবাড়ী','outside_dhaka',1,8,NULL,NULL),(9,'Madaripur','মাদারীপুর','outside_dhaka',1,9,NULL,NULL),(10,'Shariatpur','শরীয়তপুর','outside_dhaka',1,10,NULL,NULL),(11,'Gopalganj','গোপালগঞ্জ','outside_dhaka',1,11,NULL,NULL),(12,'Tangail','টাঙ্গাইল','outside_dhaka',1,12,NULL,NULL),(13,'Kishoreganj','কিশোরগঞ্জ','outside_dhaka',1,13,NULL,NULL),(14,'Mymensingh','ময়মনসিংহ','outside_dhaka',1,14,NULL,NULL),(15,'Netrokona','নেত্রকোনা','outside_dhaka',1,15,NULL,NULL),(16,'Sherpur','শেরপুর','outside_dhaka',1,16,NULL,NULL),(17,'Jamalpur','জামালপুর','outside_dhaka',1,17,NULL,NULL),(18,'Comilla','কুমিল্লা','outside_dhaka',1,18,NULL,NULL),(19,'Brahmanbaria','ব্রাহ্মণবাড়িয়া','outside_dhaka',1,19,NULL,NULL),(20,'Chandpur','চাঁদপুর','outside_dhaka',1,20,NULL,NULL),(21,'Lakshmipur','লক্ষ্মীপুর','outside_dhaka',1,21,NULL,NULL),(22,'Noakhali','নোয়াখালী','outside_dhaka',1,22,NULL,NULL),(23,'Feni','ফেনী','outside_dhaka',1,23,NULL,NULL),(24,'Chattogram','চট্টগ্রাম','outside_dhaka',1,24,NULL,NULL),(25,'Cox\'s Bazar','কক্সবাজার','outside_dhaka',1,25,NULL,NULL),(26,'Khagrachhari','খাগড়াছড়ি','outside_dhaka',1,26,NULL,NULL),(27,'Rangamati','রাঙ্গামাটি','outside_dhaka',1,27,NULL,NULL),(28,'Bandarban','বান্দরবান','outside_dhaka',1,28,NULL,NULL),(29,'Sylhet','সিলেট','outside_dhaka',1,29,NULL,NULL),(30,'Moulvibazar','মৌলভীবাজার','outside_dhaka',1,30,NULL,NULL),(31,'Habiganj','হবিগঞ্জ','outside_dhaka',1,31,NULL,NULL),(32,'Sunamganj','সুনামগঞ্জ','outside_dhaka',1,32,NULL,NULL),(33,'Rajshahi','রাজশাহী','outside_dhaka',1,33,NULL,NULL),(34,'Natore','নাটোর','outside_dhaka',1,34,NULL,NULL),(35,'Naogaon','নওগাঁ','outside_dhaka',1,35,NULL,NULL),(36,'Chapainawabganj','চাঁপাইনবাবগঞ্জ','outside_dhaka',1,36,NULL,NULL),(37,'Pabna','পাবনা','outside_dhaka',1,37,NULL,NULL),(38,'Sirajganj','সিরাজগঞ্জ','outside_dhaka',1,38,NULL,NULL),(39,'Bogra','বগুড়া','outside_dhaka',1,39,NULL,NULL),(40,'Joypurhat','জয়পুরহাট','outside_dhaka',1,40,NULL,NULL),(41,'Dinajpur','দিনাজপুর','outside_dhaka',1,41,NULL,NULL),(42,'Thakurgaon','ঠাকুরগাঁও','outside_dhaka',1,42,NULL,NULL),(43,'Panchagarh','পঞ্চগড়','outside_dhaka',1,43,NULL,NULL),(44,'Rangpur','রংপুর','outside_dhaka',1,44,NULL,NULL),(45,'Gaibandha','গাইবান্ধা','outside_dhaka',1,45,NULL,NULL),(46,'Kurigram','কুড়িগ্রাম','outside_dhaka',1,46,NULL,NULL),(47,'Lalmonirhat','লালমনিরহাট','outside_dhaka',1,47,NULL,NULL),(48,'Nilphamari','নীলফামারী','outside_dhaka',1,48,NULL,NULL),(49,'Khulna','খুলনা','inside_khulna',1,49,NULL,NULL),(50,'Bagerhat','বাগেরহাট','outside_dhaka',1,50,NULL,NULL),(51,'Satkhira','সাতক্ষীরা','outside_dhaka',1,51,NULL,NULL),(52,'Jessore','যশোর','outside_dhaka',1,52,NULL,NULL),(53,'Narail','নড়াইল','outside_dhaka',1,53,NULL,NULL),(54,'Magura','মাগুরা','outside_dhaka',1,54,NULL,NULL),(55,'Jhenaidah','ঝিনাইদহ','outside_dhaka',1,55,NULL,NULL),(56,'Chuadanga','চুয়াডাঙ্গা','outside_dhaka',1,56,NULL,NULL),(57,'Meherpur','মেহেরপুর','outside_dhaka',1,57,NULL,NULL),(58,'Kushtia','কুষ্টিয়া','outside_dhaka',1,58,NULL,NULL),(59,'Barishal','বরিশাল','outside_dhaka',1,59,NULL,NULL),(60,'Barguna','বরগুনা','outside_dhaka',1,60,NULL,NULL),(61,'Bhola','ভোলা','outside_dhaka',1,61,NULL,NULL),(62,'Jhalokati','ঝালকাঠি','outside_dhaka',1,62,NULL,NULL),(63,'Patuakhali','পটুয়াখালী','outside_dhaka',1,63,NULL,NULL),(64,'Pirojpur','পিরোজপুর','outside_dhaka',1,64,NULL,NULL);
/*!40000 ALTER TABLE `districts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) unsigned NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_21_055853_create_settings_table',1),(5,'2026_11_21_061626_create_categories_table',1),(6,'2026_11_21_061630_create_colors_table',1),(7,'2026_11_21_061633_create_products_table',1),(8,'2026_11_21_061636_create_product_variants_table',1),(9,'2026_11_21_061652_create_size_charts_table',1),(10,'2026_11_21_061653_add_size_chart_foreign_key_to_products_table',1),(11,'2026_11_21_061656_create_districts_table',1),(12,'2026_11_21_061658_create_areas_table',1),(13,'2026_11_21_061701_create_delivery_zones_table',1),(14,'2026_11_21_061704_create_pages_table',1),(15,'2026_11_21_061708_create_banners_table',1),(16,'2026_11_21_071201_create_permission_tables',1),(17,'2026_11_21_072000_create_media_table',1),(18,'2026_11_22_000001_create_coupons_table',1),(19,'2026_11_22_000002_create_orders_table',1),(20,'2026_11_22_000003_create_customers_table',1),(21,'2026_11_22_000004_create_order_status_history_table',1),(22,'2026_11_22_000005_create_payments_table',1),(23,'2026_11_22_000006_add_is_active_to_areas_table',1),(24,'2026_11_22_000007_create_order_items_table',1),(25,'2026_11_22_000008_create_daily_counters_table',1),(26,'2026_11_22_000009_create_blacklists_table',1),(27,'2026_11_22_000010_create_coupon_usages_table',1),(28,'2026_11_22_000011_create_activity_log_table',1),(29,'2026_11_22_000012_create_notifications_table',1),(30,'2026_11_22_000013_add_profile_fields_to_users_table',1),(31,'2026_11_29_053417_remove_bangla_columns_from_pages_table',1),(32,'2026_11_29_060000_add_order_customer_foreign_key',1),(33,'2026_12_05_044749_add_stock_released_at_to_orders_table',1),(34,'2026_12_05_045332_add_unique_constraint_to_coupon_usages',1),(35,'2026_12_05_050337_add_pixel_purchase_event_id_to_orders_table',1),(36,'2026_12_05_051214_change_stock_to_unsigned_on_product_variants_table',1),(37,'2026_12_05_053927_create_offers_table',1),(38,'2026_12_05_053944_create_combos_table',1),(39,'2026_12_05_053959_create_combo_items_table',1),(40,'2026_12_05_131500_create_offer_landing_pages_table',1),(41,'2026_12_05_131600_add_promo_snapshot_columns_to_order_items_table',1),(42,'2026_12_06_000001_add_invoice_columns_to_orders_table',1),(43,'2026_12_12_000001_add_inside_khulna_to_districts_zone',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offer_landing_pages`
--

DROP TABLE IF EXISTS `offer_landing_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `offer_landing_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `target_type` varchar(20) NOT NULL DEFAULT 'product',
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `combo_id` bigint(20) unsigned DEFAULT NULL,
  `headline` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `promo_content` longtext DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `regular_price` int(10) unsigned DEFAULT NULL,
  `offer_price` int(10) unsigned DEFAULT NULL,
  `cta_label` varchar(60) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offer_landing_pages_product_id_foreign` (`product_id`),
  KEY `offer_landing_pages_combo_id_foreign` (`combo_id`),
  KEY `offer_landing_pages_is_published_target_type_index` (`is_published`,`target_type`),
  CONSTRAINT `offer_landing_pages_combo_id_foreign` FOREIGN KEY (`combo_id`) REFERENCES `combos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `offer_landing_pages_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offer_landing_pages`
--

LOCK TABLES `offer_landing_pages` WRITE;
/*!40000 ALTER TABLE `offer_landing_pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `offer_landing_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offers`
--

DROP TABLE IF EXISTS `offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `offers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `delivery_info` text DEFAULT NULL,
  `return_info` text DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `regular_price` int(10) unsigned DEFAULT NULL,
  `offer_price` int(10) unsigned DEFAULT NULL,
  `cost_price` int(10) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_combo` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `promo_starts_at` datetime DEFAULT NULL,
  `promo_ends_at` datetime DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `og_image_path` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `offers_slug_unique` (`slug`),
  KEY `offers_category_id_foreign` (`category_id`),
  KEY `offers_is_active_is_featured_index` (`is_active`,`is_featured`),
  KEY `offers_is_active_is_combo_index` (`is_active`,`is_combo`),
  KEY `offers_promo_starts_at_promo_ends_at_index` (`promo_starts_at`,`promo_ends_at`),
  KEY `offers_sort_order_index` (`sort_order`),
  CONSTRAINT `offers_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offers`
--

LOCK TABLES `offers` WRITE;
/*!40000 ALTER TABLE `offers` DISABLE KEYS */;
/*!40000 ALTER TABLE `offers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `variant_id` bigint(20) unsigned NOT NULL,
  `combo_id` bigint(20) unsigned DEFAULT NULL,
  `offer_landing_page_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_slug` varchar(255) NOT NULL,
  `variant_size` varchar(255) NOT NULL,
  `variant_color` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` int(10) unsigned NOT NULL,
  `qty` int(10) unsigned NOT NULL,
  `line_total` int(10) unsigned NOT NULL,
  `bundle_price` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_variant_id_foreign` (`variant_id`),
  KEY `order_items_order_id_variant_id_index` (`order_id`,`variant_id`),
  KEY `order_items_combo_id_foreign` (`combo_id`),
  KEY `order_items_offer_landing_page_id_foreign` (`offer_landing_page_id`),
  CONSTRAINT `order_items_combo_id_foreign` FOREIGN KEY (`combo_id`) REFERENCES `combos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_offer_landing_page_id_foreign` FOREIGN KEY (`offer_landing_page_id`) REFERENCES `offer_landing_pages` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_histories`
--

DROP TABLE IF EXISTS `order_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_status_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `from_status` varchar(255) DEFAULT NULL,
  `to_status` varchar(255) NOT NULL,
  `from_payment_status` varchar(255) DEFAULT NULL,
  `to_payment_status` varchar(255) DEFAULT NULL,
  `type` varchar(16) NOT NULL DEFAULT 'order',
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_status_histories_changed_by_foreign` (`changed_by`),
  KEY `order_status_histories_order_id_created_at_index` (`order_id`,`created_at`),
  CONSTRAINT `order_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_histories`
--

LOCK TABLES `order_status_histories` WRITE;
/*!40000 ALTER TABLE `order_status_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) NOT NULL,
  `invoice_number` varchar(32) DEFAULT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `subtotal` int(10) unsigned NOT NULL,
  `delivery_charge` int(10) unsigned NOT NULL,
  `discount` int(10) unsigned NOT NULL DEFAULT 0,
  `total` int(10) unsigned NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','failed_delivery','returned') NOT NULL DEFAULT 'pending',
  `payment_method` enum('cod','bkash_send_money') NOT NULL DEFAULT 'cod',
  `payment_status` enum('unpaid','awaiting_verification','paid','rejected','refunded') NOT NULL DEFAULT 'unpaid',
  `bkash_trxid` varchar(32) DEFAULT NULL,
  `bkash_sender` varchar(11) DEFAULT NULL,
  `bkash_amount` int(10) unsigned DEFAULT NULL,
  `shipping_name` varchar(255) NOT NULL,
  `shipping_phone` varchar(11) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `shipping_district_id` bigint(20) unsigned NOT NULL,
  `shipping_area_id` bigint(20) unsigned NOT NULL,
  `shipping_address` text NOT NULL,
  `delivery_zone_key` varchar(32) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `coupon_id` bigint(20) unsigned DEFAULT NULL,
  `discount_amount` int(10) unsigned NOT NULL DEFAULT 0,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `cancelled_by` bigint(20) unsigned DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `stock_released_at` timestamp NULL DEFAULT NULL,
  `pixel_purchase_event_id` varchar(36) DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `courier` varchar(255) DEFAULT NULL,
  `consignment_id` varchar(255) DEFAULT NULL,
  `tracking_url` varchar(255) DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `cod_amount` int(10) unsigned NOT NULL DEFAULT 0,
  `items_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`items_snapshot`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `invoice_generated_at` timestamp NULL DEFAULT NULL,
  `invoice_emailed_at` timestamp NULL DEFAULT NULL,
  `invoice_emailed_to` varchar(255) DEFAULT NULL,
  `invoice_email_error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  UNIQUE KEY `orders_bkash_trxid_unique` (`bkash_trxid`),
  UNIQUE KEY `orders_pixel_purchase_event_id_unique` (`pixel_purchase_event_id`),
  UNIQUE KEY `orders_invoice_number_unique` (`invoice_number`),
  KEY `orders_shipping_district_id_foreign` (`shipping_district_id`),
  KEY `orders_shipping_area_id_foreign` (`shipping_area_id`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  KEY `orders_approved_by_foreign` (`approved_by`),
  KEY `orders_cancelled_by_foreign` (`cancelled_by`),
  KEY `orders_status_created_at_index` (`status`,`created_at`),
  KEY `orders_order_number_index` (`order_number`),
  KEY `orders_payment_status_index` (`payment_status`),
  KEY `orders_shipping_phone_index` (`shipping_phone`),
  KEY `orders_bkash_trxid_index` (`bkash_trxid`),
  KEY `orders_consignment_id_index` (`consignment_id`),
  KEY `orders_customer_id_foreign` (`customer_id`),
  CONSTRAINT `orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_cancelled_by_foreign` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `orders_shipping_area_id_foreign` FOREIGN KEY (`shipping_area_id`) REFERENCES `areas` (`id`),
  CONSTRAINT `orders_shipping_district_id_foreign` FOREIGN KEY (`shipping_district_id`) REFERENCES `districts` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'about','About Us','<p>Welcome to R M Fashion House, your destination for quality men\'s fashion in Bangladesh.</p><p>We believe every man deserves to look his best without breaking the bank. Our curated collection brings together the latest trends and timeless classics, all carefully selected for quality, comfort, and style.</p><p>From crisp formal shirts to comfortable t-shirts, from traditional panjabis to modern jeans - we have something for every occasion.</p><p>Shop with confidence knowing every order is personally approved and every delivery is tracked to your door.</p>',1,'About R M Fashion House','Learn about R M Fashion House - Quality men\'s fashion store in Bangladesh',NULL,NULL),(2,'contact','Contact Us','<p>Have questions? We\'d love to hear from you.</p><p><strong>Phone:</strong> <a href=\"tel:+8801713993667\">+880 1713-993667</a><br><strong>Email:</strong> <a href=\"mailto:shop@rmfashionhouse.com\">shop@rmfashionhouse.com</a><br><strong>Website:</strong> <a href=\"https://rmfashionhouse.com/\" target=\"_blank\" rel=\"noopener noreferrer\">Visit our website</a><br><strong>WhatsApp:</strong> <a href=\"https://wa.me/8801713993667\" target=\"_blank\" rel=\"noopener noreferrer\">Chat on WhatsApp</a></p><p><strong>Address:</strong><br>Opposite Pother Bazar Clinic<br>Dighalia Road, Pother Bazar<br>Upazila: Dighalia, District: Khulna-9220</p><p>Business Hours: Saturday - Thursday, 9:00 AM - 6:00 PM</p>',1,'Contact R M Fashion House','Contact R M Fashion House for men\'s fashion inquiries',NULL,NULL),(3,'delivery-info','Delivery Information','<h3>Delivery Zones & Charges</h3><p><strong>Inside Dhaka:</strong> ৳70 (1-2 business days)</p><p><strong>Inside Khulna:</strong> ৳70 (1-2 business days)</p><p><strong>Outside Dhaka:</strong> ৳130 (2-5 business days)</p><h3>Free Delivery</h3><p>Free delivery threshold can be configured from admin settings.</p><h3>Courier Partners</h3><p>We work with trusted courier services including Steadfast, Pathao, RedX, and Paperfly.</p><h3>Cash on Delivery</h3><p>Pay when you receive your order. Available everywhere we deliver.</p>',1,'Delivery Information - R M Fashion House','Delivery charges, zones, and courier information for R M Fashion House',NULL,NULL),(4,'return-exchange','Returns & Exchanges','<h3>3-Day Exchange Policy</h3><p>We offer a 3-day exchange for size issues. The item must be unworn, unwashed, and with original tags attached.</p><h3>How to Exchange</h3><ol><li>Contact us via WhatsApp or phone within 3 days of delivery</li><li>Provide your order number and the size you need</li><li>Our courier will pick up the item and deliver the replacement</li></ol><h3>Returns</h3><p>Full returns are accepted for defective items only. Contact us within 24 hours with photos.</p><h3>Non-Returnable Items</h3><p>Innerwear, accessories, and sale items cannot be returned or exchanged.</p>',1,'Returns & Exchanges - R M Fashion House','Return and exchange policy for R M Fashion House',NULL,NULL),(5,'privacy-policy','Privacy Policy','<p>Your privacy is important to us. This policy explains how we collect, use, and protect your personal information.</p><h3>Information We Collect</h3><ul><li>Name, phone number, address for order processing</li><li>Email (optional) for order updates</li><li>Payment details (bKash TrxID) for verification</li></ul><h3>How We Use Your Information</h3><ul><li>Process and deliver your orders</li><li>Send order updates via SMS/WhatsApp</li><li>Verify bKash payments</li><li>Improve our services</li></ul><h3>Data Protection</h3><p>We never sell your data. All information is stored securely and used only for order fulfillment.</p>',1,'Privacy Policy - R M Fashion House','Privacy policy for R M Fashion House men\'s fashion store',NULL,NULL),(6,'terms','Terms of Service','<p>By placing an order on R M Fashion House, you agree to these terms.</p><h3>Ordering</h3><p>All orders are subject to admin approval. We reserve the right to reject any order.</p><h3>Pricing</h3><p>Prices are in BDT (৳) and include VAT where applicable. Prices may change without notice.</p><h3>Payments</h3><p>Cash on Delivery: Pay upon delivery.<br>bKash Send Money: Send to our number, then enter TrxID for verification. Orders await admin verification.</p><h3>Delivery</h3><p>Delivery times are estimates. We are not liable for courier delays.</p><h3>Disputes</h3><p>Any disputes will be resolved under Bangladesh law.</p>',1,'Terms of Service - R M Fashion House','Terms and conditions for R M Fashion House',NULL,NULL),(7,'size-guide','Size Guide','<h3>How to Measure</h3><p>Use a measuring tape and measure over light clothing.</p><h3>Topwear (T-Shirts, Polos, Shirts)</h3><table><thead><tr><th>Size</th><th>Chest (inches)</th><th>Length (inches)</th><th>Shoulder (inches)</th></tr></thead><tbody><tr><td>S</td><td>36-38</td><td>26-27</td><td>16-17</td></tr><tr><td>M</td><td>38-40</td><td>27-28</td><td>17-18</td></tr><tr><td>L</td><td>40-42</td><td>28-29</td><td>18-19</td></tr><tr><td>XL</td><td>42-44</td><td>29-30</td><td>19-20</td></tr><tr><td>XXL</td><td>44-46</td><td>30-31</td><td>20-21</td></tr><tr><td>3XL</td><td>46-48</td><td>31-32</td><td>21-22</td></tr></tbody></table><h3>Bottomwear (Pants, Jeans, Trousers)</h3><table><thead><tr><th>Size</th><th>Waist (inches)</th><th>Hip (inches)</th><th>Inseam (inches)</th></tr></thead><tbody><tr><td>28</td><td>28-29</td><td>36-37</td><td>31-32</td></tr><tr><td>30</td><td>30-31</td><td>38-39</td><td>31-32</td></tr><tr><td>32</td><td>32-33</td><td>40-41</td><td>31-32</td></tr><tr><td>34</td><td>34-35</td><td>42-43</td><td>31-32</td></tr><tr><td>36</td><td>36-37</td><td>44-45</td><td>31-32</td></tr><tr><td>38</td><td>38-39</td><td>46-47</td><td>31-32</td></tr><tr><td>40</td><td>40-41</td><td>48-49</td><td>31-32</td></tr></tbody></table><h3>Panjabi Sizes</h3><table><thead><tr><th>Size</th><th>Chest (inches)</th><th>Length (inches)</th></tr></thead><tbody><tr><td>38</td><td>38</td><td>42</td></tr><tr><td>40</td><td>40</td><td>43</td></tr><tr><td>42</td><td>42</td><td>44</td></tr><tr><td>44</td><td>44</td><td>45</td></tr></tbody></table>',1,'Size Guide - R M Fashion House','Complete size guide for men\'s clothing at R M Fashion House',NULL,NULL);
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `method` enum('cod','bkash_send_money') NOT NULL,
  `status` enum('unpaid','awaiting_verification','paid','rejected','refunded') NOT NULL DEFAULT 'unpaid',
  `bkash_trxid` varchar(32) DEFAULT NULL,
  `bkash_sender` varchar(11) DEFAULT NULL,
  `bkash_amount_sent` int(10) unsigned DEFAULT NULL,
  `bkash_receiver_number` varchar(11) DEFAULT NULL,
  `amount` int(10) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `collected_at` timestamp NULL DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_bkash_trxid_unique` (`bkash_trxid`),
  KEY `payments_verified_by_foreign` (`verified_by`),
  KEY `payments_order_id_method_index` (`order_id`,`method`),
  KEY `payments_status_index` (`status`),
  KEY `payments_bkash_trxid_index` (`bkash_trxid`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view_dashboard','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(2,'view_orders','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(3,'view_order_details','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(4,'approve_orders','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(5,'verify_bkash_payments','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(6,'payments.verify','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(7,'change_order_status','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(8,'manage_order_courier','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(9,'mark_cod_collected','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(10,'print_invoices','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(11,'print_packing_slips','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(12,'export_orders','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(13,'cancel_orders','web','2026-12-12 13:06:36','2026-12-12 13:06:36'),(14,'view_products','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(15,'create_products','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(16,'edit_products','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(17,'delete_products','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(18,'manage_product_stock','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(19,'view_cost_price','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(20,'view_categories','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(21,'manage_categories','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(22,'view_colors','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(23,'manage_colors','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(24,'view_size_charts','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(25,'manage_size_charts','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(26,'view_banners','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(27,'manage_banners','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(28,'view_pages','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(29,'manage_pages','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(30,'view_customers','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(31,'manage_customers','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(32,'blacklist_customers','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(33,'view_coupons','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(34,'manage_coupons','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(35,'view_settings','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(36,'manage_settings','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(37,'manage_payment_settings','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(38,'manage_delivery_settings','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(39,'view_seo','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(40,'manage_seo','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(41,'view_delivery_zones','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(42,'manage_delivery_zones','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(43,'view_districts','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(44,'manage_districts','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(45,'view_users','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(46,'manage_users','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(47,'view_roles','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(48,'manage_roles','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(49,'view_reports','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(50,'view_profit_reports','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(51,'view_activity_log','web','2026-12-12 13:06:37','2026-12-12 13:06:37');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `sku` varchar(255) NOT NULL,
  `size` varchar(16) NOT NULL,
  `color_id` bigint(20) unsigned DEFAULT NULL,
  `price` int(10) unsigned DEFAULT NULL,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `low_stock_threshold` int(10) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_sku_unique` (`sku`),
  UNIQUE KEY `product_variants_product_id_size_color_id_unique` (`product_id`,`size`,`color_id`),
  KEY `product_variants_color_id_foreign` (`color_id`),
  KEY `product_variants_product_id_is_active_index` (`product_id`,`is_active`),
  CONSTRAINT `product_variants_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'RM-AE-DNM-DAR-30','30',12,NULL,11,5,1,1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(2,1,'RM-AE-DNM-DAR-32','32',12,NULL,14,5,1,2,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(3,1,'RM-AE-DNM-DAR-34','34',12,NULL,8,5,1,3,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(4,1,'RM-AE-DNM-DAR-36','36',12,NULL,11,5,1,4,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(5,1,'RM-AE-DNM-DAR-38','38',12,NULL,14,5,1,5,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(6,1,'RM-AE-DNM-DAR-40','40',12,NULL,8,5,1,6,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(7,1,'RM-AE-DNM-BLA-30','30',1,NULL,11,5,1,7,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(8,1,'RM-AE-DNM-BLA-32','32',1,NULL,14,5,1,8,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(9,1,'RM-AE-DNM-BLA-34','34',1,NULL,8,5,1,9,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(10,1,'RM-AE-DNM-BLA-36','36',1,NULL,11,5,1,10,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(11,1,'RM-AE-DNM-BLA-38','38',1,NULL,14,5,1,11,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(12,1,'RM-AE-DNM-BLA-40','40',1,NULL,8,5,1,12,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(13,2,'RM-WL-DNM-DAR-30','30',12,NULL,10,5,1,1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(14,2,'RM-WL-DNM-DAR-32','32',12,NULL,13,5,1,2,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(15,2,'RM-WL-DNM-DAR-34','34',12,NULL,8,5,1,3,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(16,2,'RM-WL-DNM-DAR-36','36',12,NULL,11,5,1,4,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(17,2,'RM-WL-DNM-DAR-38','38',12,NULL,14,5,1,5,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(18,2,'RM-WL-DNM-DAR-40','40',12,NULL,9,5,1,6,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(19,2,'RM-WL-DNM-CHA-30','30',11,NULL,12,5,1,7,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(20,2,'RM-WL-DNM-CHA-32','32',11,NULL,7,5,1,8,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(21,2,'RM-WL-DNM-CHA-34','34',11,NULL,10,5,1,9,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(22,2,'RM-WL-DNM-CHA-36','36',11,NULL,13,5,1,10,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(23,2,'RM-WL-DNM-CHA-38','38',11,NULL,8,5,1,11,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(24,2,'RM-WL-DNM-CHA-40','40',11,NULL,11,5,1,12,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(25,3,'RM-NS-DNM-MED-30','30',13,NULL,9,5,1,1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(26,3,'RM-NS-DNM-MED-32','32',13,NULL,12,5,1,2,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(27,3,'RM-NS-DNM-MED-34','34',13,NULL,8,5,1,3,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(28,3,'RM-NS-DNM-MED-36','36',13,NULL,11,5,1,4,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(29,3,'RM-NS-DNM-MED-38','38',13,NULL,7,5,1,5,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(30,3,'RM-NS-DNM-MED-40','40',13,NULL,10,5,1,6,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(31,3,'RM-NS-DNM-BLA-30','30',1,NULL,6,5,1,7,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(32,3,'RM-NS-DNM-BLA-32','32',1,NULL,9,5,1,8,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(33,3,'RM-NS-DNM-BLA-34','34',1,NULL,12,5,1,9,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(34,3,'RM-NS-DNM-BLA-36','36',1,NULL,8,5,1,10,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(35,3,'RM-NS-DNM-BLA-38','38',1,NULL,11,5,1,11,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(36,3,'RM-NS-DNM-BLA-40','40',1,NULL,7,5,1,12,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(37,4,'RM-KF-DNM-MED-30','30',13,NULL,13,5,1,1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(38,4,'RM-KF-DNM-MED-32','32',13,NULL,16,5,1,2,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(39,4,'RM-KF-DNM-MED-34','34',13,NULL,10,5,1,3,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(40,4,'RM-KF-DNM-MED-36','36',13,NULL,13,5,1,4,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(41,4,'RM-KF-DNM-MED-38','38',13,NULL,16,5,1,5,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(42,4,'RM-KF-DNM-MED-40','40',13,NULL,10,5,1,6,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(43,4,'RM-KF-DNM-NAV-30','30',3,NULL,13,5,1,7,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(44,4,'RM-KF-DNM-NAV-32','32',3,NULL,16,5,1,8,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(45,4,'RM-KF-DNM-NAV-34','34',3,NULL,10,5,1,9,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(46,4,'RM-KF-DNM-NAV-36','36',3,NULL,13,5,1,10,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(47,4,'RM-KF-DNM-NAV-38','38',3,NULL,16,5,1,11,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(48,4,'RM-KF-DNM-NAV-40','40',3,NULL,10,5,1,12,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(49,5,'RM-TJ-MW-MED-30','30',13,NULL,11,5,1,1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(50,5,'RM-TJ-MW-MED-32','32',13,NULL,14,5,1,2,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(51,5,'RM-TJ-MW-MED-34','34',13,NULL,9,5,1,3,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(52,5,'RM-TJ-MW-MED-36','36',13,NULL,12,5,1,4,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(53,5,'RM-TJ-MW-MED-38','38',13,NULL,15,5,1,5,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(54,5,'RM-TJ-MW-MED-40','40',13,NULL,10,5,1,6,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(55,6,'RM-LV-CHINO-BEI-30','30',8,NULL,10,5,1,1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(56,6,'RM-LV-CHINO-BEI-32','32',8,NULL,13,5,1,2,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(57,6,'RM-LV-CHINO-BEI-34','34',8,NULL,8,5,1,3,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(58,6,'RM-LV-CHINO-BEI-36','36',8,NULL,11,5,1,4,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(59,6,'RM-LV-CHINO-BEI-38','38',8,NULL,14,5,1,5,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(60,6,'RM-LV-CHINO-BEI-40','40',8,NULL,9,5,1,6,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(61,6,'RM-LV-CHINO-OLI-30','30',4,NULL,12,5,1,7,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(62,6,'RM-LV-CHINO-OLI-32','32',4,NULL,7,5,1,8,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(63,6,'RM-LV-CHINO-OLI-34','34',4,NULL,10,5,1,9,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(64,6,'RM-LV-CHINO-OLI-36','36',4,NULL,13,5,1,10,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(65,6,'RM-LV-CHINO-OLI-38','38',4,NULL,8,5,1,11,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(66,6,'RM-LV-CHINO-OLI-40','40',4,NULL,11,5,1,12,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(67,6,'RM-LV-CHINO-NAV-30','30',3,NULL,14,5,1,13,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(68,6,'RM-LV-CHINO-NAV-32','32',3,NULL,9,5,1,14,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(69,6,'RM-LV-CHINO-NAV-34','34',3,NULL,12,5,1,15,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(70,6,'RM-LV-CHINO-NAV-36','36',3,NULL,7,5,1,16,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(71,6,'RM-LV-CHINO-NAV-38','38',3,NULL,10,5,1,17,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(72,6,'RM-LV-CHINO-NAV-40','40',3,NULL,13,5,1,18,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(73,7,'RM-CL-STR-DAR-30','30',12,NULL,11,5,1,1,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(74,7,'RM-CL-STR-DAR-32','32',12,NULL,14,5,1,2,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(75,7,'RM-CL-STR-DAR-34','34',12,NULL,9,5,1,3,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(76,7,'RM-CL-STR-DAR-36','36',12,NULL,12,5,1,4,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(77,7,'RM-CL-STR-DAR-38','38',12,NULL,15,5,1,5,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(78,7,'RM-CL-STR-DAR-40','40',12,NULL,10,5,1,6,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(79,7,'RM-CL-STR-BLA-30','30',1,NULL,13,5,1,7,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(80,7,'RM-CL-STR-BLA-32','32',1,NULL,8,5,1,8,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(81,7,'RM-CL-STR-BLA-34','34',1,NULL,11,5,1,9,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(82,7,'RM-CL-STR-BLA-36','36',1,NULL,14,5,1,10,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(83,7,'RM-CL-STR-BLA-38','38',1,NULL,9,5,1,11,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(84,7,'RM-CL-STR-BLA-40','40',1,NULL,12,5,1,12,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(85,8,'RM-JJ-JGR-BEI-M','M',8,NULL,11,5,1,1,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(86,8,'RM-JJ-JGR-BEI-L','L',8,NULL,14,5,1,2,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(87,8,'RM-JJ-JGR-BEI-XL','XL',8,NULL,9,5,1,3,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(88,8,'RM-JJ-JGR-BEI-XXL','XXL',8,NULL,12,5,1,4,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(89,9,'RM-WB-JKT-BLA-M','M',1,NULL,2,5,1,1,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(90,9,'RM-WB-JKT-BLA-L','L',1,NULL,2,5,1,2,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(91,9,'RM-WB-JKT-BLA-XL','XL',1,NULL,2,5,1,3,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(92,9,'RM-WB-JKT-BLA-XXL','XXL',1,NULL,2,5,1,4,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(93,9,'RM-WB-JKT-OLI-M','M',4,NULL,2,5,1,5,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(94,9,'RM-WB-JKT-OLI-L','L',4,NULL,2,5,1,6,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(95,9,'RM-WB-JKT-OLI-XL','XL',4,NULL,2,5,1,7,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(96,9,'RM-WB-JKT-OLI-XXL','XXL',4,NULL,2,5,1,8,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(97,10,'RM-FW-TSH-BLA-M','M',1,NULL,11,5,1,1,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(98,10,'RM-FW-TSH-BLA-L','L',1,NULL,14,5,1,2,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(99,10,'RM-FW-TSH-BLA-XL','XL',1,NULL,8,5,1,3,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(100,10,'RM-FW-TSH-BLA-XXL','XXL',1,NULL,11,5,1,4,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(101,10,'RM-FW-TSH-CHA-M','M',11,NULL,14,5,1,5,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(102,10,'RM-FW-TSH-CHA-L','L',11,NULL,8,5,1,6,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(103,10,'RM-FW-TSH-CHA-XL','XL',11,NULL,11,5,1,7,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(104,10,'RM-FW-TSH-CHA-XXL','XXL',11,NULL,14,5,1,8,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(105,10,'RM-FW-TSH-NAV-M','M',3,NULL,8,5,1,9,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(106,10,'RM-FW-TSH-NAV-L','L',3,NULL,11,5,1,10,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(107,10,'RM-FW-TSH-NAV-XL','XL',3,NULL,14,5,1,11,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(108,10,'RM-FW-TSH-NAV-XXL','XXL',3,NULL,8,5,1,12,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(109,11,'RM-PQ-HDY-LIG-M','M',14,NULL,12,5,1,1,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(110,11,'RM-PQ-HDY-LIG-L','L',14,NULL,15,5,1,2,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(111,11,'RM-PQ-HDY-LIG-XL','XL',14,NULL,18,5,1,3,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(112,11,'RM-PQ-HDY-LIG-XXL','XXL',14,NULL,11,5,1,4,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(113,11,'RM-PQ-HDY-BLA-M','M',1,NULL,14,5,1,5,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(114,11,'RM-PQ-HDY-BLA-L','L',1,NULL,17,5,1,6,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(115,11,'RM-PQ-HDY-BLA-XL','XL',1,NULL,10,5,1,7,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(116,11,'RM-PQ-HDY-BLA-XXL','XXL',1,NULL,13,5,1,8,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(117,11,'RM-PQ-HDY-GRE-M','M',5,NULL,16,5,1,9,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(118,11,'RM-PQ-HDY-GRE-L','L',5,NULL,9,5,1,10,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(119,11,'RM-PQ-HDY-GRE-XL','XL',5,NULL,12,5,1,11,'2026-12-20 08:55:52','2026-12-20 08:55:52'),(120,11,'RM-PQ-HDY-GRE-XXL','XXL',5,NULL,15,5,1,12,'2026-12-20 08:55:52','2026-12-20 08:55:52');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `fabric` varchar(255) DEFAULT NULL,
  `fit` varchar(255) DEFAULT NULL,
  `care` text DEFAULT NULL,
  `price` int(10) unsigned NOT NULL,
  `compare_at_price` int(10) unsigned DEFAULT NULL,
  `cost_price` int(10) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `size_chart_id` bigint(20) unsigned DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `sold_count` int(10) unsigned NOT NULL DEFAULT 0,
  `views` int(10) unsigned NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_is_active_category_id_index` (`is_active`,`category_id`),
  KEY `products_is_featured_index` (`is_featured`),
  KEY `products_size_chart_id_foreign` (`size_chart_id`),
  FULLTEXT KEY `products_name_name_bn_sku_fulltext` (`name`,`name_bn`,`sku`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `products_size_chart_id_foreign` FOREIGN KEY (`size_chart_id`) REFERENCES `size_charts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,6,'American Eagle Denim Jeans','আমেরিকান ঈগল ডেনিম জিন্স','american-eagle-denim-jeans','RM-AE-DNM','<p>Popular casual American Eagle denim crafted from durable denim cotton with 100% colour guarantee and 6-month guarantee.</p>','<p>Popular casual American Eagle denim crafted from durable denim cotton with 100% colour guarantee and 6-month guarantee.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> American Eagle</li>\r\n    <li><strong>Fabric:</strong> Denim Cotton (2% Stretch — subject to final confirmation)</li>\r\n    <li><strong>Fit:</strong> Slim-Straight Everyday Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳1,550</li>\r\n    <li><strong>Offer Price:</strong> ৳1,000 (35% off)</li>\r\n</ul><p>\r\nGuarantees</p>\r\n\r\n<ul><li><strong>100% Colour Guarantee</strong></li><li><strong>6-Month Money-back Guarantee (terms apply)</strong></li></ul><p>\r\nDelivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Denim Cotton (2% Stretch — subject to final confirmation)</p>','Slim-Straight Everyday Fit','<p>Wash inside out with mild detergent in cold water. Do not bleach. Dry in shade.</p>',100000,155000,NULL,1,1,1,3,'American Eagle Denim Jeans — R M Fashion House','Shop American Eagle Denim Jeans (Waist 30–40) in Bangladesh at ৳1,000. Denim cotton, 100% colour guarantee, 6-month guarantee.',0,0,'2026-12-20 08:55:51','2026-12-20 08:55:51','2026-12-20 08:55:51',NULL),(2,6,'Woodland Denim Jeans','উডল্যান্ড ডেনিম জিন্স','woodland-denim-jeans','RM-WL-DNM','<p>Premium Woodland denim jeans in Waist 30–40. Regular retail ৳3,290 — now ৳1,490 with 100% colour guarantee.</p>','<p>Premium Woodland denim jeans in Waist 30–40. Regular retail ৳3,290 — now ৳1,490 with 100% colour guarantee.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> Woodland</li>\r\n    <li><strong>Fabric:</strong> Premium Denim Cotton (2% Stretch — subject to final confirmation)</li>\r\n    <li><strong>Fit:</strong> Regular Straight Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳3,290</li>\r\n    <li><strong>Offer Price:</strong> ৳1,490 (55% off)</li>\r\n</ul><p>\r\nGuarantees</p>\r\n\r\n<ul><li><strong>100% Colour Guarantee</strong></li><li><strong>6-Month Money-back Guarantee (terms apply)</strong></li></ul><p>\r\nDelivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Premium Denim Cotton (2% Stretch — subject to final confirmation)</p>','Regular Straight Fit','<p>Wash inside out in cold water. Avoid tumble drying. Iron on medium heat if needed.</p>',149000,329000,NULL,1,1,1,3,'Woodland Denim Jeans — R M Fashion House','Premium Woodland Denim Jeans (Waist 30–40) at ৳1,490 (Regular ৳3,290). 100% colour guarantee & 6-month guarantee.',0,0,'2026-12-20 08:55:51','2026-12-20 08:55:51','2026-12-20 08:55:51',NULL),(3,6,'Nostrum Denim Jeans','নস্ট্রাম ডেনিম জিন্স','nostrum-denim-jeans','RM-NS-DNM','<p>Top-tier Nostrum Denim Jeans with refined finish and lasting colour. Waist 30–40, offer price ৳1,690 (Regular ৳3,690).</p>','<p>Top-tier Nostrum Denim Jeans with refined finish and lasting colour. Waist 30–40, offer price ৳1,690 (Regular ৳3,690).</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> Nostrum</li>\r\n    <li><strong>Fabric:</strong> Heavyweight Denim Cotton (2% Stretch — subject to final confirmation)</li>\r\n    <li><strong>Fit:</strong> Tailored Straight Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳3,690</li>\r\n    <li><strong>Offer Price:</strong> ৳1,690 (54% off)</li>\r\n</ul><p>\r\nGuarantees</p>\r\n\r\n<ul><li><strong>100% Colour Guarantee</strong></li><li><strong>6-Month Money-back Guarantee (terms apply)</strong></li></ul><p>\r\nDelivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Heavyweight Denim Cotton (2% Stretch — subject to final confirmation)</p>','Tailored Straight Fit','<p>Cold gentle wash inside out. Wash dark colours separately. Line dry in shade.</p>',169000,369000,NULL,1,1,1,3,'Nostrum Denim Jeans — R M Fashion House','Buy Nostrum Denim Jeans (Waist 30–40) in Bangladesh at ৳1,690 (Regular ৳3,690). 100% colour guarantee & 6-month guarantee.',0,0,'2026-12-20 08:55:51','2026-12-20 08:55:51','2026-12-20 08:55:51',NULL),(4,6,'Kingfisher Denim Jeans','কিংফিশার ডেনিম জিন্স','kingfisher-denim-jeans','RM-KF-DNM','<p>Value-packed Kingfisher denim jeans built for daily comfort. Waist 30–40 at just ৳990 with 100% colour guarantee.</p>','<p>Value-packed Kingfisher denim jeans built for daily comfort. Waist 30–40 at just ৳990 with 100% colour guarantee.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> Kingfisher</li>\r\n    <li><strong>Fabric:</strong> Denim Cotton (2% Stretch — subject to final confirmation)</li>\r\n    <li><strong>Fit:</strong> Comfortable Everyday Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳1,690</li>\r\n    <li><strong>Offer Price:</strong> ৳990 (41% off)</li>\r\n</ul><p>\r\nGuarantees</p>\r\n\r\n<ul><li><strong>100% Colour Guarantee</strong></li><li><strong>6-Month Money-back Guarantee (terms apply)</strong></li></ul><p>\r\nDelivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Denim Cotton (2% Stretch — subject to final confirmation)</p>','Comfortable Everyday Fit','<p>Machine wash cold inside out. Do not use harsh bleach. Dry naturally in shade.</p>',99000,169000,NULL,1,0,1,3,'Kingfisher Denim Jeans — R M Fashion House','Budget-friendly Kingfisher Denim Jeans (Waist 30–40) at ৳990. Denim cotton with 100% colour guarantee & 6-month guarantee.',0,0,'2026-12-20 08:55:51','2026-12-20 08:55:51','2026-12-20 08:55:51',NULL),(5,6,'Tommy Jeans Medium Wash','টমি জিন্স মিডিয়াম ওয়াশ','tommy-jeans-medium-wash','RM-TJ-MW','<p>Timeless medium-wash Tommy Jeans denim suited for casual outings, office Fridays, and everyday wear.</p>','<p>Timeless medium-wash Tommy Jeans denim suited for casual outings, office Fridays, and everyday wear.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> Tommy Jeans</li>\r\n    <li><strong>Fabric:</strong> Medium Wash Denim Cotton</li>\r\n    <li><strong>Fit:</strong> Classic Straight Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳1,500</li>\r\n    <li><strong>Offer Price:</strong> ৳1,000 (33% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Medium Wash Denim Cotton</p>','Classic Straight Fit','<p>Cold wash inside out. Do not bleach. Hang dry away from direct sunlight.</p>',100000,150000,NULL,1,0,0,3,'Tommy Jeans Medium Wash — R M Fashion House','Shop Tommy Jeans Medium Wash (Waist 30–40) at ৳1,000. Nationwide delivery with COD & bKash.',0,0,'2026-12-20 08:55:51','2026-12-20 08:55:51','2026-12-20 08:55:51',NULL),(6,7,'Levi\'s Gabardine Twill Chino','লিভাইস গ্যাবার্ডিন টুইল চিনো','levis-gabardine-twill-chino','RM-LV-CHINO','<p>Clean gabardine twill chino trousers ideal for smart-casual styling. Pairs effortlessly with shirts and polos.</p>','<p>Clean gabardine twill chino trousers ideal for smart-casual styling. Pairs effortlessly with shirts and polos.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> Levi\'s</li>\r\n    <li><strong>Fabric:</strong> Gabardine Twill Cotton</li>\r\n    <li><strong>Fit:</strong> Smart Tapered Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳1,550</li>\r\n    <li><strong>Offer Price:</strong> ৳1,250 (19% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Gabardine Twill Cotton</p>','Smart Tapered Fit','<p>Machine wash cold with similar colours. Low heat iron.</p>',125000,155000,NULL,1,0,0,3,'Levi\'s Gabardine Twill Chino — R M Fashion House','Smart Levi\'s Gabardine Twill Chino in Bangladesh at ৳1,250. Confirm waist sizes before ordering.',0,1,'2026-12-20 08:55:51','2026-12-20 08:55:51','2026-12-20 08:59:10',NULL),(7,6,'Classic Straight-Fit Stretch Denim','ক্লাসিক স্ট্রেট-ফিট স্ট্রেচ ডেনিম','classic-straight-fit-stretch-denim','RM-CL-STR','<p>Comfortable straight-fit stretch denim designed for effortless all-day movement and clean styling.</p>','<p>Comfortable straight-fit stretch denim designed for effortless all-day movement and clean styling.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> R M Fashion House</li>\r\n    <li><strong>Fabric:</strong> Stretch Denim Cotton</li>\r\n    <li><strong>Fit:</strong> Classic Straight Fit</li>\r\n    <li><strong>Available Sizes:</strong> 30, 32, 34, 36, 38, 40</li>\r\n    <li><strong>Regular Price:</strong> ৳1,550</li>\r\n    <li><strong>Offer Price:</strong> ৳1,000 (35% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Stretch Denim Cotton</p>','Classic Straight Fit','<p>Wash inside out in cold water. Line dry in shade.</p>',100000,155000,NULL,1,0,0,3,'Classic Straight-Fit Stretch Denim — R M Fashion House','Shop Classic Straight-Fit Stretch Denim at ৳1,000 (Regular ৳1,550). Cash on Delivery across Bangladesh.',0,0,'2026-12-20 08:55:52','2026-12-20 08:55:52','2026-12-20 08:55:52',NULL),(8,51,'Jack & Jones Beige Knit Jogger','জ্যাক অ্যান্ড জোন্স বেজ নিট জগার','jack-jones-beige-knit-jogger','RM-JJ-JGR','<p>Soft beige knit jogger from Jack &amp; Jones — relaxed everyday comfort at ৳600 (40% off).</p>','<p>Soft beige knit jogger from Jack &amp; Jones — relaxed everyday comfort at ৳600 (40% off).</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> Jack &amp; Jones</li>\r\n    <li><strong>Fabric:</strong> Soft Knit Cotton Blend</li>\r\n    <li><strong>Fit:</strong> Relaxed Tapered Jogger Fit</li>\r\n    <li><strong>Available Sizes:</strong> M, L, XL, XXL</li>\r\n    <li><strong>Regular Price:</strong> ৳1,000</li>\r\n    <li><strong>Offer Price:</strong> ৳600 (40% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Soft Knit Cotton Blend</p>','Relaxed Tapered Jogger Fit','<p>Machine wash cold. Do not bleach. Tumble dry low or dry flat.</p>',60000,100000,NULL,1,0,0,3,'Jack & Jones Beige Knit Jogger — R M Fashion House','Buy Jack & Jones Beige Knit Jogger at ৳600 (Regular ৳1,000) with nationwide delivery in Bangladesh.',0,0,'2026-12-20 08:55:52','2026-12-20 08:55:52','2026-12-20 08:55:52',NULL),(9,10,'Minimalist Hooded Windbreaker Jacket','মিনিমালিস্ট হুডেড উইন্ডব্রেকার জ্যাকেট','minimalist-hooded-windbreaker-jacket','RM-WB-JKT','<p>Sleek hooded windbreaker jacket with elastic hem for wind protection and clean streetwear style. 24% off — limited stock.</p>','<p>Sleek hooded windbreaker jacket with elastic hem for wind protection and clean streetwear style. 24% off — limited stock.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> R M Fashion House</li>\r\n    <li><strong>Fabric:</strong> Lightweight Weather-Resistant Shell</li>\r\n    <li><strong>Fit:</strong> Regular Layering Fit</li>\r\n    <li><strong>Available Sizes:</strong> M, L, XL, XXL</li>\r\n    <li><strong>Regular Price:</strong> ৳2,050</li>\r\n    <li><strong>Offer Price:</strong> ৳1,550 (24% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Lightweight Weather-Resistant Shell</p>','Regular Layering Fit','<p>Gentle cold wash or wipe clean with a damp cloth. Do not iron directly on outer shell.</p>',155000,205000,NULL,1,1,1,1,'Minimalist Hooded Windbreaker Jacket — R M Fashion House','Shop Minimalist Hooded Windbreaker Jacket at ৳1,550 (24% off). Limited stock available with nationwide delivery.',0,0,'2026-12-20 08:55:52','2026-12-20 08:55:52','2026-12-20 08:55:52',NULL),(10,2,'Heavyweight Fleece-Lined Winter T-Shirt','হেভিওয়েট ফ্লিস-লাইন্ড উইন্টার টি-শার্ট','heavyweight-fleece-lined-winter-t-shirt','RM-FW-TSH','<p>Warm heavyweight winter tee with soft fleece lining for cold-weather comfort. Wear solo or layer under jackets.</p>','<p>Warm heavyweight winter tee with soft fleece lining for cold-weather comfort. Wear solo or layer under jackets.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> R M Fashion House</li>\r\n    <li><strong>Fabric:</strong> Heavyweight Cotton with Soft Fleece Lining</li>\r\n    <li><strong>Fit:</strong> Regular Warm Fit</li>\r\n    <li><strong>Available Sizes:</strong> M, L, XL, XXL</li>\r\n    <li><strong>Regular Price:</strong> ৳650</li>\r\n    <li><strong>Offer Price:</strong> ৳550 (15% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Heavyweight Cotton with Soft Fleece Lining</p>','Regular Warm Fit','<p>Machine wash cold with similar colours. Do not bleach. Dry in shade.</p>',55000,65000,NULL,1,0,1,1,'Heavyweight Fleece-Lined Winter T-Shirt — R M Fashion House','Cozy heavyweight fleece-lined winter t-shirt at ৳550 (15% off). Fast delivery across Bangladesh.',0,1,'2026-12-20 08:55:52','2026-12-20 08:55:52','2026-12-20 09:13:06',NULL),(11,9,'Premium Quality Hoodie','প্রিমিয়াম কোয়ালিটি হুডি','premium-quality-hoodie','RM-PQ-HDY','<p>Cozy everyday hoodie at 52% off — regular ৳1,250, now just ৳600. Soft feel, clean silhouette, built for winter.</p>','<p>Cozy everyday hoodie at 52% off — regular ৳1,250, now just ৳600. Soft feel, clean silhouette, built for winter.</p><p>\r\nProduct Specifications\r\n</p>\r\n\r\n<ul>\r\n    <li><strong>Brand:</strong> R M Fashion House</li>\r\n    <li><strong>Fabric:</strong> Soft Cotton Fleece Blend</li>\r\n    <li><strong>Fit:</strong> Relaxed Comfort Fit</li>\r\n    <li><strong>Available Sizes:</strong> M, L, XL, XXL</li>\r\n    <li><strong>Regular Price:</strong> ৳1,250</li>\r\n    <li><strong>Offer Price:</strong> ৳600 (52% off)</li>\r\n</ul>\r\n\r\n<p>Delivery &amp; Payment\r\n</p>\r\n\r\n<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>','<p>Soft Cotton Fleece Blend</p>','Relaxed Comfort Fit','<p>Wash cold inside out. Do not bleach. Lay flat or hang to dry.</p>',60000,125000,NULL,1,1,1,1,'Premium Quality Hoodie — R M Fashion House','Grab the Premium Quality Hoodie at ৳600 (52% off, Regular ৳1,250). Cash on Delivery & bKash available.',0,0,'2026-12-20 08:55:52','2026-12-20 08:55:52','2026-12-20 08:55:52',NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(1,2),(1,3),(2,1),(2,2),(2,3),(3,1),(3,2),(3,3),(4,1),(4,2),(5,1),(5,2),(6,1),(6,2),(7,1),(7,2),(7,3),(8,1),(8,2),(8,3),(9,1),(9,2),(9,3),(10,1),(10,2),(10,3),(11,1),(11,2),(11,3),(12,1),(12,2),(13,1),(13,2),(14,1),(14,2),(14,3),(15,1),(15,2),(16,1),(16,2),(16,3),(17,1),(17,2),(18,1),(18,2),(18,3),(19,1),(19,2),(20,1),(20,2),(20,3),(21,1),(21,2),(22,1),(22,2),(22,3),(23,1),(23,2),(24,1),(24,2),(24,3),(25,1),(25,2),(26,1),(26,2),(26,3),(27,1),(27,2),(28,1),(28,2),(28,3),(29,1),(29,2),(30,1),(30,2),(30,3),(31,1),(31,2),(31,3),(32,1),(32,2),(32,3),(33,1),(33,2),(33,3),(34,1),(34,2),(35,1),(35,2),(35,3),(36,1),(36,2),(37,1),(37,2),(38,1),(38,2),(39,1),(39,2),(40,1),(40,2),(41,1),(41,2),(41,3),(42,1),(42,2),(43,1),(43,2),(43,3),(44,1),(44,2),(45,1),(45,2),(46,1),(47,1),(48,1),(49,1),(49,2),(49,3),(50,1),(50,2),(51,1),(51,2),(51,3);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'owner','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(2,'manager','web','2026-12-12 13:06:37','2026-12-12 13:06:37'),(3,'staff','web','2026-12-12 13:06:37','2026-12-12 13:06:37');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'store_name','R M Fashion House','string','store',NULL,NULL),(2,'store_phone','+880 1713-993667','string','store',NULL,NULL),(3,'store_email','shop@rmfashionhouse.com','string','store',NULL,NULL),(4,'store_website','https://rmfashionhouse.com','string','store',NULL,NULL),(5,'store_description','','string','store',NULL,NULL),(6,'store_logo','branding/nPppR6t8NqpqG6UOSU1e5M9Mad6emeUtD1tDrCUS.png','string','branding',NULL,NULL),(7,'store_favicon','','string','branding',NULL,NULL),(8,'whatsapp_number','+880 1713-993667','string','store',NULL,NULL),(9,'whatsapp_api_number','8801713993667','string','store',NULL,NULL),(10,'facebook_url','','string','seo_social',NULL,NULL),(11,'instagram_url','','string','seo_social',NULL,NULL),(12,'tiktok_url','','string','seo_social',NULL,NULL),(13,'messenger_url','','string','store',NULL,NULL),(14,'store_address','Opposite Pother Bazar Clinic\nDighalia Road, Pother Bazar\nUpazila: Dighalia, District: Khulna-9220','string','store',NULL,NULL),(15,'bkash_number','01713993667','string','payments',NULL,NULL),(16,'bkash_instructions_bn','বিকাশ পেমেন্টের জন্য 01713993667 নম্বরে Send Money করুন। তারপর TrxID এবং প্রেরক নম্বর দিন।','string','payments',NULL,NULL),(17,'bkash_instructions_en','Send money to 01713993667 via bKash. Then enter TrxID and sender number.','string','payments',NULL,NULL),(18,'bkash_verify_hours','24','int','payments',NULL,NULL),(19,'cod_enabled','1','bool','payments',NULL,NULL),(20,'bkash_enabled','1','bool','payments',NULL,NULL),(21,'delivery_inside_dhaka','70','int','delivery',NULL,NULL),(22,'delivery_outside_dhaka','130','int','delivery',NULL,NULL),(23,'free_delivery_over','500000','int','delivery',NULL,NULL),(24,'low_stock_threshold','5','int','inventory',NULL,NULL),(25,'max_pending_orders_per_phone_per_day','3','int','security',NULL,NULL),(26,'min_order_amount','0','int','orders',NULL,NULL),(27,'announcement_text','','string','marketing',NULL,NULL),(28,'announcement_enabled','0','bool','marketing',NULL,NULL),(29,'announcement_link','','string','marketing',NULL,NULL),(30,'announcement_speed','normal','string','marketing',NULL,NULL),(31,'meta_pixel_id','','string','marketing',NULL,NULL),(32,'pixel_purchase_on','approved','string','marketing',NULL,NULL),(33,'invoice_footer_note','Thank you for shopping with us!','string','invoice',NULL,NULL),(34,'invoice_prefix','INV-','string','invoice',NULL,NULL),(35,'invoice_paper_size','A4','string','invoice',NULL,NULL),(36,'invoice_show_logo','1','bool','invoice',NULL,NULL),(37,'invoice_show_payment_details','1','bool','invoice',NULL,NULL),(38,'invoice_auto_email_on','placed','string','invoice',NULL,NULL),(39,'invoice_terms','Items may be exchanged within 7 days of delivery if unworn and with original tags intact.','string','invoice',NULL,NULL),(40,'mail_enabled','1','bool','mail',NULL,NULL),(41,'mail_driver','','string','mail',NULL,NULL),(42,'mail_host','','string','mail',NULL,NULL),(43,'mail_port','587','int','mail',NULL,NULL),(44,'mail_encryption','tls','string','mail',NULL,NULL),(45,'mail_username','','string','mail',NULL,NULL),(46,'mail_password','','encrypted','mail',NULL,NULL),(47,'mail_from_address','','string','mail',NULL,NULL),(48,'mail_from_name','','string','mail',NULL,NULL),(49,'mail_reply_to','','string','mail',NULL,NULL),(50,'maintenance_orders_paused','0','bool','maintenance',NULL,NULL),(51,'offers_landing_enabled','0','bool','marketing',NULL,NULL),(52,'header_menu','[]','json','navigation',NULL,NULL),(53,'footer_menu','[]','json','navigation',NULL,NULL),(54,'home_trust_enabled','0','bool','homepage',NULL,NULL),(55,'home_trust_1_title','','string','homepage',NULL,NULL),(56,'home_trust_1_subtitle','','string','homepage',NULL,NULL),(57,'home_trust_2_title','','string','homepage',NULL,NULL),(58,'home_trust_2_subtitle','','string','homepage',NULL,NULL),(59,'home_spotlight_enabled','0','bool','homepage',NULL,NULL),(60,'home_spotlight_eyebrow','','string','homepage',NULL,NULL),(61,'home_spotlight_title','','string','homepage',NULL,NULL),(62,'home_spotlight_subtitle','','string','homepage',NULL,NULL),(63,'home_spotlight_cta_label','','string','homepage',NULL,NULL),(64,'home_spotlight_cta_url','','string','homepage',NULL,NULL),(65,'home_spotlight_secondary_label','','string','homepage',NULL,NULL),(66,'home_spotlight_secondary_url','','string','homepage',NULL,NULL),(67,'delivery_inside_khulna','70','int','delivery',NULL,NULL),(68,'seo_title','R M Fashion House — Men\'s Denim, Jackets & Clothing in Bangladesh','string','seo_general',NULL,NULL),(69,'seo_description','Shop men\'s multi-brand denim jeans (American Eagle, Woodland, Nostrum, Kingfisher, Tommy Jeans), chinos, hoodies & windbreakers in Bangladesh. Cash on Delivery & bKash available.','string','seo_general',NULL,NULL),(70,'seo_keywords','R M Fashion House, men\'s fashion Bangladesh, denim jeans Bangladesh, American Eagle jeans BD, Woodland jeans BD, Nostrum denim, Kingfisher jeans, Tommy Jeans BD, winter hoodies BD, windbreaker jacket BD, mens clothing Khulna, online clothing store Bangladesh','string','seo_general',NULL,NULL),(71,'seo_author','R M Fashion House','string','seo_general',NULL,NULL),(72,'seo_website_name','R M Fashion House','string','seo_general',NULL,NULL),(73,'canonical_base_url','http://localhost','string','seo_general',NULL,NULL),(74,'default_meta_robots','index, follow','string','seo_general',NULL,NULL),(75,'default_seo_image','','string','seo_general',NULL,NULL),(76,'favicon_url','','string','seo_general',NULL,NULL),(77,'homepage_seo_title','R M Fashion House — Multi-Brand Men\'s Denim & Winter Fashion BD','string','seo_homepage',NULL,NULL),(78,'homepage_seo_description','Discover American Eagle, Woodland, Nostrum, Kingfisher & Tommy Jeans (Waist 30–40) plus hoodies, fleece tees & windbreakers. 100% colour guarantee on core denim & nationwide delivery from Khulna.','string','seo_homepage',NULL,NULL),(79,'homepage_seo_keywords','R M Fashion House, men\'s denim Bangladesh, jeans waist 30 to 40, men\'s winter hoodie BD, fleece t-shirt Bangladesh, windbreaker jacket BD, Khulna clothing store, COD bKash fashion','string','seo_homepage',NULL,NULL),(80,'homepage_canonical_url','','string','seo_homepage',NULL,NULL),(81,'homepage_og_image','','string','seo_homepage',NULL,NULL),(82,'homepage_robots','index, follow','string','seo_homepage',NULL,NULL),(83,'youtube_url','','string','seo_social',NULL,NULL),(84,'twitter_url','','string','seo_social',NULL,NULL),(85,'default_og_title','R M Fashion House — Men\'s Fashion & Denim Store BD','string','seo_social',NULL,NULL),(86,'default_og_description','Quality men\'s denim jeans, chinos, joggers, windbreakers & hoodies with nationwide delivery across Bangladesh.','string','seo_social',NULL,NULL),(87,'default_og_image','','string','seo_social',NULL,NULL),(88,'twitter_card_type','summary_large_image','string','seo_social',NULL,NULL),(89,'robots_txt','User-agent: *\nAllow: /\n\nDisallow: /admin\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order/\nDisallow: /track\nDisallow: /search\n\nSitemap: http://localhost/sitemap.xml','string','seo_robots',NULL,NULL),(90,'sitemap_enabled','1','bool','seo_sitemap',NULL,NULL);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `size_charts`
--

DROP TABLE IF EXISTS `size_charts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `size_charts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `headers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`headers`)),
  `rows` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`rows`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `size_charts`
--

LOCK TABLES `size_charts` WRITE;
/*!40000 ALTER TABLE `size_charts` DISABLE KEYS */;
INSERT INTO `size_charts` VALUES (1,'T-Shirt / Polo (inches)','টি-শার্ট / পোলো (ইঞ্চি)','[\"Size\",\"Chest\",\"Length\",\"Shoulder\"]','[[\"S\",\"36-38\",\"26-27\",\"16-17\"],[\"M\",\"38-40\",\"27-28\",\"17-18\"],[\"L\",\"40-42\",\"28-29\",\"17-18\"],[\"XL\",\"42-44\",\"29-30\",\"18-19\"],[\"XXL\",\"44-46\",\"30-31\",\"18-19\"],[\"3XL\",\"46-48\",\"31-32\",\"19-20\"]]',1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(2,'Shirt (inches)','শার্ট (ইঞ্চি)','[\"Size\",\"Chest\",\"Length\",\"Shoulder\",\"Sleeve\"]','[[\"S\",\"38-40\",\"28-29\",\"17-18\",\"24-25\"],[\"M\",\"40-42\",\"29-30\",\"18-19\",\"25-26\"],[\"L\",\"42-44\",\"30-31\",\"19-20\",\"25-26\"],[\"XL\",\"44-46\",\"31-32\",\"20-21\",\"26-27\"],[\"XXL\",\"46-48\",\"31-32\",\"21-22\",\"26-27\"],[\"3XL\",\"48-50\",\"33-34\",\"22-23\",\"27-28\"]]',1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(3,'Pants / Jeans (inches)','প্যান্ট / জিনস (ইঞ্চি)','[\"Size\",\"Waist\",\"Hip\",\"Inseam\"]','[[\"28\",\"28-29\",\"36-37\",\"31-32\"],[\"30\",\"30-31\",\"38-39\",\"31-32\"],[\"32\",\"32-33\",\"40-41\",\"31-32\"],[\"34\",\"34-35\",\"42-43\",\"31-32\"],[\"36\",\"36-37\",\"44-45\",\"31-32\"],[\"38\",\"38-39\",\"46-47\",\"31-32\"],[\"40\",\"40-41\",\"48-49\",\"31-32\"]]',1,'2026-12-20 08:55:51','2026-12-20 08:55:51'),(4,'Panjabi (inches)','পঞ্জাবি (ইঞ্চি)','[\"Size\",\"Chest\",\"Length\"]','[[\"38\",\"38\",\"42\"],[\"40\",\"40\",\"43\"],[\"42\",\"42\",\"44\"],[\"44\",\"44\",\"45\"]]',1,'2026-12-20 08:55:51','2026-12-20 08:55:51');
/*!40000 ALTER TABLE `size_charts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','shop@rmfashionhouse.com',NULL,NULL,'$2y$12$quot/komz1dFXWLdlMEn5.sTFhsjrXjKC/sVEfw6/QIYSqJxwScNi',1,NULL,NULL,'2026-12-12 13:06:37','2026-12-12 13:06:37');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'clothing_store'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-20 23:23:09
