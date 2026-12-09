/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: food_ordering
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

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
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES
(2,2,'Nguyễn Minh Anh (Văn phòng)','0912345678','Tòa nhà Keangnam Landmark 72, Phạm Hùng, Quận Nam Từ Liêm, Hà Nội',0,'2026-11-14 12:32:58','2026-12-09 14:48:21'),
(3,3,'Trần Bảo Ngọc','0987654321','Số 45 Phố Lý Thường Kiệt, Quận Hoàn Kiếm, Hà Nội',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(6,2,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội',1,'2026-12-09 14:48:20','2026-12-09 14:48:21');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `food_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `selected_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`selected_options`)),
  `item_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_items_cart_id_foreign` (`cart_id`),
  KEY `cart_items_food_id_foreign` (`food_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=264 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
INSERT INTO `cart_items` VALUES
(229,144,1,1,'[{\"id\":134,\"name\":\"Size 20cm (Ti\\u1ec7c 8\\u201310 ng\\u01b0\\u1eddi)\",\"group\":\"Size\",\"extra_price\":95000},{\"id\":135,\"name\":\"Vi\\u1ebft ch\\u1eef l\\u00ean b\\u00e1nh mi\\u1ec5n ph\\u00ed\",\"group\":\"Ph\\u1ee5 ki\\u1ec7n\",\"extra_price\":0}]','Chúc mừng sinh nhật Mẹ','2026-12-04 08:30:50','2026-12-04 08:30:50'),
(240,157,3,1,'[]',NULL,'2026-12-05 08:55:00','2026-12-05 08:55:00');
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_carts_user_id` (`user_id`),
  KEY `carts_session_id_index` (`session_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=184 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES
(20,1,'VvWEJLNDrFzdmtEXiSCcv9j3KhZkqsHUhdOrzLIc','2026-11-21 09:47:11','2026-11-21 09:47:11'),
(34,2,'da9ykKek5LinywLRBtbj9prD49WD6HfzTYcGkj7c','2026-11-21 10:20:44','2026-11-21 10:20:44'),
(144,NULL,'GiRKK2ef42I3T6bMQA0YpQqLVtI4GfppmZmFDuJS','2026-12-04 08:21:02','2026-12-04 08:21:02'),
(145,NULL,'iv4yedvU9VtXkUMAX4rFLVronEcCXNi4PKuC5z7q','2026-12-04 08:36:19','2026-12-04 08:36:19'),
(146,NULL,'DytwRnbxwHMOTg0jRbLCW3ougB3PRJPVoQ6XZlQF','2026-12-04 08:38:05','2026-12-04 08:38:05'),
(147,NULL,'06kibrlsZeOaWFD45iILcg0HtAXyUufXrHYtzQnw','2026-12-04 08:40:29','2026-12-04 08:40:29'),
(148,NULL,'GwUq98NFQBRU0rHQBicAeq2dqMCSwrhfwy4mSAg0','2026-12-04 08:40:50','2026-12-04 08:40:50'),
(149,NULL,'nfM2NVefpacR1DpIk3bkRxxqOCiakipfltKmkA88','2026-12-04 08:43:43','2026-12-04 08:43:43'),
(150,3,'6Pd3Q7tqPiY8VJDzEiv7ysDWBRpzv1ymcPwgS6sJ','2026-12-04 08:43:45','2026-12-04 08:43:45'),
(151,NULL,'VURisba6B0PHB5esIXyE7ulk2MIQQWoMLHDIC5SY','2026-12-04 08:45:09','2026-12-04 08:45:09'),
(152,NULL,'y9TEAu5scdu0GPiPXlSCKjU2OzI3rH2t7w6BGxyq','2026-12-04 08:46:37','2026-12-04 08:46:37'),
(153,NULL,'rT2A2GNyPD5aIGxTopPXPIjr0I3EHszQtPUhkcWW','2026-12-04 16:28:46','2026-12-04 16:28:46'),
(154,NULL,'Jq4sqmVIOx6IXVoCdPuzdfOMlNdLnUa040MQbFpd','2026-12-04 16:34:35','2026-12-04 16:34:35'),
(155,NULL,'jUbF2g4mocyyF6sReZx1Nqe1HmOynxzKvp45B18M','2026-12-04 16:52:22','2026-12-04 16:52:22'),
(156,NULL,'zQfawBeVfee3ng8bVriEBbGKn9pbgRHcJKZW1Pjh','2026-12-04 16:55:36','2026-12-04 16:55:36'),
(157,NULL,'kT5UvXzas6ErFom7rVoFl523JrgZmoY6zzx72v0G','2026-12-05 08:54:43','2026-12-05 08:54:43'),
(158,NULL,'s1NOMPMgoK1yxahnEuDtMtvroozJaNomVeqYps8E','2026-12-05 08:59:58','2026-12-05 08:59:58'),
(159,NULL,'VXoN7cIe7Bfqd999nZJThq0LCZp4lv9PKCeRCVE3','2026-12-05 09:02:38','2026-12-05 09:02:38'),
(160,NULL,'sJAioEL7qCpDUCFwsBh3G4NGCzTHUWhqZRbdMvLp','2026-12-05 09:08:31','2026-12-05 09:08:31'),
(161,NULL,'m7WEbHcRyOYXIagwMZCkG34m2vyw5t1sOFRT19FC','2026-12-05 09:08:43','2026-12-05 09:08:43'),
(162,NULL,'8hDchtABH9mXzbqaUIRmp1rfXtkYkWXzrGIjWFv8','2026-12-05 09:09:00','2026-12-05 09:09:00'),
(163,NULL,'ai9umE5rsNA353UB6S15E4FovoCIV98Nb73TEzO1','2026-12-05 09:09:22','2026-12-05 09:09:22'),
(164,NULL,'lhN6lurHzFjb40JB6pmX5ydM0mRX5Ft5ULkpAlnp','2026-12-05 09:47:02','2026-12-05 09:47:02'),
(165,NULL,'1UQTBmng9frWumA98dRVf3IhfiPxB7jtlSc5x5It','2026-12-05 10:11:18','2026-12-05 10:11:18'),
(166,NULL,'RQDIq4W4tOcpq36nLHKPGTavJcSaVNIUEcUvcdgp','2026-12-05 13:09:46','2026-12-05 13:09:46'),
(167,NULL,'mjghuR9IBaZWVmzGQs7qFMogeP4j7eKlJfZt7WmP','2026-12-05 13:11:09','2026-12-05 13:11:09'),
(168,NULL,'PTQMybB6mZhmU9TocymmQtUtL3jKIUSz3VHwKeJW','2026-12-05 13:16:17','2026-12-05 13:16:17'),
(169,NULL,'5fzferDyZ2LWOupsuDib2pKKCeYpHVQzsQmuvUdF','2026-12-05 13:18:28','2026-12-05 13:18:28'),
(170,NULL,'MEAVgIdiwWfI5a8M5CVpfFzONhUKKdWGAOkXKmnD','2026-12-05 13:19:23','2026-12-05 13:19:23'),
(171,NULL,'aPp6k4wBogsc6m1VTblagxRAMHWN1Z5dzFp5oG49','2026-12-05 13:20:23','2026-12-05 13:20:23'),
(172,NULL,'xXZ8NYQsRyZEjgLDf01pIvmZBMkvANHLTfVmQ6N0','2026-12-05 13:22:53','2026-12-05 13:22:53'),
(173,NULL,'8aEyJq1qxaP0vskF8WHZpFoWGBbGTJ8nD0zSKZFm','2026-12-05 13:23:31','2026-12-05 13:23:31'),
(174,NULL,'28swRdqVS1gO5pBiP1GXY8YNuXLPHlHBOKWIcSaL','2026-12-05 13:24:39','2026-12-05 13:24:39'),
(175,NULL,'Bhr7BGaxZl0uAdKqRQEa1La9yNzZXvMfGkN6ERST','2026-12-05 13:56:37','2026-12-05 13:56:37'),
(176,NULL,'6OC1114GRgW2eqo0noDkOu5RlCioffy4W2Gq9Y3W','2026-12-05 13:56:44','2026-12-05 13:56:44'),
(177,NULL,'NQ8kRAS25XiVWUStHBLPuVvcGCYqMiTjvCmDZ2Vu','2026-12-05 13:58:12','2026-12-05 13:58:12'),
(178,NULL,'uFPOVlc55jWWoSFcBEoqyaFzcwBD2TQTra4ICKnL','2026-12-05 13:58:50','2026-12-05 13:58:50'),
(179,NULL,'2WFe8JFT00zv2ipHbT6HZjaW4z47xxUmA5KzTTfC','2026-12-05 14:08:41','2026-12-05 14:08:41'),
(180,18,'MarzMpFLOGyvp4whchDTTAVAMjXhaH6fEDYduQGy','2026-12-05 15:19:57','2026-12-05 15:19:57'),
(181,NULL,'VcyEbHow9Eo29xRY3YwCXGR8bVkPzX2RUb5Bvguw','2026-12-05 15:20:03','2026-12-05 15:20:03'),
(182,NULL,'jqUPb5iNxld78fUrsuGztDw9y0jN4BRUteoaZ6Xb','2026-12-05 15:20:18','2026-12-05 15:20:18'),
(183,19,'fJDdd6ZsitEnBzAvFP2jXFSXLVrRfvWh5qChNNZr','2026-12-09 15:23:19','2026-12-09 15:23:19');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','hidden') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Bánh Sinh Nhật Nguyên Chiếc','banh-sinh-nhat','Bộ sưu tập bánh kem sinh nhật nguyên chiếc phủ kem tươi Mascarpone và trái cây nhập khẩu tuyển chọn.',1,'active','2026-11-14 12:32:58','2026-11-14 12:32:58'),
(2,'Bánh Cắt Miếng (Slice Cake)','banh-cat-mieng','Các mẫu bánh cắt miếng tinh tế gồm Cheesecake, Oreo, Tiramisu và Mousse tươi mềm mịn cho tiệc trà chiều.',2,'active','2026-11-14 12:32:58','2026-12-09 14:51:41'),
(3,'Bánh Tart & Giỏ Quế Kem','banh-tart','Bánh Tart giòn bơ Pháp, Cookies mềm ẩm và giỏ bánh quế kem tươi nướng mới mỗi sáng.',3,'active','2026-11-14 12:32:58','2026-12-09 14:51:41'),
(4,'Bánh Thưởng Thức Trên Nĩa (Dĩa)','banh-tren-dia','Trải nghiệm tráng miệng cao cấp thưởng thức trên đĩa gốm cùng sốt trái cây và kem lạnh thủ công.',4,'active','2026-11-14 12:32:58','2026-12-09 14:51:41'),
(5,'Bánh Ngàn Lớp & Parfait Đặc Biệt','banh-dac-biet','Dòng bánh ngàn lớp đặc biệt phủ sốt việt quất và thuyền Parfait Matcha Uji đậm vị Nhật Bản.',5,'active','2026-11-14 12:32:58','2026-12-09 14:51:41'),
(6,'Bánh Sừng Bò Croissant Ngàn Lớp','banh-croissant','Bánh Sừng bò Croissant Pháp ngàn lớp bơ thơm lừng kết hợp kem hạt dẻ cười, xoài, hạnh nhân và sô-cô-la.',6,'active','2026-11-14 12:32:58','2026-12-09 14:51:41'),
(7,'Bánh Cuộn Tròn New York Roll','banh-new-york-roll','Bánh cuộn tròn ngàn lớp New York Supreme Roll giòn tan nhân kem tràn và sốt Matcha, Ganache hảo hạng.',7,'active','2026-11-14 12:32:58','2026-12-09 14:51:41'),
(8,'Bánh Macaron Pháp Nhân Kem Dày','banh-macaron','Bánh Macaron / Fatcaron Pháp vỏ hạnh nhân giòn nhẹ kẹp nhân kem dày và trái cây tươi.',8,'active','2026-11-14 12:32:58','2026-12-09 14:51:41');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_usages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupon_usages_coupon_user` (`coupon_id`,`user_id`),
  KEY `coupon_usages_user_id_foreign` (`user_id`),
  KEY `coupon_usages_order_id_foreign` (`order_id`),
  CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
INSERT INTO `coupon_usages` VALUES
(1,35,2,3,'2026-12-06 21:36:07');
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percent','fixed') NOT NULL DEFAULT 'fixed',
  `discount_value` decimal(12,2) NOT NULL,
  `max_discount_amount` decimal(12,2) DEFAULT NULL,
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `usage_limit` int(10) unsigned NOT NULL DEFAULT 100,
  `used_count` int(10) unsigned NOT NULL DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  CONSTRAINT `chk_coupons_discount` CHECK (`discount_value` > 0 and (`discount_type` <> 'percent' or `discount_value` <= 100) and `used_count` <= `usage_limit`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES
(35,'COMBO50K','percent',10.00,50000.00,10000.00,1,1,'2026-12-07 00:00:00','2027-12-08 23:59:59','active','2026-12-06 21:30:44','2026-12-09 15:54:44');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `food_images`
--

DROP TABLE IF EXISTS `food_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `food_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `food_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `food_images_food_id_foreign` (`food_id`),
  CONSTRAINT `food_images_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `food_images`
--

LOCK TABLES `food_images` WRITE;
/*!40000 ALTER TABLE `food_images` DISABLE KEYS */;
INSERT INTO `food_images` VALUES
(1,1,'images/cakes/BANH_SINH_NHAT/0c8367b272c977aa14fee33ef6012410.jpg',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(2,1,'images/cakes/BANH_SINH_NHAT/7f5a49f2aa9e6d41a74752a8b2156c23.jpg',2,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(3,1,'images/cakes/BANH_SINH_NHAT/3d3e310734550f9dc5f0d0bd75092a49.jpg',3,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(4,2,'images/cakes/BANH_SINH_NHAT/3d3e310734550f9dc5f0d0bd75092a49.jpg',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(5,2,'images/cakes/BANH_SINH_NHAT/0c8367b272c977aa14fee33ef6012410.jpg',2,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(6,12,'images/cakes/BANH_CAT_MIENG/a747a7e2af08864b239f3a54abc615db (1).jpg',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(7,12,'images/cakes/BANH_CAT_MIENG/76a0db9b4c518a92b8dd5be79abcd074.jpg',2,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(8,24,'images/cakes/BANH_TART/5e9e9daea6842b7f959d15a37d13a5b6.jpg',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(9,24,'images/cakes/BANH_TART/5f70f46fc40835e4328b01e18afb693b.jpg',2,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(10,24,'images/cakes/IMG_REMOVE/7805b864ff24ebe2009a5520884b7732-removebg-preview.png',3,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(11,29,'images/cakes/DIA/53168b3161e09eaffe59b8ebef76e9a7.jpg',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(12,29,'images/cakes/DIA/738ce27906bcfce4177641b812b3b737.jpg',2,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(13,29,'images/cakes/DIA/a874bb6b22c2c67995000ea72f75622a.jpg',3,'2026-11-14 12:32:58','2026-11-14 12:32:58');
/*!40000 ALTER TABLE `food_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `food_options`
--

DROP TABLE IF EXISTS `food_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `food_options` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `food_id` bigint(20) unsigned NOT NULL,
  `option_group` varchar(60) NOT NULL DEFAULT 'Topping',
  `option_name` varchar(100) NOT NULL,
  `extra_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `food_options_unique_group_name` (`food_id`,`option_group`,`option_name`),
  CONSTRAINT `food_options_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=217 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `food_options`
--

LOCK TABLES `food_options` WRITE;
/*!40000 ALTER TABLE `food_options` DISABLE KEYS */;
INSERT INTO `food_options` VALUES
(1,1,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',0.00,1,'2026-11-14 12:32:58','2026-11-24 00:27:17'),
(2,1,'Topping','Thêm sốt kem Phô mai (Cream Cheese)',10000.00,1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(3,2,'Topping','Thêm sốt Sô-cô-la Bỉ tan chảy',8000.00,1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(4,2,'Đóng gói','Đóng hộp quà CRUMBO thắt nơ + Thiệp',12000.00,1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(6,4,'Topping','Phủ gấp đôi sốt Cream Cheese Glaze',10000.00,1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(7,4,'Topping','Rắc thêm hạt Hồ đào (Pecan) nướng',12000.00,1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(10,11,'Đóng gói','Kèm thiệp chúc mừng viết tay',5000.00,1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(46,12,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(47,12,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(48,13,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(49,13,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(50,14,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(51,14,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(52,15,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(53,15,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(54,16,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(55,16,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(56,17,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(57,17,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(58,18,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(59,18,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(60,19,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(61,19,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(62,20,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(63,20,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(64,21,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(65,21,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(66,22,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(67,22,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(68,23,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(69,23,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(70,39,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(71,39,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(72,40,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(73,40,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(74,41,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(75,41,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(76,42,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(77,42,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(78,45,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(79,45,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(80,46,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(81,46,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(82,47,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(83,47,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(84,48,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(85,48,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(86,49,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(87,49,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(88,50,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(89,50,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(90,51,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(91,51,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(92,52,'Chế biến','Hâm nóng giòn trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(93,52,'Topping','Thêm sốt chấm Pistachio / Ganache',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(94,34,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(95,34,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(96,35,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(97,35,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(98,37,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(99,37,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(100,38,'Phụ kiện','Đóng hộp quà nơ ruy-băng',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(101,38,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(102,58,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(103,58,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(104,58,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(105,59,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(106,59,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(107,59,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(108,60,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(109,60,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(110,60,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(111,61,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(112,61,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(113,61,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(114,62,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(115,62,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(116,62,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(117,63,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(118,63,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(119,63,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(120,64,'Size','Hộp 6 viên (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(121,64,'Size','Hộp quà 12 viên',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(122,64,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(123,53,'Chế biến','Hâm nóng giòn nhẹ trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(124,53,'Topping','Thêm sốt kem nhân chấm kèm',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(125,54,'Chế biến','Hâm nóng giòn nhẹ trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(126,54,'Topping','Thêm sốt kem nhân chấm kèm',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(127,55,'Chế biến','Hâm nóng giòn nhẹ trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(128,55,'Topping','Thêm sốt kem nhân chấm kèm',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(129,56,'Chế biến','Hâm nóng giòn nhẹ trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(130,56,'Topping','Thêm sốt kem nhân chấm kèm',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(131,57,'Chế biến','Hâm nóng giòn nhẹ trước khi giao',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(132,57,'Topping','Thêm sốt kem nhân chấm kèm',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(133,1,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(134,1,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(135,1,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(136,1,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(137,2,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(138,2,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(139,2,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(140,2,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(141,2,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(142,3,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(143,3,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(144,3,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(145,3,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(146,3,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(147,4,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(148,4,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(149,4,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(150,4,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(151,4,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(152,5,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(153,5,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(154,5,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(155,5,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(156,5,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(157,6,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(158,6,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(159,6,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(160,6,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(161,6,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(162,7,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(163,7,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(164,7,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(165,7,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(166,7,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(167,8,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(168,8,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(169,8,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(170,8,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(171,8,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(172,9,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(173,9,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(174,9,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(175,9,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(176,9,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(177,10,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(178,10,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(179,10,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(180,10,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(181,10,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(182,11,'Size','Size 16cm (Tiêu chuẩn)',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(183,11,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(184,11,'Phụ kiện','Viết chữ lên bánh miễn phí',0.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(185,11,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(186,11,'Phụ kiện','Thêm túi đá khô giữ lạnh +1h',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(187,24,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(188,24,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(189,25,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(190,25,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(191,26,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(192,26,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(193,27,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(194,27,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(195,28,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(196,28,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(197,36,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(198,36,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(199,44,'Topping','Thêm sốt quả mọng tươi',12000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(200,44,'Phụ kiện','Đóng hộp quà tặng cao cấp',15000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(201,29,'Topping','Thêm viên kem Vanilla Pháp',18000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(202,29,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(203,30,'Topping','Thêm viên kem Vanilla Pháp',18000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(204,30,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(205,31,'Topping','Thêm viên kem Vanilla Pháp',18000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(206,31,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(207,32,'Topping','Thêm viên kem Vanilla Pháp',18000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(208,32,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(209,33,'Topping','Thêm viên kem Vanilla Pháp',18000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(210,33,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(211,43,'Topping','Thêm viên kem Vanilla Pháp',18000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17'),
(212,43,'Phụ kiện','Thêm túi đá khô giữ lạnh',10000.00,1,'2026-11-24 00:27:17','2026-11-24 00:27:17');
/*!40000 ALTER TABLE `food_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `foods`
--

DROP TABLE IF EXISTS `foods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `foods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `food_status` enum('available','out_of_stock','discontinued') NOT NULL DEFAULT 'available',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `foods_slug_unique` (`slug`),
  KEY `foods_category_id_foreign` (`category_id`),
  KEY `foods_name_index` (`name`),
  CONSTRAINT `foods_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `chk_foods_price` CHECK (`price` > 0 and (`sale_price` is null or `sale_price` > 0 and `sale_price` < `price`))
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `foods`
--

LOCK TABLES `foods` WRITE;
/*!40000 ALTER TABLE `foods` DISABLE KEYS */;
INSERT INTO `foods` VALUES
(1,1,'The Peninsula Berry Cream Cake','the-peninsula-berry-cream-cake','Bánh kem tươi Mascarpone tạo hình lượn sóng thủ công phủ đầy dâu rừng, mâm xôi đỏ và việt quất tươi.','images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png',385000.00,349000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(2,1,'White Velvet Cherry Whole Cake','white-velvet-cherry-whole-cake','Bánh kem tươi sữa Hokkaido phủ kem lượn sóng trắng muốt và anh đào đỏ mọng nguyên trái.','images/cakes/IMG_REMOVE/3d3e310734550f9dc5f0d0bd75092a49-removebg-preview.png',365000.00,329000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(3,1,'CRUMBO Royal Chocolate Crown Cake','crumbo-royal-chocolate-crown-cake','Bánh kem nguyên chiếc vương miện sô-cô-la đen Bỉ phủ gương bóng sang trọng đính lá vàng 24K.','images/cakes/IMG_REMOVE/c46f3bd4ebc9fa86f9dd16e3210cfbb6-removebg-preview.png',490000.00,439000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(4,1,'Red Velvet Berry Drip Whole Cake','red-velvet-berry-drip-whole-cake','Bánh sinh nhật nhung đỏ Red Velvet phủ sốt dâu rừng đỏ thẫm và quả mọng tươi trên đế sứ.','images/cakes/IMG_REMOVE/51177b082ba7e546b1d64fa68c9b8e8a-removebg-preview.png',360000.00,325000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(5,1,'Classic Mascarpone Cocoa Layer Cake','classic-mascarpone-cocoa-layer-cake','Bánh sinh nhật cốt cacao 3 tầng xen kẽ lớp kem phô mai Mascarpone béo mịn và bột cacao nguyên chất.','images/cakes/BANH_SINH_NHAT/5270083d9ade37cd63a923a302160775.jpg',350000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(6,1,'Multi-Tier Dark Chocolate Ganache Cake','multi-tier-dark-chocolate-ganache-cake','Bánh kem sô-cô-la đa tầng xếp lớp kem tươi cacao và dâu tây tươi trang trí.','images/cakes/BANH_SINH_NHAT/7df8c34c6f579744cae22a914403ff3d.jpg',390000.00,355000.00,'available',0,'2026-11-14 12:32:58','2026-12-06 20:58:31'),
(7,1,'Set 3 Bánh Kem Trắng Dâu Tươi','set-3-banh-kem-trang-dau-tuoi','Bộ sưu tập bánh kem lượn sóng Mascarpone phủ dâu tây và mâm xôi tươi cho tiệc sinh nhật.','images/cakes/BANH_SINH_NHAT/7f5a49f2aa9e6d41a74752a8b2156c23.jpg',420000.00,385000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(8,1,'Uji Matcha Strawberry Whole Cake','uji-matcha-strawberry-whole-cake','Bánh kem trà xanh Uji Nhật Bản cắt 6 phần sẵn điểm kem tươi vani và dâu tây nguyên trái.','images/cakes/BANH_SINH_NHAT/8efdf44f033f1e59e4170e63a4be2f13.jpg',395000.00,359000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(9,1,'Cookies & Cream Chocolate Crunch Cake','cookies-cream-chocolate-crunch-cake','Bánh sinh nhật cốt sô-cô-la phủ kem bơ đậu phộng, bánh quy giòn và vụn sô-cô-la đen.','images/cakes/BANH_SINH_NHAT/d76f72ca3712abfffb2a3df4c9eed1d5.jpg',345000.00,315000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(10,1,'Oreo Matcha Cream Whole Cake','oreo-matcha-cream-whole-cake','Bánh kem nguyên chiếc phủ ngập vụn bánh Oreo đen giòn xen kẽ lớp kem trà xanh mát lạnh.','images/cakes/BANH_SINH_NHAT/d9e705155defc5372f0593764c0faabd.jpg',355000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(11,1,'Blueberry Velvet Oreo Whole Cake','blueberry-velvet-oreo-whole-cake','Bánh sinh nhật kem việt quất tím kết hợp vỏ bánh Oreo nghiền và việt quất tươi nguyên quả.','images/cakes/BANH_SINH_NHAT/f11d5baf2b4fce8687e5dd0dd95c3ef4.jpg',375000.00,339000.00,'available',0,'2026-11-14 12:32:58','2026-12-06 20:58:27'),
(12,2,'Raspberry Coulis NY Cheesecake','raspberry-coulis-ny-cheesecake','Bánh Cheesecake lạnh phủ lớp sốt phúc bồn tử đỏ mọng chua dịu, dâu tây và mâm xôi đen.','images/cakes/IMG_REMOVE/a747a7e2af08864b239f3a54abc615db__1_-removebg-preview.png',68000.00,62000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(13,2,'Cherry Dark Chocolate Mousse Square','cherry-dark-chocolate-mousse-square','Bánh Mousse sô-cô-la đen cắt khối vuông vắn điểm kem vani và cặp quả anh đào tươi.','images/cakes/IMG_REMOVE/1bac80234178f665a666b6d771745d53-removebg-preview.png',65000.00,58000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(14,2,'Hazelnut Praline Espresso Mousse','hazelnut-praline-espresso-mousse','Bánh sô-cô-la đa tầng xen kẽ kem hạt phỉ Praline, sốt caramel mặn và kem tươi vani dùng kèm kem lạnh.','images/cakes/BANH_CAT_MIENG/pin_1_1090434128531369292.jpg',78000.00,69000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(15,2,'Black Sesame Blueberry Tart Slice','black-sesame-blueberry-tart-cake','Sự kết hợp độc đáo giữa lớp mousse mè đen rang thơm bùi, ganache sô-cô-la trắng và việt quất tươi.','images/cakes/BANH_CAT_MIENG/pin_3_1028931846153102510.jpg',75000.00,68000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(16,2,'Triple Layer Oreo Chocolate Mousse','triple-layer-oreo-chocolate-mousse','Ba tầng cốt bánh brownie sô-cô-la đắng, kem phô mai sữa tươi và lớp mousse sô-cô-la Bỉ phủ vụn Oreo.','images/cakes/BANH_CAT_MIENG/pin_4_1132936850051047955.jpg',65000.00,59000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(17,2,'Lotus Biscoff Caramel Drip Cheesecake','lotus-biscoff-caramel-drip-cheesecake','Miếng bánh Cheesecake phô mai kem phủ sốt bơ quy Bỉ Lotus Biscoff chảy tràn và bánh quy giòn.','images/cakes/BANH_CAT_MIENG/11e526cc6a95b4d469d8ca6a914225f4.jpg',69000.00,63000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(18,2,'Lotus Biscoff Baked NY Cheesecake','lotus-biscoff-baked-ny-cheesecake','Bánh phô mai nướng New York truyền thống điểm bánh quy caramel Lotus Biscoff trên đĩa sứ trắng.','images/cakes/BANH_CAT_MIENG/1dcdc040ac78419ab53dcbbfe5a00a2f.jpg',68000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(19,2,'Blueberry Lava Basque Cheesecake Slice','blueberry-lava-basque-cheesecake-slice','Miếng bánh phô mai nướng chảy phủ ngập sốt việt quất tím óng và quả việt quất tươi.','images/cakes/BANH_CAT_MIENG/76a0db9b4c518a92b8dd5be79abcd074.jpg',66000.00,59000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(20,2,'Belgian Dark Truffle Fudge Slice','belgian-dark-truffle-fudge-slice','Miếng bánh sô-cô-la đen nguyên chất 75% phủ vụn nama chocolate mềm mịn.','images/cakes/BANH_CAT_MIENG/7b092f0b0d73614ddd60d5666bf93c60.jpg',64000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(21,2,'Mille Crepe Cake Quartet Slice','mille-crepe-cake-quartet-slice','Bộ bánh ngàn lớp Mille Crepe mềm mịn vị Dâu tây, Matcha Uji, Sô-cô-la và Vani Pháp.','images/cakes/IMG_REMOVE/9c9eb462a257e1c83a4fe9ecf2166f58-removebg-preview.png',72000.00,65000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(22,2,'Blueberry Compote NY Cheesecake','blueberry-compote-ny-cheesecake','Bánh phô mai lạnh New York béo ngậy phủ lớp mứt việt quất nấu thủ công.','images/cakes/BANH_CAT_MIENG/a1cf56db16d6d2d53465dbece6d86d62.jpg',68000.00,62000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(23,2,'Hokkaido Fruit Shortcake Slice','hokkaido-fruit-shortcake-slice','Miếng bánh bông lan kem tươi sữa Hokkaido kẹp dâu tây, xoài và kiwi tươi mát.','images/cakes/BANH_CAT_MIENG/d3e606b9ed28c1f260b4821d6fee4843.jpg',60000.00,54000.00,'available',0,'2026-11-14 12:32:58','2026-12-06 20:58:23'),
(24,3,'Fresh Strawberry Waffle Tartlet','fresh-strawberry-waffle-tartlet','Giỏ bánh quế bơ giòn tan đầy ắp kem tươi Mascarpone, dâu tây tươi mọng nước và sốt dâu rừng.','images/cakes/IMG_REMOVE/5e9e9daea6842b7f959d15a37d13a5b6-removebg-preview.png',55000.00,49000.00,'available',1,'2026-11-14 12:32:58','2026-12-04 09:04:25'),
(25,3,'Tropical Peach & Melon Waffle Tart','tropical-peach-melon-waffle-tart','Giỏ bánh quế kem vani lạnh kết hợp đào hồng ngâm giòn, dưa lưới mật và lá bạc hà tươi mát.','images/cakes/IMG_REMOVE/5f70f46fc40835e4328b01e18afb693b-removebg-preview.png',55000.00,49000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(26,3,'Shine Muscat Grape Waffle Tart','shine-muscat-grape-waffle-tart','Giỏ bánh quế kem sữa tươi Hokkaido phủ đầy nho mẫu đơn xanh giòn ngọt và việt quất tươi.','images/cakes/IMG_REMOVE/7805b864ff24ebe2009a5520884b7732-removebg-preview.png',58000.00,52000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(27,3,'Artisan Fruit & Egg Tart Box (4 Vị)','artisan-fruit-egg-tart-box','Hộp 4 bánh Tart bơ Pháp nướng giòn kết hợp nhân kem trứng chảy, xoài tươi, dâu tây và việt quất.','images/cakes/BANH_TART/4edca84e5137579dc6f0bae39b11724c.jpg',135000.00,119000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(28,3,'Portuguese Caramelized Egg Tart','portuguese-caramelized-egg-tart','Bánh Tart trứng ngàn lớp kiểu Bồ Đào Nha nướng xém mặt thơm lừng mùi bơ và kem trứng.','images/cakes/BANH_TART/7c69470091e267c34990b3676d8d231a.jpg',45000.00,39000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(29,4,'Dark Chocolate Truffle Layer Slice','dark-chocolate-truffle-layer-slice','Bánh cốt cacao nguyên chất 72% xen kẽ lớp ganache sô-cô-la đen mịn mượt thưởng thức trên nĩa.','images/cakes/IMG_REMOVE/53168b3161e09eaffe59b8ebef76e9a7-removebg-preview.png',59000.00,52000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(30,4,'Basque Burnt Cheesecake Fork Slice','basque-burnt-cheesecake-fork-slice','Miếng bánh phô mai nướng cháy xém mặt kiểu Tây Ban Nha béo ngậy thưởng thức trên nĩa.','images/cakes/IMG_REMOVE/738ce27906bcfce4177641b812b3b737-removebg-preview.png',62000.00,55000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(31,4,'Molten Ganache Drip Chocolate Slice','molten-ganache-drip-chocolate-slice','Miếng bánh bông lan sô-cô-la phủ sốt ganache chảy tràn đậm đà đã được tách nền nổi bật.','images/cakes/IMG_REMOVE/a874bb6b22c2c67995000ea72f75622a-removebg-preview.png',60000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(32,4,'Caramel Banana Cream Tartlet Spoon','caramel-banana-cream-tartlet','Bánh kem chuối tươi rưới sốt caramel óng ả thưởng thức trực tiếp trên muỗng bạc.','images/cakes/IMG_REMOVE/089f9fc03fc28c375f26f22e3150a2eb-removebg-preview.png',55000.00,49000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(33,4,'Hazelnut Crumb Cocoa Sponge Slice','hazelnut-crumb-cocoa-sponge-slice','Cốt bánh cacao mềm xốp phủ lớp vụn hạt phỉ rang bơ thơm lừng trên nĩa.','images/cakes/IMG_REMOVE/d3c575012ee1172e671c1c15c76eb936-removebg-preview.png',58000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(34,5,'Blueberry Ganache Croissant Stack','blueberry-ganache-croissant-cake','Bánh ngàn lớp Croissant nướng bơ Pháp giòn rụm phủ lớp sốt ganache việt quất tím bóng gương.','images/cakes/IMG_REMOVE/75b08dd4424e393d5edaf620fca44425-removebg-preview.png',75000.00,68000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(35,5,'Uji Matcha Berry Parfait Set','uji-matcha-berry-parfait-set','Khay bánh Mousse trà xanh Uji Nhật Bản dùng kèm bánh sừng bò, dâu tây, sung mỹ và việt quất.','images/cakes/IMG_REMOVE/b23c628f44ba72af24401a03658ff530-removebg-preview.png',95000.00,85000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(36,3,'Caramel Banana Almond Waffle Tart','caramel-banana-almond-waffle-tart','Giỏ bánh quế bơ xếp lớp kem vani, chuối chín hương mật, hạnh nhân nướng và sốt caramel óng ả.','images/cakes/IMG_REMOVE/b34589d5b0177828dee8599a998a425f-removebg-preview.png',55000.00,49000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(37,5,'Blueberry Milk Pudding Boat Parfait','blueberry-milk-pudding-boat-parfait','Thuyền pha lê kem Pudding sữa tươi hoa đậu biếc kết hợp việt quất, nho mẫu đơn và bánh quy bơ.','images/cakes/IMG_REMOVE/dc950d9edd7e9659c960fb3378969dd4-removebg-preview.png',98000.00,88000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(38,5,'Mango Passion Caramel Flan Parfait','mango-passion-caramel-flan-parfait','Thuyền pha lê bánh Flan nướng sốt chanh dây, cam vàng tươi, bánh cuộn kem và nho xanh.','images/cakes/IMG_REMOVE/78a1605085ed8175e3808d41125e45ac-removebg-preview.png',98000.00,88000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(39,2,'Oreo Cookies & Cream Cheesecake Slice','oreo-cookies-cream-cheesecake-slice','Miếng bánh Cheesecake kem phô mai sữa tươi phủ ngập bánh quy Oreo đen giòn và kem tươi vani.','images/cakes/IMG_REMOVE/b93991b59c2f8a45768d6376a96ea4cf-removebg-preview.png',69000.00,62000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(40,2,'Black Forest Cherry Layer Slice','black-forest-cherry-layer-slice','Bánh rừng đen Đức cốt cacao 3 tầng kẹp mứt anh đào, kem tươi whipping và vụn sô-cô-la bào.','images/cakes/IMG_REMOVE/437781f14c0f9738846d4e76e4705c89-removebg-preview.png',68000.00,59000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(41,2,'Blackberry Mirror Glaze Mousse Slice','blackberry-mirror-glaze-mousse-slice','Miếng bánh Mousse mâm xôi tím phủ sốt sô-cô-la đen bóng gương và quả mâm xôi đen tươi.','images/cakes/IMG_REMOVE/4ee43b52432c698cebc406f8ce0f1145-removebg-preview.png',72000.00,65000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(42,2,'Mango Pistachio Matcha Layer Slice','mango-pistachio-matcha-layer-slice','Bánh bông lan cốt trà xanh hạt dẻ cười kẹp kem xoài nhiệt đới, điểm dâu tây và xoài chín.','images/cakes/IMG_REMOVE/d60a8b0af5013620c070109ba11d38d5-removebg-preview.png',68000.00,62000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(43,4,'Raspberry Whipped Cream Chocolate Fork Slice','raspberry-whipped-cream-chocolate-fork-slice','Miếng bánh cốt brownie cacao kẹp kem tươi trắng muốt và quả phúc bồn tử đỏ thưởng thức trên nĩa.','images/cakes/IMG_REMOVE/ef75e27885a211509f78103b0b477837-removebg-preview.png',59000.00,52000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(44,3,'Artisan Soft Chocolate Chip Cookies (Set 2)','artisan-soft-chocolate-chip-cookies','Cặp bánh quy bơ nâu Pháp nướng mềm nhân sô-cô-la chip đen 72% tan chảy thơm lừng.','images/cakes/BANH_TART/ae27c95897f1e07edee167f94cc93e39.jpg',55000.00,48000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(45,6,'Pistachio White Chocolate Drizzle Croissant','pistachio-white-chocolate-drizzle-croissant','Bánh sừng bò bơ Pháp ngàn lớp nướng giòn phủ sốt sô-cô-la trắng và hạt dẻ cười Sicilian giòn bùi.','images/cakes/IMG_REMOVE/59d0b3fc9d8ad51e14ec5d013d29c5a9-removebg-preview.png',68000.00,59000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(46,6,'Dark Chocolate Hazelnut Drizzle Croissant','dark-chocolate-hazelnut-drizzle-croissant','Bánh Croissant ngàn lớp rưới ngập sốt sô-cô-la đen Bỉ 72% và hạt phỉ rang bơ thơm ngậy.','images/cakes/IMG_REMOVE/f282fd2427a1848d5d5c706f87a755f8-removebg-preview.png',68000.00,59000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(47,6,'Uji Matcha Almond Glaze Croissant','uji-matcha-almond-glaze-croissant','Bánh sừng bò nhúng sốt trà xanh Uji Nhật Bản đậm vị đính hạnh nhân lát nướng giòn.','images/cakes/IMG_REMOVE/0390f80e5a1c0c84f5259b56aebfb389-removebg-preview.png',65000.00,58000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(48,6,'Vanilla Custard Brioche Croissant','vanilla-custard-brioche-croissant','Bánh sừng bò nhân kem trứng vani Pháp béo mịn tan chảy phủ lớp đường tuyết mỏng.','images/cakes/IMG_REMOVE/b9b34007155b6e1611869393f26580bf-removebg-preview.png',62000.00,55000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(49,6,'Classic Hazelnut Striped French Croissant','classic-hazelnut-striped-french-croissant','Bánh sừng bò ngàn lớp truyền thống Pháp kẻ chỉ sô-cô-la hạt phỉ giòn rụm từng lớp vỏ.','images/cakes/IMG_REMOVE/cc97de9cc8b9b43d9f616acedd241898-removebg-preview.png',58000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(50,6,'Tropical Mango Passion Cream Croissant','tropical-mango-passion-cream-croissant','Bánh Croissant kẹp kem tươi Mascarpone, xoài cát chín mọng và sốt chanh dây nhiệt đới.','images/cakes/IMG_REMOVE/dbd6d021ca9f4cc7470dd8c65195bf80-removebg-preview.png',72000.00,65000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(51,6,'Toasted Almond Chantilly Cream Croissant','toasted-almond-chantilly-cream-croissant','Bánh sừng bò phủ đầy kem bông tuyết Chantilly và hạnh nhân lát nướng vàng ươm.','images/cakes/IMG_REMOVE/e377e663fbfe48be9e9c630ef34ebd3e-removebg-preview.png',68000.00,62000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(52,6,'Almond Praline Cream Croissant Set','almond-praline-cream-croissant-set','Bánh Croissant nướng bơ Pháp kẹp kem hạnh nhân Praline thưởng thức cùng trà chiều.','images/cakes/BANH_COSSOR/9e7e8dc955e88a5bb11ee167abc37cf6.jpg',75000.00,68000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(53,7,'Pistachio Matcha Glazed Supreme Roll','pistachio-matcha-glazed-supreme-roll','Bánh cuộn tròn ngàn lớp New York Roll nhúng sốt kem trà xanh và phủ ngập hạt dẻ cười rang.','images/cakes/IMG_REMOVE/64223c38551c1706a55bb10e4d446564-removebg-preview.png',75000.00,68000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(54,7,'Dark Chocolate Ganache Drip Supreme Roll','dark-chocolate-ganache-drip-supreme-roll','Bánh cuộn tròn ngàn lớp phủ sốt Ganache sô-cô-la đen 72% chảy tràn nhân kem cacao lạnh.','images/cakes/IMG_REMOVE/b92eca2ac640baf3ed1a659f98d5a7a5-removebg-preview.png',72000.00,65000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(55,7,'Matcha Almond Dip New York Roll','matcha-almond-dip-new-york-roll','Bánh cuộn tròn bơ Pháp nhúng nửa mặt sốt Matcha Uji và vụn hạnh nhân nướng thơm bùi.','images/cakes/IMG_REMOVE/0c8b7743a9f50ce7910c1224f5125e24-removebg-preview.png',70000.00,63000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(56,7,'Belgian Cacao Glaze Supreme Roll','belgian-cacao-glaze-supreme-roll','Bánh cuộn tròn ngàn lớp phủ sốt cacao Bỉ bóng mượt và nhân kem vani Pháp.','images/cakes/IMG_REMOVE/e723c684df59d66ae236d5675437e090-removebg-preview.png',70000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(57,7,'Bonpane Chocolate Almond Cube Roll','bonpane-chocolate-almond-cube-roll','Bánh cuộn ngàn lớp phủ sô-cô-la đen và hạnh nhân lát đựng trong hộp giấy thủ công.','images/cakes/BANH_TRON/48986c77855361d62417a14f2eece3ac.jpg',78000.00,69000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(58,8,'Fresh Blueberry Double Cream Macaron','fresh-blueberry-double-cream-macaron','Bánh Fatcaron Pháp vỏ xanh pastel kẹp hai tầng kem sữa tươi và chùm việt quất tươi mọng.','images/cakes/IMG_REMOVE/f99cb36003266ad11be63592f941001e-removebg-preview.png',52000.00,45000.00,'available',1,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(59,8,'Fresh Strawberry & Raspberry Rose Macaron','fresh-strawberry-raspberry-rose-macaron','Bánh Macaron hồng phấn kẹp kem phô mai hoa hồng, dâu tây tươi cắt lát và phúc bồn tử.','images/cakes/IMG_REMOVE/7be1c32cea0ab2262339bcbf8cae6798-removebg-preview.png',52000.00,45000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(60,8,'Shine Muscat Grape & Matcha Macaron','shine-muscat-grape-matcha-macaron','Bánh Macaron vị trà xanh Uji kẹp kem bơ sữa và nho mẫu đơn xanh giòn ngọt.','images/cakes/IMG_REMOVE/8b8a94d0f0d479cda3fb2cb25bb9f834-removebg-preview.png',52000.00,45000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(61,8,'Roasted Almond Vanilla Caramel Macaron','roasted-almond-vanilla-caramel-macaron','Bánh Macaron kem vani caramel mặn đính hạt hạnh nhân rang bơ nguyên hạt.','images/cakes/IMG_REMOVE/3118f64eee5890311d5746407cd93673-removebg-preview.png',48000.00,42000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(62,8,'Lavender Earl Grey Violet Macaron','lavender-earl-grey-violet-macaron','Bánh Macaron tím Lavender nhân kem trà bá tước Earl Grey điểm hoa thanh cúc.','images/cakes/IMG_REMOVE/bd64339332946cffd976a86f3ae88a5d-removebg-preview.png',48000.00,42000.00,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(63,8,'Espresso Coffee Bean Dark Ganache Macaron','espresso-coffee-bean-dark-ganache-macaron','Bánh Macaron cacao nhân Ganache cà phê Espresso đậm đặc và kem Mascarpone Tiramisu.','images/cakes/IMG_REMOVE/cb2caa03021d21f060b733b1da849eea-removebg-preview.png',48000.00,NULL,'available',0,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(64,8,'Sicilian Pistachio Cream Macaron','sicilian-pistachio-cream-macaron','Bánh Macaron nhân kem hạt dẻ cười Sicilian béo bùi đính hạt dẻ cười nguyên hạt.','images/cakes/IMG_REMOVE/f38185997ae54a7288850ad327d3cc1d-removebg-preview.png',49000.00,44000.00,'available',1,'2026-11-14 12:32:58','2026-12-09 15:30:31');
/*!40000 ALTER TABLE `foods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `contact` varchar(150) NOT NULL,
  `birth_month` tinyint(3) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_contact_unique` (`contact`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
INSERT INTO `newsletter_subscribers` VALUES
(13,'testvip2@example.com',1,'2026-12-05 09:47:28','2026-12-05 09:47:28'),
(14,'ledinhtuan27052005@gmail.com',11,'2026-12-06 20:40:54','2026-12-06 20:40:54'),
(15,'qa.tester@example.com',12,'2026-12-09 14:17:48','2026-12-09 14:17:48'),
(16,'0912345678',5,'2026-12-09 14:25:41','2026-12-09 14:25:41'),
(17,'qa.edge@example.com',12,'2026-12-09 14:25:42','2026-12-09 14:25:42'),
(18,'retest.qa@example.com',NULL,'2026-12-09 15:05:59','2026-12-09 15:05:59'),
(19,'phase1.nl@example.com',NULL,'2026-12-09 15:27:09','2026-12-09 15:27:09'),
(20,'qafull.check@example.com',NULL,'2026-12-09 15:28:20','2026-12-09 15:28:20');
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_item_options`
--

DROP TABLE IF EXISTS `order_item_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_item_options` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint(20) unsigned NOT NULL,
  `option_group` varchar(60) NOT NULL DEFAULT 'Topping',
  `option_name` varchar(100) NOT NULL,
  `extra_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_item_options_order_item_id_foreign` (`order_item_id`),
  CONSTRAINT `order_item_options_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_item_options`
--

LOCK TABLES `order_item_options` WRITE;
/*!40000 ALTER TABLE `order_item_options` DISABLE KEYS */;
INSERT INTO `order_item_options` VALUES
(1,13,'Phụ kiện','Siza',10000.00,'2026-12-06 21:36:07','2026-12-06 21:36:07'),
(2,13,'Size','Hộp quà 12 viên',95000.00,'2026-12-06 21:36:07','2026-12-06 21:36:07'),
(3,13,'Phụ kiện','Thiệp chúc mừng viết tay',10000.00,'2026-12-06 21:36:07','2026-12-06 21:36:07'),
(4,16,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,'2026-12-09 14:49:46','2026-12-09 14:49:46'),
(5,17,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,'2026-12-09 14:49:46','2026-12-09 14:49:46'),
(6,19,'Size','Size 20cm (Tiệc 8–10 người)',95000.00,'2026-12-09 15:28:03','2026-12-09 15:28:03'),
(7,19,'Phụ kiện','Bộ nến ánh kim & thiệp viết tay',15000.00,'2026-12-09 15:28:03','2026-12-09 15:28:03');
/*!40000 ALTER TABLE `order_item_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `food_id` bigint(20) unsigned NOT NULL,
  `food_name` varchar(150) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `note` varchar(255) DEFAULT NULL,
  `line_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_food_id_foreign` (`food_id`),
  CONSTRAINT `order_items_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(13,3,64,'Sicilian Pistachio Cream Macaron',159000.00,5,'aaaa',795000.00,'2026-12-06 21:36:07','2026-12-06 21:36:07'),
(14,4,1,'The Peninsula Berry Cream Cake',349000.00,5,NULL,1745000.00,'2026-12-06 21:37:46','2026-12-06 21:37:46'),
(15,5,2,'White Velvet Cherry Whole Cake',329000.00,4,NULL,1316000.00,'2026-12-06 21:38:05','2026-12-06 21:38:05'),
(16,6,1,'The Peninsula Berry Cream Cake',364000.00,1,'QA Note A',364000.00,'2026-12-09 14:49:46','2026-12-09 14:49:46'),
(17,6,1,'The Peninsula Berry Cream Cake',364000.00,1,'QA Note B',364000.00,'2026-12-09 14:49:46','2026-12-09 14:49:46'),
(18,7,32,'Caramel Banana Cream Tartlet Spoon',49000.00,1,NULL,49000.00,'2026-12-09 14:50:24','2026-12-09 14:50:24'),
(19,8,1,'The Peninsula Berry Cream Cake',459000.00,1,'QA E2E',459000.00,'2026-12-09 15:28:03','2026-12-09 15:28:03'),
(20,9,12,'Raspberry Coulis NY Cheesecake',62000.00,2,NULL,124000.00,'2026-12-09 15:28:36','2026-12-09 15:28:36'),
(21,10,24,'Fresh Strawberry Waffle Tartlet',49000.00,1,NULL,49000.00,'2026-12-09 15:28:40','2026-12-09 15:28:40');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_status_history_order_id_foreign` (`order_id`),
  KEY `order_status_history_changed_by_foreign` (`changed_by`),
  CONSTRAINT `order_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_status_history_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
INSERT INTO `order_status_history` VALUES
(1,3,NULL,'pending','Khách hàng đặt đơn bánh mới (COD)',2,'2026-12-06 21:36:07'),
(2,4,NULL,'pending','Khách hàng đặt đơn bánh mới (COD)',2,'2026-12-06 21:37:46'),
(3,5,NULL,'pending','Khách hàng đặt đơn bánh mới (VNPAY)',2,'2026-12-06 21:38:05'),
(4,5,'pending','pending','Thanh toán trực tuyến VNPay thành công (Mã GD: VNP043813134)',2,'2026-12-06 21:38:13'),
(5,5,'pending','preparing','Tiệm bánh xác nhận đơn & chuyển bếp chuẩn bị bánh',1,'2026-12-06 21:38:46'),
(6,4,'pending','preparing','Tiệm bánh xác nhận đơn & chuyển bếp chuẩn bị bánh',1,'2026-12-06 21:38:48'),
(7,3,'pending','preparing','Tiệm bánh xác nhận đơn & chuyển bếp chuẩn bị bánh',1,'2026-12-06 21:38:49'),
(8,5,'preparing','ready_to_ship','Đã đóng hộp giữ lạnh xong, chờ Shipper nhận bánh',1,'2026-12-06 21:38:51'),
(9,3,'preparing','ready_to_ship','Đã đóng hộp giữ lạnh xong, chờ Shipper nhận bánh',1,'2026-12-06 21:38:53'),
(10,5,'ready_to_ship','shipping','Shipper đã nhận hộp bánh và đang giao tới khách',1,'2026-12-06 21:38:54'),
(11,5,'shipping','completed','Giao bánh thành công và đã đối soát thanh toán',1,'2026-12-06 21:38:56'),
(12,4,'preparing','ready_to_ship','Đã đóng hộp giữ lạnh xong, chờ Shipper nhận bánh',1,'2026-12-06 21:40:09'),
(13,4,'ready_to_ship','shipping','Shipper đã nhận hộp bánh và đang giao tới khách',1,'2026-12-06 21:40:10'),
(14,3,'ready_to_ship','shipping','Shipper đã nhận hộp bánh và đang giao tới khách',1,'2026-12-06 21:40:11'),
(15,4,'shipping','completed','Giao bánh thành công và đã đối soát thanh toán',1,'2026-12-06 21:40:12'),
(16,3,'shipping','completed','Giao bánh thành công và đã đối soát thanh toán',1,'2026-12-06 21:40:12'),
(17,6,NULL,'pending','Khách hàng đặt đơn bánh mới (COD)',2,'2026-12-09 14:49:46'),
(18,6,'pending','cancelled','Khách hàng hủy đơn: QA test hủy COD',2,'2026-12-09 14:50:10'),
(19,7,NULL,'pending','Khách hàng đặt đơn bánh mới (VNPAY)',2,'2026-12-09 14:50:24'),
(20,7,'pending','pending','Thanh toán trực tuyến VNPay thành công (Mã GD: VNP215036159)',2,'2026-12-09 14:50:36'),
(21,7,'pending','cancelled','Khách hàng hủy đơn: QA test hủy VNPay',2,'2026-12-09 14:50:38'),
(22,7,'cancelled','cancelled','Đối soát thanh toán (REFUNDED): Đã chuyển khoản hoàn tiền qua VNPay cho khách hàng',1,'2026-12-09 14:54:35'),
(23,8,NULL,'pending','Khách hàng đặt đơn bánh mới (COD)',2,'2026-12-09 15:28:03'),
(24,8,'pending','cancelled','Khách hàng hủy đơn: QA test hoàn lượt coupon',2,'2026-12-09 15:28:14'),
(25,9,NULL,'pending','Khách hàng đặt đơn bánh mới (COD)',2,'2026-12-09 15:28:36'),
(26,10,NULL,'pending','Khách hàng đặt đơn bánh mới (VNPAY)',2,'2026-12-09 15:28:40'),
(27,10,'pending','pending','Thanh toán trực tuyến VNPay thành công (Mã GD: VNP222851518)',2,'2026-12-09 15:28:51'),
(28,10,'pending','cancelled','Khách hàng hủy đơn: QA test hoàn tiền VNPay',2,'2026-12-09 15:28:53'),
(29,9,'pending','preparing','Tiệm bánh xác nhận đơn & chuyển bếp chuẩn bị bánh',19,'2026-12-09 15:30:07'),
(30,9,'preparing','ready_to_ship','Đã đóng hộp giữ lạnh xong, chờ Shipper nhận bánh',19,'2026-12-09 15:30:08'),
(31,9,'ready_to_ship','shipping','Shipper đã nhận hộp bánh và đang giao tới khách',19,'2026-12-09 15:30:09'),
(32,9,'shipping','completed','Giao bánh thành công và đã đối soát thanh toán',19,'2026-12-09 15:30:10'),
(33,10,'cancelled','cancelled','Đối soát thanh toán (REFUNDED): Đã chuyển khoản hoàn tiền qua VNPay cho khách hàng',1,'2026-12-09 15:30:51');
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(30) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `coupon_id` bigint(20) unsigned DEFAULT NULL,
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `delivery_address` varchar(255) NOT NULL,
  `delivery_type` enum('immediate','scheduled') NOT NULL DEFAULT 'immediate',
  `delivery_time` datetime DEFAULT NULL,
  `order_note` text DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cod','vnpay','momo') NOT NULL DEFAULT 'cod',
  `payment_status` enum('unpaid','paid','refund_pending','refunded') NOT NULL DEFAULT 'unpaid',
  `order_status` enum('pending','confirmed','preparing','ready_to_ship','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  `cancel_reason` varchar(255) DEFAULT NULL,
  `cancelled_by` enum('customer','admin') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  KEY `orders_phone_index` (`phone`),
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(3,'ORD-20261207-0001',2,35,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','scheduled','2026-12-09 08:47:00',NULL,795000.00,0.00,50000.00,745000.00,'cod','paid','completed',NULL,NULL,'2026-12-06 21:36:07','2026-12-06 21:40:12'),
(4,'ORD-20261207-0002',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','scheduled','2026-12-09 08:41:00',NULL,1745000.00,0.00,0.00,1745000.00,'cod','paid','completed',NULL,NULL,'2026-12-06 21:37:46','2026-12-06 21:40:12'),
(5,'ORD-20261207-0003',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','scheduled','2026-12-07 10:43:00',NULL,1316000.00,0.00,0.00,1316000.00,'vnpay','paid','completed',NULL,NULL,'2026-12-06 21:38:05','2026-12-06 21:38:56'),
(6,'ORD-20261209-0004',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','immediate',NULL,'QA COD Order Test',728000.00,0.00,0.00,728000.00,'cod','unpaid','cancelled','QA test hủy COD','customer','2026-12-09 14:49:45','2026-12-09 14:50:10'),
(7,'ORD-20261209-0005',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','immediate',NULL,'QA VNPay Test',49000.00,15000.00,0.00,64000.00,'vnpay','refunded','cancelled','QA test hủy VNPay','customer','2026-12-09 14:50:24','2026-12-09 14:54:35'),
(8,'ORD-20261209-0006',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','scheduled','2026-12-10 10:00:00',NULL,459000.00,0.00,20000.00,439000.00,'cod','unpaid','cancelled','QA test hoàn lượt coupon','customer','2026-12-09 15:28:03','2026-12-09 15:28:14'),
(9,'ORD-20261209-0007',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','scheduled','2026-12-10 10:00:00',NULL,124000.00,15000.00,20000.00,119000.00,'cod','paid','completed',NULL,NULL,'2026-12-09 15:28:36','2026-12-09 15:30:10'),
(10,'ORD-20261209-0008',2,NULL,'Nguyễn Minh Anh','0912345678','Số 80 Đường Trịnh Văn Bô, Phường Phương Canh, Quận Nam Từ Liêm, Hà Nội','scheduled','2026-12-10 10:00:00',NULL,49000.00,15000.00,0.00,64000.00,'vnpay','refunded','cancelled','QA test hoàn tiền VNPay','customer','2026-12-09 15:28:40','2026-12-09 15:30:51');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(150) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `payment_method` enum('cod','vnpay','momo') NOT NULL DEFAULT 'cod',
  `amount` decimal(12,2) NOT NULL,
  `transaction_code` varchar(100) DEFAULT NULL,
  `status` enum('unpaid','paid','refund_pending','refunded') NOT NULL DEFAULT 'unpaid',
  `paid_at` datetime DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_id_unique` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,3,'cod',745000.00,NULL,'paid','2026-12-07 04:40:12','2026-12-07 04:40:12','Thu tiền mặt khi giao bánh (COD)','2026-12-06 21:36:07','2026-12-06 21:40:12'),
(2,4,'cod',1745000.00,NULL,'paid','2026-12-07 04:40:12','2026-12-07 04:40:12','Thu tiền mặt khi giao bánh (COD)','2026-12-06 21:37:46','2026-12-06 21:40:12'),
(3,5,'vnpay',1316000.00,'VNP043813134','paid','2026-12-07 04:38:13','2026-12-07 04:38:13','Khách hàng hoàn tất thanh toán qua cổng VNPay / QR Sandbox (VNP043813134)','2026-12-06 21:38:05','2026-12-06 21:38:13'),
(4,6,'cod',728000.00,NULL,'unpaid',NULL,NULL,'Thu tiền mặt khi giao bánh (COD)','2026-12-09 14:49:46','2026-12-09 14:49:46'),
(5,7,'vnpay',64000.00,'VNP215036159','refunded','2026-12-09 21:50:36','2026-12-09 21:54:35','Đã chuyển khoản hoàn tiền qua VNPay cho khách hàng','2026-12-09 14:50:24','2026-12-09 14:54:35'),
(6,8,'cod',439000.00,NULL,'unpaid',NULL,NULL,'Thu tiền mặt khi giao bánh (COD)','2026-12-09 15:28:03','2026-12-09 15:28:03'),
(7,9,'cod',119000.00,NULL,'paid','2026-12-09 22:30:10','2026-12-09 22:30:10','Thu tiền mặt khi giao bánh (COD)','2026-12-09 15:28:36','2026-12-09 15:30:10'),
(8,10,'vnpay',64000.00,'VNP222851518','refunded','2026-12-09 22:28:51','2026-12-09 22:30:51','Đã chuyển khoản hoàn tiền qua VNPay cho khách hàng','2026-12-09 15:28:40','2026-12-09 15:30:51');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `food_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `comment` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `admin_replied_at` timestamp NULL DEFAULT NULL,
  `status` enum('visible','hidden') NOT NULL DEFAULT 'visible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reviews_user_food_order` (`user_id`,`food_id`,`order_id`),
  KEY `reviews_food_id_foreign` (`food_id`),
  KEY `reviews_order_id_foreign` (`order_id`),
  CONSTRAINT `reviews_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_reviews_rating` CHECK (`rating` >= 1 and `rating` <= 5)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,2,2,5,5,'Bánh kem sữa Hokkaido mềm mịn, vị ngọt thanh và trang trí anh đào rất đẹp mắt!',NULL,NULL,'visible','2026-12-06 21:39:34','2026-12-06 21:39:34'),
(2,2,1,4,5,'Bánh kem tươi mềm mịn, trang trí dâu tây rất đẹp mắt!',NULL,NULL,'visible','2026-12-06 21:40:57','2026-12-06 21:40:57'),
(3,2,64,3,5,'Bánh Macaron nhân kem hạt dẻ cười béo bùi, vỏ giòn nhẹ rất ngon!',NULL,NULL,'visible','2026-12-06 21:41:12','2026-12-09 15:47:18');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_settings`
--

DROP TABLE IF EXISTS `store_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `store_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_settings_setting_key_unique` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_settings`
--

LOCK TABLES `store_settings` WRITE;
/*!40000 ALTER TABLE `store_settings` DISABLE KEYS */;
INSERT INTO `store_settings` VALUES
(1,'store_name','CRUMBO Artisan Patisserie','Tên tiệm bánh hiển thị trên Header và Hóa đơn','2026-11-14 12:32:58','2026-11-14 12:32:58'),
(2,'store_slogan','Artisan Bread and Pastries Made With Pure Love','Khẩu hiệu thương hiệu trên Banner chính','2026-11-14 12:32:58','2026-11-14 12:32:58'),
(3,'store_phone','0901234567','Số điện thoại hotline tiệm bánh','2026-11-14 12:32:58','2026-11-14 12:32:58'),
(4,'store_address','Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội','Địa chỉ tiệm bánh CRUMBO','2026-11-14 12:32:58','2026-11-14 12:32:58'),
(5,'open_time','07:30','Giờ mở lò bánh nhận đơn hằng ngày','2026-11-14 12:32:58','2026-12-05 09:07:41'),
(6,'close_time','22:00','Giờ đóng cửa ngừng nhận đơn','2026-11-14 12:32:58','2026-12-05 09:07:41'),
(7,'is_temporarily_closed','0','0: Đang mở nhận đơn | 1: Tạm nghỉ nhận đơn','2026-11-14 12:32:58','2026-12-09 15:32:18'),
(8,'default_shipping_fee','15000','Phí giao bánh mặc định (VNĐ)','2026-11-14 12:32:58','2026-12-09 14:55:24'),
(9,'free_shipping_min','180000','Miễn phí giao hàng cho đơn bánh từ mức tiền này (VNĐ)','2026-11-14 12:32:58','2026-11-14 12:32:58');
/*!40000 ALTER TABLE `store_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','staff','admin') NOT NULL DEFAULT 'customer',
  `status` enum('active','locked') NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_phone_index` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'CRUMBO Master Baker (Admin)','admin@crumbo.vn','0901234567','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','active','gPhL4CuPcIjG0wXPuzlpga6Gct6XuxoqqKh92Su0Oni1str1Agaaa27VQZ55','2026-11-14 12:32:58','2026-11-14 12:32:58'),
(2,'Nguyễn Minh Anh','minhanh@gmail.com','0912345678','$2y$10$7/.aXw.000h5wxux7X.RmOye.MyCCcXNRgYPD./k06BIJxDFKHHXS','customer','active','9pSGmbrilO8x9V7sUn94Mw94Qc6ohkQTCxDne1caVrarnBIVML2LdjdCl5fm','2026-11-14 12:32:58','2026-12-04 08:35:28'),
(3,'Trần Bảo Ngọc','baongoc@gmail.com','0987654321','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','customer','active','LyHmn0q9F139ig3K1Sq3zSFmT6TBbewXG2fGNkGRBTQLBq7CmmaGqfpCu8Jt','2026-11-14 12:32:58','2026-12-06 21:31:22'),
(4,'Lê Hoàng Nam (Tài khoản khóa thử)','hoangnam@gmail.com','0933445566','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','customer','locked',NULL,'2026-11-14 12:32:58','2026-11-14 12:32:58'),
(18,'Tuấn Lê Đình','ledinhtuan27052005@gmail.com','0367833013','$2y$10$EzrS07mz.7Z7vtVe7po1/.qCClsqLNI2NnjcFicTybVi08BlXfebm','customer','active','O97jxQpj0UHg3shRLg2g3dF23d5ENdPC56SfsKa0hg2QNCoMREEXF6EI68cT','2026-12-05 15:19:57','2026-12-05 15:19:57'),
(19,'Nhân Viên Bếp CRUMBO','staff@crumbo.vn','0909888111','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','staff','active','6P39OTxRB186w39gVNqv6GHG0IK2f9sE3XaNdMZmpD3Z9Y8MFz2DoRRbUCRt','2026-12-09 15:20:08','2026-12-09 15:20:08');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10  0:32:30
