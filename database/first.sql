/*
SQLyog Community v13.2.0 (64 bit)
MySQL - 12.0.2-MariaDB : Database - inventory_db
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`inventory_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `inventory_db`;

/*Table structure for table `admin_notifications` */

DROP TABLE IF EXISTS `admin_notifications`;

CREATE TABLE `admin_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `admin_notifications` */

insert  into `admin_notifications`(`id`,`type`,`message`,`link`,`is_read`,`created_at`) values 
(7,whatsapp,New WhatsApp Order via Microeconomics for business (first year) from Devbarat Ji (9816247609),whatsapp_messages.php?id=16,0,2026-01-17 20:29:18),
(8,whatsapp,New WhatsApp Order via Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू from Admin User (9800000000),whatsapp_messages.php?id=17,0,2026-01-17 20:42:20),
(9,whatsapp,New WhatsApp Order via Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू from Admin User (9800000000),whatsapp_messages.php?id=18,0,2026-01-17 20:43:28),
(10,whatsapp,New WhatsApp Order via Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू from Admin User (9800000000),whatsapp_messages.php?id=19,0,2026-01-17 20:43:48),
(11,whatsapp,New WhatsApp Order via Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू from Admin User (9800000000),whatsapp_messages.php?id=20,0,2026-01-17 20:51:00),
(12,whatsapp,New WhatsApp Order via Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू from Admin User (9800000000),whatsapp_messages.php?id=21,0,2026-01-17 20:51:57),
(13,whatsapp,New WhatsApp Order via Taxation in Nepal from Admin User (9800000000),whatsapp_messages.php?id=22,0,2026-01-17 20:52:07),
(14,whatsapp,New WhatsApp Order via Taxation in Nepal from Admin User (9800000000),whatsapp_messages.php?id=23,0,2026-01-17 20:52:16),
(15,whatsapp,New WhatsApp Order via माध्यमिक तह शिक्षक Secondary Level Teacher from Admin User (9800000000),whatsapp_messages.php?id=24,0,2026-01-17 20:52:31),
(16,whatsapp,New WhatsApp Order via Fundament of Marketing from Devbarat Ji (9816247609),whatsapp_messages.php?id=25,0,2026-01-17 20:55:14),
(17,whatsapp,New WhatsApp Order via शिक्षक सेवा अायाेग माध्यमिक तह Teachers Service Commission Secondary Level from Admin User (9800000000),whatsapp_messages.php?id=26,0,2026-01-17 20:58:59);

/*Table structure for table `book_categories` */

DROP TABLE IF EXISTS `book_categories`;

CREATE TABLE `book_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `book_categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `book_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `book_categories` */

insert  into `book_categories`(`id`,`name`,`slug`,`parent_id`,`description`,`image_url`,`sort_order`,`is_active`,`is_featured`,`created_at`,`updated_at`) values 
(1,Academic Books,academic-books,NULL,NULL,NULL,1,1,1,2026-01-08 22:00:44,2026-01-08 22:00:44),
(2,Guides & Question Banks,guides-question-banks,NULL,NULL,NULL,2,1,1,2026-01-08 22:00:44,2026-01-08 22:00:44),
(3,Lok Sewa Preparation,lok-sewa-preparation,NULL,NULL,NULL,3,1,1,2026-01-08 22:00:44,2026-01-08 22:00:44),
(6,School (Grade 1-10),school-grade-1-10,1,NULL,NULL,1,1,0,2026-01-08 22:00:48,2026-01-08 22:00:48),
(7,Plus Two (Grade 11-12),plus-two,1,NULL,NULL,2,1,0,2026-01-08 22:00:48,2026-01-08 22:00:48),
(8,Bachelor Level,bachelor-level,1,NULL,NULL,3,1,0,2026-01-08 22:00:48,2026-01-08 22:00:48),
(9,Master Level,master-level,1,NULL,NULL,4,1,0,2026-01-08 22:00:48,2026-01-08 22:00:48),
(10,Engineering Guides,engineering-guides,2,NULL,NULL,1,1,0,2026-01-08 22:00:52,2026-01-08 22:00:52),
(11,Medical Guides,medical-guides,2,NULL,NULL,2,1,0,2026-01-08 22:00:52,2026-01-08 22:00:52),
(12,BBS Books ,management-guides,2,NULL,NULL,3,1,0,2026-01-08 22:00:52,2026-01-17 20:25:19),
(13,Science & Math,science-math-guides,2,NULL,NULL,4,1,0,2026-01-08 22:00:52,2026-01-08 22:00:52),
(14,General Knowledge,general-knowledge,3,NULL,NULL,1,1,0,2026-01-08 22:00:56,2026-01-08 22:00:56),
(15,Current Affairs,current-affairs,3,NULL,NULL,2,1,0,2026-01-08 22:00:56,2026-01-08 22:00:56),
(16,Model Questions,model-questions,3,NULL,NULL,3,1,0,2026-01-08 22:00:56,2026-01-08 22:00:56),
(17,Interview Preparation,interview-prep,3,NULL,NULL,4,1,0,2026-01-08 22:00:56,2026-01-08 22:00:56),
(18,NEA Fifth level,nea-fifth-level,3,,NULL,0,1,0,2026-01-16 15:26:07,2026-01-16 15:26:07),
(19,NEA Fifth level,nea-fifth-level-1768557418,NULL,,NULL,0,1,0,2026-01-16 15:41:58,2026-01-16 15:41:58),
(21,NEA Prashan,nea-prashan,19,,NULL,0,1,0,2026-01-16 15:43:09,2026-01-16 15:43:09),
(22,Lekha,lekha,19,,NULL,0,1,0,2026-01-16 17:34:26,2026-01-16 17:34:26),
(23,BBS,bbs,NULL,,NULL,0,1,0,2026-01-17 11:58:44,2026-01-17 11:58:44),
(24,First Year,first-year,23,,NULL,0,1,0,2026-01-17 11:59:04,2026-01-17 11:59:04),
(25,Second year,second-year,23,,NULL,0,1,0,2026-01-17 11:59:14,2026-01-17 11:59:14),
(26,Third Year,third-year,23,,NULL,0,1,0,2026-01-17 11:59:31,2026-01-17 11:59:31),
(27,Fourth Year,forth,23,,NULL,0,1,0,2026-01-17 11:59:40,2026-01-17 13:03:06),
(28,MBS,mbs,NULL,,NULL,0,1,0,2026-01-17 12:42:24,2026-01-17 12:42:24),
(29,First Semester,first-semester,28,,NULL,0,1,0,2026-01-17 12:42:48,2026-01-17 12:42:48),
(30,Second Semester,second-semester,28,,NULL,0,1,0,2026-01-17 12:43:10,2026-01-17 12:43:10),
(31,Third Semester,third-semester,28,,NULL,0,1,0,2026-01-17 12:43:24,2026-01-17 12:43:24),
(32,Forth Semester,forth-semester,28,,NULL,0,1,0,2026-01-17 12:43:37,2026-01-17 12:43:37),
(33,Fifth semester,fifth-semester,28,,NULL,0,1,0,2026-01-17 12:43:51,2026-01-17 12:43:51),
(34,Sixth Semester,sixth-semester,28,,NULL,0,1,0,2026-01-17 12:44:23,2026-01-17 12:44:23),
(35,Teacher Service Commission,teacher-service-commission,NULL,,NULL,0,1,0,2026-01-17 18:51:19,2026-01-17 18:51:19),
(36,Secondary Level,secondary-level,35,,NULL,0,1,0,2026-01-17 18:52:15,2026-01-17 18:52:15),
(37,Lower Secondary Level,lower-secondary-level,35,,NULL,0,1,0,2026-01-17 18:52:31,2026-01-17 18:52:31),
(38,Technical Assitant,technical-assitant,35,,NULL,0,1,0,2026-01-17 22:32:25,2026-01-17 22:32:25);

/*Table structure for table `books` */

DROP TABLE IF EXISTS `books`;

CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `publisher_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `language` varchar(50) DEFAULT 'Nepali',
  `edition` varchar(50) DEFAULT '2082',
  `syllabus_year` varchar(10) DEFAULT NULL,
  `exam_id` int(11) DEFAULT NULL,
  `post_name` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) NOT NULL,
  `description` mediumtext DEFAULT NULL,
  `search_keywords` text DEFAULT NULL,
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `priority` int(11) DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `publisher_id` (`publisher_id`),
  KEY `category_id` (`category_id`),
  KEY `exam_id` (`exam_id`),
  FULLTEXT KEY `search_idx` (`title`,`author`,`search_keywords`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `books` */

insert  into `books`(`id`,`title`,`author`,`publisher_id`,`category_id`,`price`,`discount_price`,`stock`,`language`,`edition`,`syllabus_year`,`exam_id`,`post_name`,`cover_image`,`description`,`search_keywords`,`is_best_seller`,`priority`,`is_active`,`deleted_at`,`created_at`,`updated_at`) values 
(3,Nayab subba  Exam Manaul,Chiran Koirala, Kumarprasad Bhatrai , Chiran Koirala,13,14,1585.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_6969f59935e55.jpeg,In "Nyab Shubaa Exam Manaul", Chiran Koirala, Kumarprasad Bhatrai , Chiran Koirala presents a unique perspective that challenges conventional thinking. This book is an essential addition to any collection, promising to enlighten and inspire its readers.

Chiran Koirala, Kumarprasad Bhatrai , Chiran Koirala द्वारा लिखित "Nyab Shubaa Exam Manaul" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,Nyab, Shubaa, Exam, Manaul, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 13:45:34,2026-01-16 14:28:05),
(4,Nayab subba Safalta Ko sathi,Mitra Prsad Ghimere , Kailash Thkal,20,14,1490.00,0.00,100,Nepali,2082/2083,NULL,NULL,NULL,book_6969f22c55589.jpg,Discover the insights of "Nyab Shubba Safalta Ko sathi", a compelling work by Mitra Prsad Ghimere , Kailash Thkal. This book delves deep into its subject matter, offering readers a comprehensive guide that is both informative and engaging.

"Nyab Shubba Safalta Ko sathi" लेखक Mitra Prsad Ghimere , Kailash Thkal को एक उत्कृष्ट कृति हो। यो पुस्तकले विषयवस्तुलाई गहिराइमा पुगेर सरल भाषामा प्रस्तुत गरेको छ, जुन पाठकहरूका लागि अत्यन्त उपयोगी हुनेछ।,Nyab, Shubba, Safalta, Sathi, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 13:47:43,2026-01-17 12:16:58),
(5,Nayab subba  Gyan Sagar,Rajendra Rawat Ishawar Adhikari,16,14,1250.00,0.00,100,Nepali,2081/2082,NULL,NULL,NULL,book_6969f62a439a1.jpeg,Discover the insights of "Nyab Subba Gyan Sagar", a compelling work by Rajendra Rawat Ishawar Adhikari. This book delves deep into its subject matter, offering readers a comprehensive guide that is both informative and engaging.

Rajendra Rawat Ishawar Adhikari द्वारा लिखित "Nyab Subba Gyan Sagar" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,Nyab, Subba, Gyan, Sagar, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 14:11:18,2026-01-16 14:27:44),
(6,Nayab subba  परिक्षा key,Tul Khadhka,18,14,1585.00,0.00,100,Nepali,,NULL,NULL,NULL,book_6969f6b723b9b.jpeg,Discover the insights of "Nyab Subba परिक्षा key", a compelling work by Tul Khadhka. This book delves deep into its subject matter, offering readers a comprehensive guide that is both informative and engaging.

"Nyab Subba परिक्षा key" लेखक Tul Khadhka को एक उत्कृष्ट कृति हो। यो पुस्तकले विषयवस्तुलाई गहिराइमा पुगेर सरल भाषामा प्रस्तुत गरेको छ, जुन पाठकहरूका लागि अत्यन्त उपयोगी हुनेछ।,Nyab, Subba, परिक्षा, Book, New Arrival,0,0,1,NULL,2026-01-16 14:13:39,2026-01-16 14:27:36),
(7,Nayab subba   Inspire Publication,Prem bohara , Resham Kumar BC,19,14,1190.00,0.00,100,Nepali,,NULL,NULL,NULL,book_6969f7544920d.jpeg,In "Nyab subba  Inspire Publications", Prem bohara , Resham Kumar BC presents a unique perspective that challenges conventional thinking. This book is an essential addition to any collection, promising to enlighten and inspire its readers.

यदि तपाइँ उत्कृष्ट पठन सामग्रीको खोजीमा हुनुहुन्छ भने, "Nyab subba  Inspire Publications" तपाइँको लागि सही रोजाइ हुन सक्छ। Prem bohara , Resham Kumar BC को यो पुस्तकले तपाइँको ज्ञानको दायरा फराकिलो बनाउन मद्दत गर्नेछ।,Nyab, Subba, Inspire, Publications, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 14:16:16,2026-01-17 16:07:38),
(8,Nayab subba  Cosmic Publications,Gopichandra Paudel , Madan Khadka , Sumandra Bahadur dhami,14,14,1250.00,0.00,100,Nepali,2025/2026,NULL,NULL,NULL,book_6969f817ca355.jpg,In "Nyab Shubha Cosmic Publications", Gopichandra Paudel , Madan Khadka , Sumandra Bahadur dhami presents a unique perspective that challenges conventional thinking. This book is an essential addition to any collection, promising to enlighten and inspire its readers.

Gopichandra Paudel , Madan Khadka , Sumandra Bahadur dhami द्वारा लिखित "Nyab Shubha Cosmic Publications" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,Nyab, Shubha, Cosmic, Publications, Book, Best Seller, New Arrival,0,3,1,NULL,2026-01-16 14:19:31,2026-01-16 14:36:09),
(9,Nayab subba  Aditya Book,Prem bahadur bduwal,15,14,1350.00,0.00,100,Nepali,New,NULL,NULL,NULL,book_6969f89c753f9.jpeg,"Nyab subba Aditya Book" by Prem bahadur bduwal stands out as a must-read in its category. Carefully crafted and rigorously researched, it provides value to students and professionals alike looking to expand their knowledge.

Prem bahadur bduwal द्वारा लिखित "Nyab subba Aditya Book" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,,0,2,1,NULL,2026-01-16 14:21:44,2026-01-16 14:36:06),
(10,Nayab subba   Delight Print,Sabin Ghimere,17,14,1195.00,0.00,100,Nepali,2082/83,NULL,NULL,NULL,book_6969f9584ceff.jpeg,Sabin Ghimere द्वारा लिखित "Nyab Shuba  Delight Print" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,Nyab, Shuba, Delight, Print, Book, Best Seller, New Arrival,0,1,1,NULL,2026-01-16 14:24:52,2026-01-16 14:34:33),
(11,NEA Prashasan Samuh,Er Narayan Prasad Khanal,24,18,1350.00,0.00,100,Both,2082/83,NULL,NULL,NULL,book_696a02c900295.jpeg,In "NEA Prashasan Samuh", Er Narayan Prasad Khanal presents a unique perspective that challenges conventional thinking. This book is an essential addition to any collection, promising to enlighten and inspire its readers.

"NEA Prashasan Samuh" लेखक Er Narayan Prasad Khanal को एक उत्कृष्ट कृति हो। यो पुस्तकले विषयवस्तुलाई गहिराइमा पुगेर सरल भाषामा प्रस्तुत गरेको छ, जुन पाठकहरूका लागि अत्यन्त उपयोगी हुनेछ।,Prashasan, Samuh, Book, Best Seller, New Arrival,0,1,1,NULL,2026-01-16 15:05:09,2026-01-16 15:31:25),
(12,NEA Dream Publication house,Chudamani,21,18,1259.00,0.00,100,Nepali,2081/82,NULL,NULL,NULL,book_696a053e54b0d.jpeg,Discover the insights of "NEA Dream Publication house", a compelling work by Chudamani. This book delves deep into its subject matter, offering readers a comprehensive guide that is both informative and engaging.

"NEA Dream Publication house" लेखक Chudamani को एक उत्कृष्ट कृति हो। यो पुस्तकले विषयवस्तुलाई गहिराइमा पुगेर सरल भाषामा प्रस्तुत गरेको छ, जुन पाठकहरूका लागि अत्यन्त उपयोगी हुनेछ।,Dream, Publication, House, Book, Best Seller, New Arrival,0,1,1,NULL,2026-01-16 15:15:38,2026-01-16 15:31:06),
(13,Nepal Vidhyut Pradhikaran ( NEA ) Aksharank Publications,Vishnulal Giri,23,18,1360.00,0.00,100,Nepali,2026,NULL,NULL,NULL,book_696a05cdbf100.jpeg,Discover the insights of "Nepal Vidhyut Pradhikaran ( NEA ) Aksharank Publications", a compelling work by Vishnulal Giri. This book delves deep into its subject matter, offering readers a comprehensive guide that is both informative and engaging.

Vishnulal Giri द्वारा लिखित "Nepal Vidhyut Pradhikaran ( NEA ) Aksharank Publications" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,Nepal, Vidhyut, Pradhikaran, Aksharank, Publications, Book, Best Seller, New Arrival,0,1,1,NULL,2026-01-16 15:18:01,2026-01-17 13:23:31),
(14,NEA Parixa sarathi GoodWill fifth level,Tank K.C,22,18,1190.00,0.00,100,Nepali,2025/2026,NULL,NULL,NULL,book_696a06574c7fe.jpeg,Discover the insights of "NEA Parixa sarathi GoodWill fifth level", a compelling work by Tank K.C. This book delves deep into its subject matter, offering readers a comprehensive guide that is both informative and engaging.

"NEA Parixa sarathi GoodWill fifth level" लेखक Tank K.C को एक उत्कृष्ट कृति हो। यो पुस्तकले विषयवस्तुलाई गहिराइमा पुगेर सरल भाषामा प्रस्तुत गरेको छ, जुन पाठकहरूका लागि अत्यन्त उपयोगी हुनेछ।,Parixa, Sarathi, Goodwill, Fifth, Level, Book, Best Seller, New Arrival,0,1,1,NULL,2026-01-16 15:20:19,2026-01-16 19:39:44),
(15,NEA second papper Inspire Publication,Kamal Bhushal , Budhisagar bushal,19,18,945.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696a06ca4399f.jpeg,"NEA second papper Inspire Publication" by Kamal Bhushal , Budhisagar bushal stands out as a must-read in its category. Carefully crafted and rigorously researched, it provides value to students and professionals alike looking to expand their knowledge.

Kamal Bhushal , Budhisagar bushal द्वारा लिखित "NEA second papper Inspire Publication" ले पाठकहरूलाई नयाँ दृष्टिकोण प्रदान गर्दछ। यो पुस्तक विद्यार्थी र जिज्ञासुहरूका लागि ज्ञानको भण्डार सावित हुनेछ।,Second, Papper, Inspire, Publication, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 15:22:14,2026-01-16 19:49:31),
(16,NEA Fifth level Vidha Vikash,Mitra Prasad Ghimira,20,14,1095.00,0.00,100,Nepali,2081,NULL,NULL,NULL,book_696a07389670f.jpeg,"NEA Fifth level Vidha Vikash" by Mitra Prasad Ghimira stands out as a must-read in its category. Carefully crafted and rigorously researched, it provides value to students and professionals alike looking to expand their knowledge.

"NEA Fifth level Vidha Vikash" लेखक Mitra Prasad Ghimira को एक उत्कृष्ट कृति हो। यो पुस्तकले विषयवस्तुलाई गहिराइमा पुगेर सरल भाषामा प्रस्तुत गरेको छ, जुन पाठकहरूका लागि अत्यन्त उपयोगी हुनेछ।,Fifth, Level, Vidha, Vikash, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 15:24:04,2026-01-16 15:24:04),
(17,NEA Fifth level Delight Print,Kulchandra Prajuli,17,18,1195.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696a0895a4d9e.jpeg,In "NEA Fifth level Delight Print", Kulchandra Prajuli presents a unique perspective that challenges conventional thinking. This book is an essential addition to any collection, promising to enlighten and inspire its readers.

यदि तपाइँ उत्कृष्ट पठन सामग्रीको खोजीमा हुनुहुन्छ भने, "NEA Fifth level Delight Print" तपाइँको लागि सही रोजाइ हुन सक्छ। Kulchandra Prajuli को यो पुस्तकले तपाइँको ज्ञानको दायरा फराकिलो बनाउन मद्दत गर्नेछ।,Fifth, Level, Delight, Print, Book, Best Seller, New Arrival,0,0,1,NULL,2026-01-16 15:29:53,2026-01-16 15:30:15),
(19,Nea  fifth lebel,Tank K.C,13,8,1500.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b1b7001243.jpeg,PRACTICAL LOK SEWA GUIDE: "Nea  fifth lebel" bridges theoretical knowledge and practical examination skills for  section. Authored by Tank K.C, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Nea  fifth lebel" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Tank K.C द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Nea, Fifth, Lebel, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 11:02:36,2026-01-17 11:03:25),
(20,Business Statistics (BBS firsr year),Pralhada baidar,26,12,395.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b27f43bb54.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "Business Statistics (BBS firsr year)" by Pralhada baidar provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Pralhada baidar द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Business Statistics (BBS firsr year)" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,,0,0,1,NULL,2026-01-17 11:56:00,2026-01-17 12:01:04),
(21,Fundament of Marketing,Sandip karna,26,12,295.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b27fb26095.jpeg,DEFINITIVE LOK SEWA RESOURCE: Sandip karna's "Fundament of Marketing" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Sandip karna को "Fundament of Marketing"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,Fundament, Marketing, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 11:56:07,2026-01-17 11:56:07),
(22,Financial Accounting and analysis,Shree ratna shakya,26,12,355.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b287463a43.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Financial Accounting and analysis" by Shree ratna shakya provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Shree ratna shakya द्वारा लिखित "Financial Accounting and analysis" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Financial, And, Analysis, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Accounting,0,0,1,NULL,2026-01-17 11:58:08,2026-01-17 12:00:25),
(23,Taxation in Nepal,Eshwari Prasad And GiriPrasad Koirala,26,12,365.00,0.00,100,English,,NULL,NULL,NULL,book_696b287ce7b0f.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author Eshwari Prasad And GiriPrasad Koirala presents "Taxation in Nepal" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Eshwari Prasad And GiriPrasad Koirala को "Taxation in Nepal" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Taxation, Nepal, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Lok Sewa Preparation, Gazetted Officer, Non-Gazetted, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 11:58:16,2026-01-17 11:58:16),
(24,Microeconomics for business (first year),laxmi khanal,26,12,335.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b2d9b19091.jpeg,PRACTICAL LOK SEWA GUIDE: "Microeconomics for business (first year)" bridges theoretical knowledge and practical examination skills for  section. Authored by laxmi khanal, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Microeconomics for business (first year)" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक laxmi khanal द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 11:59:58,2026-01-17 12:20:07),
(25,Principle of management,Ganesh K.Karki,26,24,345.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b2ec12c253.jpeg,DEFINITIVE LOK SEWA RESOURCE: Ganesh K.Karki's "Principle of management" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Ganesh K.Karki को "Principle of management"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 12:01:04,2026-01-17 12:25:01),
(26,Business English,Gyanab Raj Gautam,26,24,335.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b2f2e247b5.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Business English" by Gyanab Raj Gautam provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Gyanab Raj Gautam द्वारा लिखित "Business English" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,,0,0,1,NULL,2026-01-17 12:02:19,2026-01-17 12:26:50),
(27,Business Law,T sharma,26,26,365.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b297132151.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "Business Law" by T sharma provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: T sharma द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Business Law" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,,0,0,1,NULL,2026-01-17 12:02:21,2026-01-17 12:02:21),
(28,व्यवस्थापन को सिद्धान्त,tricholan sharam,26,24,345.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b2f962eddd.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author tricholan sharam presents "व्यवस्थापन को सिद्धान्त" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक tricholan sharam को "व्यवस्थापन को सिद्धान्त" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,,0,0,1,NULL,2026-01-17 12:05:04,2026-01-17 12:28:34),
(29,Foundations of financial system in Nepal  नेपालमा वित्तीय प्रणालीको आधारशिला,T sharma,26,24,255.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b2a1ac1ca0.jpeg,Foundations of financial system in Nepal  नेपालमा वित्तीय प्रणालीको आधारशिला" bridges theoretical knowledge and practical examination skills for  section. Authored by T sharma, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Foundations of financial system in Nepal  नेपालमा वित्तीय प्रणालीको आधारशिला" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक T sharma द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको। Foundations of financial system in Nepal  नेपालमा वित्तीय प्रणालीको आधारशिला,,0,0,1,NULL,2026-01-17 12:05:10,2026-01-17 12:05:10),
(30,Microeconomics for business,laxmi khanal,26,24,335.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b2fe11765e.jpeg,DEFINITIVE LOK SEWA RESOURCE: laxmi khanal's "Microeconomics for business" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: laxmi khanal को "Microeconomics for business"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 12:06:58,2026-01-17 12:29:49),
(31,वित्तीय लेखा र विश्लेषण,Shree ratna shakya,26,24,355.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b30396c3cf.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "वित्तीय लेखा र विश्लेषण" by Shree ratna shakya provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Shree ratna shakya द्वारा विशेषज्ञतापूर्वक तयार पारिएको "वित्तीय लेखा र विश्लेषण" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,,0,0,1,NULL,2026-01-17 12:08:31,2026-01-17 12:31:17),
(32,Fundamentals of Marketing बजार शास्त्र को आधारभूत कुराहरु,T sharma,26,26,295.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b2b166fd53.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Fundamentals of Marketing बजार शास्त्र को आधारभूत कुराहरु" by T sharma provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: T sharma द्वारा लिखित "Fundamentals of Marketing बजार शास्त्र को आधारभूत कुराहरु" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Fundamentals, Marketing, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 12:09:22,2026-01-17 12:09:22),
(33,व्यापार तथ्याङ्क,Pralhada baidar, T.sharma,26,24,395.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b2e2faddb4.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author Pralhada baidar, T.sharma presents "व्यापार तथ्याङ्क" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Pralhada baidar, T.sharma को "व्यापार तथ्याङ्क" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,,0,0,1,NULL,2026-01-17 12:10:33,2026-01-17 12:22:35),
(34,Business Enviroment and strategic Management,D Bhandari,26,26,295.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b2b8e1eadc.jpeg,PRACTICAL LOK SEWA GUIDE: "Business Enviroment and strategic Management" bridges theoretical knowledge and practical examination skills for  section. Authored by D Bhandari, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Business Enviroment and strategic Management" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक D Bhandari द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Business, Enviroment, And, Strategic, Management, Lok Sewa, PSC Nepal, Government Job, Gazetted Officer, Non-Gazetted, Technical Service,0,0,1,NULL,2026-01-17 12:11:22,2026-01-17 12:16:58),
(35,OLD is GOLD,ASMITA PUBLICATOION,26,24,325.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b30ace0550.jpeg,DEFINITIVE LOK SEWA RESOURCE: ASMITA PUBLICATOION's "OLD is GOLD" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: ASMITA PUBLICATOION को "OLD is GOLD"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 12:12:09,2026-01-17 12:34:58),
(36,Old is Gold,Asmita,26,26,325.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b2df3f3336.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "Old is Gold" by Asmita provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Asmita द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Old is Gold" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Old, Gold, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 12:21:35,2026-01-17 12:21:35),
(37,Busines Law,Y Pandey,26,26,365.00,0.00,100,English,,NULL,NULL,NULL,book_696b2e5d81fea.jpeg,"Busines Law" by Y Pandey provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Y Pandey द्वारा लिखित "Busines Law" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Busines, Law, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 12:23:21,2026-01-17 12:23:21),
(38,Taxation in Nepal,Ishwari P.Bhattarai & Girija P. Koirala,26,26,365.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b2f3f37e75.jpeg,Expert author Ishwari P.Bhattarai & Girija P. Koirala presents "Taxation in Nepal" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Ishwari P.Bhattarai & Girija P. Koirala को "Taxation in Nepal" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Taxation, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 12:27:07,2026-01-17 12:27:07),
(39,Foundations of Financial System in Nepal,T sharma,26,26,255.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b2f98cbb66.jpeg,"Foundations of Financial System in Nepal" bridges theoretical knowledge and practical examination skills for  section. Authored by T sharma, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Foundations of Financial System in Nepal" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक T sharma द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Foundations, Financial, System, Nepal, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service,0,0,1,NULL,2026-01-17 12:28:36,2026-01-17 12:28:36),
(40,Business Enviroment and Strategic management,D Bhandari,26,26,295.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b300f37486.jpeg,D Bhandari's "Business Enviroment and Strategic management" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: D Bhandari को "Business Enviroment and Strategic management"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,Business, Enviroment, And, Strategic, Management, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service,0,0,1,NULL,2026-01-17 12:30:35,2026-01-17 12:30:35),
(41,Entrepreneurship,H.B singh,26,31,275.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b3499bbcc2.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "Entrepreneurship" by H.B singh provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: H.B singh द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Entrepreneurship" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,,0,0,1,NULL,2026-01-17 12:49:57,2026-01-17 12:49:57),
(42,Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू,T sharma,26,27,265.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b34c6c7b1d.jpeg,Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू" by T sharma provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed forBBS exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: T sharma द्वारा लिखित "Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Fundamentals, Corporate, Finance, Lok Sewa, Public Service Commission, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 12:50:42,2026-01-17 12:50:42),
(43,Business Research Methods,B.Acharya,26,27,235.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b356f7334c.jpeg,PRACTICAL LOK SEWA GUIDE: "Business Research Methods" bridges theoretical knowledge and practical examination skills for  section. Authored by B.Acharya, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Business Research Methods" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक B.Acharya द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 12:53:31,2026-01-17 12:53:31),
(44,Management of financial Institutions,T sharma,26,27,245.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b3594d31f0.jpeg,T sharma's "Management of financial Institutions" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: T sharma को "Management of financial Institutions"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,Management, Financial, Institutions, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 12:54:08,2026-01-17 12:54:08),
(45,Entrepreneurships,HB singh,26,27,265.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b361015be3.jpeg,This expertly crafted guide "Entrepreneurships" by HB singh provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: HB singh द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Entrepreneurships" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Entrepreneurships, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions, Practice Set,0,0,1,NULL,2026-01-17 12:56:12,2026-01-17 12:56:12),
(46,Management of financial institute,Sharad Adhikari and T.Sharma,26,27,235.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b36ec9f8af.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Management of financial institute" by Sharad Adhikari and T.Sharma provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Sharad Adhikari and T.Sharma द्वारा लिखित "Management of financial institute" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,,0,0,1,NULL,2026-01-17 12:59:52,2026-01-17 12:59:52),
(47,Fundamental of INVESTMENT,Prakash Aryal and T.sharma,26,27,345.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b3742e6e71.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author Prakash Aryal and T.sharma presents "Fundamental of INVESTMENT" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Prakash Aryal and T.sharma को "Fundamental of INVESTMENT" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,,0,0,1,NULL,2026-01-17 13:01:18,2026-01-17 13:01:18),
(48,Commercial bank management,Bhola Nepal,26,27,255.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b380cb5f3f.jpeg,PRACTICAL LOK SEWA GUIDE: "Commercial bank management" bridges theoretical knowledge and practical examination skills for  section. Authored by Bhola Nepal, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Commercial bank management" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Bhola Nepal द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 13:04:40,2026-01-17 13:04:40),
(49,business research methods  व्यापार अनुसन्धान विधिहरू,T sharma,26,27,235.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b38647e775.jpeg,T sharma's "business research methods  व्यापार अनुसन्धान विधिहरू" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: T sharma को "business research methods  व्यापार अनुसन्धान विधिहरू"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,Business, Research, Methods, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 13:06:08,2026-01-17 13:06:08),
(50,Fundamentals of Services Marketing,Anand Ghimere,26,27,255.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b38c613a80.jpeg,This expertly crafted guide "Fundamentals of Services Marketing" by Anand Ghimere provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Anand Ghimere द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Fundamentals of Services Marketing" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Fundamentals, Services, Marketing, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 13:07:46,2026-01-17 13:07:46),
(51,Fundamental of corporate finance,Prakash Aryal and T.sharma,26,27,265.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b393de7f7d.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Fundamental of corporate finance" by Prakash Aryal and T.sharma provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Prakash Aryal and T.sharma द्वारा लिखित "Fundamental of corporate finance" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,,0,0,1,NULL,2026-01-17 13:09:45,2026-01-17 13:09:45),
(52,Fundamentals of Advertising विज्ञापनको आधारभूत कुराहरू,आनन्द घिमिरे,26,27,295.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b39d071da4.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author  presents "Fundamentals of Advertising वि" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per 295 requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक  को "Fundamentals of Advertising वि" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Fundamentals, Advertising, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 13:12:12,2026-01-17 13:12:12),
(53,Accounting for business,Sushil dahal,26,27,355.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b3a1c2acd1.jpeg,PRACTICAL LOK SEWA GUIDE: "Accounting for business" bridges theoretical knowledge and practical examination skills for  section. Authored by Sushil dahal, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Accounting for business" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Sushil dahal द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 13:13:28,2026-01-17 13:13:28),
(54,Advance financial accounting,Shree ratna shakya,26,27,245.00,0.00,100,English,2082,NULL,NULL,NULL,book_696b3a87a0dc3.jpeg,DEFINITIVE LOK SEWA RESOURCE: Shree ratna shakya's "Advance financial accounting" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Shree ratna shakya को "Advance financial accounting"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 13:15:15,2026-01-17 13:15:15),
(55,Fundamentals of Selling बिक्रयका अाधारभूत सिधान्त,Anand Prasad  Ghimere,26,27,255.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b3aa31f242.jpeg,This expertly crafted guide "Fundamentals of Selling बिक्रयका अाधारभूत सिधान्त" by Anand Prasad  Ghimere provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Anand Prasad  Ghimere द्वारा विशेषज्ञतापूर्वक तयार पारिएको "Fundamentals of Selling बिक्रयका अाधारभूत सिधान्त" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Fundamentals, Selling, Lok Sewa, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 13:15:43,2026-01-17 13:15:43),
(56,Fundamentals of adversting,Ananda ghimire,26,27,265.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b3b47a31c3.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Fundamentals of adversting" by Ananda ghimire provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Ananda ghimire द्वारा लिखित "Fundamentals of adversting" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,,0,0,1,NULL,2026-01-17 13:18:27,2026-01-17 13:18:27),
(57,Fundamentals of Investment,Prakash aryal and T sharma,26,27,345.00,0.00,100,English,,NULL,NULL,NULL,book_696b3b96f0c96.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author Prakash aryal and T sharma presents "Fundamentals of Investment" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Prakash aryal and T sharma को "Fundamentals of Investment" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Fundamentals, Investment, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 13:19:46,2026-01-17 13:19:46),
(58,Koshi Pradesh Pravidhik saha,Mirta Prasad Ghimire,20,14,1295.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b40c58d76a.jpg,"Koshi Pradesh Pravidhik saha" bridges theoretical knowledge and practical examination skills for  section. Authored by Mirta Prasad Ghimire, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "Koshi Pradesh Pravidhik saha" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Mirta Prasad Ghimire द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Koshi, Pradesh, Pravidhik, Saha, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service,0,0,1,NULL,2026-01-17 13:41:53,2026-01-17 13:41:53),
(59,Koshi Pradhesh 5 level,Devraj luitel,22,16,1290.00,0.00,100,Nepali,2082,NULL,NULL,NULL,book_696b417620157.jpg,DEFINITIVE LOK SEWA RESOURCE: Devraj luitel's "Koshi Pradhesh 5 level" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Devraj luitel को "Koshi Pradhesh 5 level"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 13:44:50,2026-01-17 13:44:50),
(60,sikasha sewa prabidhik sahayak (second paper),rukesh chaulagai,23,16,995.00,995.00,100,Nepali,,NULL,NULL,NULL,book_696b421466b7f.jpg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "sikasha sewa prabidhik sahayak (second paper)" by rukesh chaulagai provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: rukesh chaulagai द्वारा विशेषज्ञतापूर्वक तयार पारिएको "sikasha sewa prabidhik sahayak (second paper)" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,,0,0,1,NULL,2026-01-17 13:47:28,2026-01-17 13:47:28),
(61,Officer's Guru First Ashish Books,Gayenshwar Bhattarai , Chiran Kiorala , Naresh Joshi,13,14,875.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5a568011d.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Officer's Guru First Ashish Books" by Gayenshwar Bhattarai , Chiran Kiorala , Naresh Joshi provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Gayenshwar Bhattarai , Chiran Kiorala , Naresh Joshi द्वारा लिखित "Officer's Guru First Ashish Books" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Officers, Guru, First, Ashish, Books, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service,0,0,1,NULL,2026-01-17 15:30:58,2026-01-17 15:30:58),
(62,शाखा  अधिकृत प्रशनाेतर,Excellence,27,14,795.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5bd2e933f.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author Excellence presents "शाखा  अधिकृत प्रशनाेतर" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Excellence को "शाखा  अधिकृत प्रशनाेतर" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions, Practice Set, Mock Test,0,0,1,NULL,2026-01-17 15:37:18,2026-01-17 15:37:18),
(63,शाखा अधिकृत प्रथम चरण,Mitra Prsad Ghimere , Kailash Thkal,20,14,2096.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5c4c3ea05.jpeg,PRACTICAL LOK SEWA GUIDE: "शाखा अधिकृत प्रथम चरण" bridges theoretical knowledge and practical examination skills for  section. Authored by Mitra Prsad Ghimere , Kailash Thkal, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "शाखा अधिकृत प्रथम चरण" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Mitra Prsad Ghimere , Kailash Thkal द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions, Practice Set, Mock Test,0,0,1,NULL,2026-01-17 15:39:20,2026-01-17 15:39:20),
(64,Administrative Aptitude test  प्रशासनिक अभिरूची परीक्षणा,Chiran Koirala, Naresh Koirala , Kumar P. Bhattarai,13,14,1895.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5cfe40ad4.jpeg,Chiran Koirala, Naresh Koirala , Kumar P. Bhattarai's "Administrative Aptitude test  प्रशासनिक अभिरूची परीक्षणा" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Chiran Koirala, Naresh Koirala , Kumar P. Bhattarai को "Administrative Aptitude test  प्रशासनिक अभिरूची परीक्षणा"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,,0,0,1,NULL,2026-01-17 15:42:18,2026-01-17 15:42:18),
(65,प्रशासनिक अभिरूची परीक्षण,Tul Khadhka,18,14,1995.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5d840596a.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "प्रशासनिक अभिरूची परीक्षण" by Tul Khadhka provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Tul Khadhka द्वारा विशेषज्ञतापूर्वक तयार पारिएको "प्रशासनिक अभिरूची परीक्षण" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions, Practice Set, Mock Test,0,0,1,NULL,2026-01-17 15:44:32,2026-01-17 15:44:32),
(66,Administrative  Aptitude Test प्रशासनिक अभिरूची परीक्षणा,Tank K.C,22,14,2095.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5e33a45f6.jpeg,SPECIALIZED LOK SEWA PREPARATION: "Administrative  Aptitude Test प्रशासनिक अभिरूची परीक्षणा" by Tank K.C provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Tank K.C द्वारा लिखित "Administrative  Aptitude Test प्रशासनिक अभिरूची परीक्षणा" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Administrative, Aptitude, Test, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 15:47:27,2026-01-17 15:47:27),
(67,शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण,Rajendra Rawat,16,14,1495.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b5f31ef397.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author Rajendra Rawat presents "शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Rajendra Rawat को "शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions, Practice Set, Mock Test,0,0,1,NULL,2026-01-17 15:51:41,2026-01-17 15:51:41),
(68,शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण नमुना प्रशनाेतर Section officer,Madan Khadka , Rajiv Niraula . Samundra Bahadur Dhami,14,14,850.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b600189298.jpeg,PRACTICAL LOK SEWA GUIDE: "शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण नमुना प्रशनाेतर Section officer" bridges theoretical knowledge and practical examination skills for  section. Authored by Madan Khadka , Rajiv Niraula . Samundra Bahadur Dhami, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण नमुना प्रशनाेतर Section officer" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Madan Khadka , Rajiv Niraula . Samundra Bahadur Dhami द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Section, Officer, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 15:55:09,2026-01-17 15:55:09),
(70,शाखा अधिकृत प्रशनाेतर,Mitra Prsad Ghimere , Kailash Thakal , Naresh timilsina,20,16,685.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b8b06d22d8.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "शाखा अधिकृत प्रशनाेतर" by Mitra Prsad Ghimere , Kailash Thakal , Naresh timilsina provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Mitra Prsad Ghimere , Kailash Thakal , Naresh timilsina द्वारा विशेषज्ञतापूर्वक तयार पारिएको "शाखा अधिकृत प्रशनाेतर" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions, Practice Set, Mock Test,0,0,1,NULL,2026-01-17 18:58:42,2026-01-17 18:58:42),
(71,शिक्षक सेवा अायाेग माध्यमिक तह Teachers Service Commission Secondary Level,Tank K.C Kirshna Subedi,22,36,1799.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b8c01aad18.jpeg,SPECIALIZED LOK SEWA PREPARATION: "शिक्षक सेवा अायाेग माध्यमिक तह Teachers Service Commission Secondary Level" by Tank K.C Kirshna Subedi provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Tank K.C Kirshna Subedi द्वारा लिखित "शिक्षक सेवा अायाेग माध्यमिक तह Teachers Service Commission Secondary Level" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Teachers, Service, Commission, Secondary, Level, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service,0,0,1,NULL,2026-01-17 19:02:53,2026-01-17 19:02:53),
(72,माध्यमिक तह प्रथम पत्र Secondary Level First Paper,PadamRaj Acharya , Mitra Prasad Ghimere  kailash Thakal,20,36,1795.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b8d0ed5e2b.jpeg,TOPIC-WISE MASTERY FOR LOK SEWA: Expert author PadamRaj Acharya , Mitra Prasad Ghimere  kailash Thakal presents "माध्यमिक तह प्रथम पत्र Secondary Level First Paper" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक PadamRaj Acharya , Mitra Prasad Ghimere  kailash Thakal को "माध्यमिक तह प्रथम पत्र Secondary Level First Paper" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Secondary, Level, First, Paper, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service,0,0,1,NULL,2026-01-17 19:07:22,2026-01-17 19:07:22),
(73,माध्यमिक तह प्रथम पत्र Secondary Level First Papper Union education,Union Education,28,36,1700.00,0.00,100,Nepali,2082/2083,NULL,NULL,NULL,book_696b8dc863c25.jpeg,PRACTICAL LOK SEWA GUIDE: "माध्यमिक तह प्रथम पत्र Secondary Level First Papper Union education" bridges theoretical knowledge and practical examination skills for  section. Authored by Union Education, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "माध्यमिक तह प्रथम पत्र Secondary Level First Papper Union education" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Union Education द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Secondary, Level, First, Papper, Union, Education, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted,0,0,1,NULL,2026-01-17 19:10:28,2026-01-17 19:10:28),
(74,माध्यमिक तह शिक्षक सेवा Secondary Level teacher Service Commision,Arun Timilsina Kumar Prasad , Timilsina  , Rukesh chaugai,23,36,1295.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b8eeb4b42f.jpeg,DEFINITIVE LOK SEWA RESOURCE: Arun Timilsina Kumar Prasad , Timilsina  , Rukesh chaugai's "माध्यमिक तह शिक्षक सेवा Secondary Level teacher Service Commision" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with TSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Arun Timilsina Kumar Prasad , Timilsina  , Rukesh chaugai को "माध्यमिक तह शिक्षक सेवा Secondary Level teacher Service Commision"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,Secondary, Level, Teacher, Service, Commision, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service,0,0,1,NULL,2026-01-17 19:15:19,2026-01-17 19:15:19),
(75,माध्यमिक तह शिक्षक Secondary Level teacher,Govind Prasad Puadel ., Rishikumar Khanal , Prem Bahadur Bduwal,15,36,1675.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b8f93966fc.jpeg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "माध्यमिक तह शिक्षक Secondary Level teacher" by Govind Prasad Puadel ., Rishikumar Khanal , Prem Bahadur Bduwal provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Govind Prasad Puadel ., Rishikumar Khanal , Prem Bahadur Bduwal द्वारा विशेषज्ञतापूर्वक तयार पारिएको "माध्यमिक तह शिक्षक Secondary Level teacher" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,Secondary, Level, Teacher, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 19:18:07,2026-01-17 19:18:07),
(76,माध्यमिक तह शिक्षक Secondary Level Teacher,Dr Toyanath Adhikari Garima B.C , Dipendra Pandey ,Shankar Paudel,29,36,1595.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b903ccdf25.jpeg,SPECIALIZED LOK SEWA PREPARATION: "माध्यमिक तह शिक्षक Secondary Level Teacher" by Dr Toyanath Adhikari Garima B.C , Dipendra Pandey ,Shankar Paudel provides a complete solution for  section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.

विशेष लोक सेवा तयारी: Dr Toyanath Adhikari Garima B.C , Dipendra Pandey ,Shankar Paudel द्वारा लिखित "माध्यमिक तह शिक्षक Secondary Level Teacher" ले  विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।,Secondary, Level, Teacher, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 19:20:56,2026-01-17 19:20:56),
(77,माध्यमिक तह शिक्षक Secondary Level Teacher,Kuber Adhikari , Sitaram Khadka Hom, Ramchandra khadka,30,36,1795.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696b944082083.jpeg,Expert author Kuber Adhikari , Sitaram Khadka Hom, Ramchandra khadka presents "माध्यमिक तह शिक्षक Secondary Level Teacher" - a systematic approach to mastering  for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per TSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.

विषयवार महारत लोक सेवा: अनुभवी लेखक Kuber Adhikari , Sitaram Khadka Hom, Ramchandra khadka को "माध्यमिक तह शिक्षक Secondary Level Teacher" ले  विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।,Secondary, Level, Teacher, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions,0,0,1,NULL,2026-01-17 19:38:04,2026-01-17 19:38:04),
(78,प्राविधिक साहायक Second papper,Rakesh Chaugai,23,38,995.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696bbe477eb33.jpg,PRACTICAL LOK SEWA GUIDE: "प्राविधिक साहायक Second papper" bridges theoretical knowledge and practical examination skills for  section. Authored by Rakesh Chaugai, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.

प्रायोगिक लोक सेवा गाइड: "प्राविधिक साहायक Second papper" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै  विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक Rakesh Chaugai द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।,Second, Papper, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service, Model Questions, Previous Questions,0,0,1,NULL,2026-01-17 22:35:44,2026-01-17 22:37:23),
(79,Koshi Pradhesh Fifth level Second Papper,Devraj luitel,22,14,1290.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696bbebe07de2.jpg,DEFINITIVE LOK SEWA RESOURCE: Devraj luitel's "Koshi Pradhesh Fifth level Second Papper" stands as the most comprehensive reference for  preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.

सम्पूर्ण लोक सेवा स्रोत: Devraj luitel को "Koshi Pradhesh Fifth level Second Papper"  विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।,Koshi, Pradhesh, Fifth, Level, Second, Papper, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Officer Level, Gazetted Officer, Non-Gazetted,0,0,1,NULL,2026-01-17 22:39:22,2026-01-17 22:39:22),
(80,शिक्षा सेवा प्रााविधिक सहायक First Papper and Second Papper,Rukesh chaulagai,23,38,1095.00,0.00,100,Nepali,,NULL,NULL,NULL,book_696bbf684c257.jpg,STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide "शिक्षा सेवा प्रााविधिक सहायक First Papper and Second Papper" by Rukesh chaulagai provides winning strategies for  section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams.

रणनीतिक लोक सेवा तयारी: Rukesh chaulagai द्वारा विशेषज्ञतापूर्वक तयार पारिएको "शिक्षा सेवा प्रााविधिक सहायक First Papper and Second Papper" ले  विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।,First, Papper, And, Second, Lok Sewa, Public Service Commission, PSC Nepal, Government Job, Competitive Exam, Lok Sewa Preparation, Gazetted Officer, Non-Gazetted, Technical Service, Administrative Service,0,0,1,NULL,2026-01-17 22:42:12,2026-01-17 22:42:12);

/*Table structure for table `cart` */

DROP TABLE IF EXISTS `cart`;

CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` enum('item','book') DEFAULT 'item',
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cart` */

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `categories` */

insert  into `categories`(`id`,`category_name`,`slug`,`description`,`image_url`,`sort_order`,`is_active`,`is_featured`,`created_at`,`updated_at`) values 
(2,Stationery,stationery,Office and school supplies,NULL,2,1,1,2026-01-08 20:18:59,2026-01-08 20:18:59),
(3,Office Supplies,office-supplies,Essential office items,NULL,3,1,0,2026-01-08 20:18:59,2026-01-08 20:18:59),
(4,Notebooks & Diaries,notebooks-diaries,Notebooks, journals, and diaries,NULL,4,1,0,2026-01-08 20:18:59,2026-01-08 20:18:59),
(5,Art Supplies,art-supplies,Drawing and painting materials,NULL,5,1,0,2026-01-08 20:18:59,2026-01-08 20:18:59),
(10,Pen,pen,used for writting,NULL,0,1,0,2026-01-09 07:04:52,2026-01-09 07:04:52),
(11,Scales,scales,,NULL,0,1,0,2026-01-09 17:53:11,2026-01-09 17:53:11);

/*Table structure for table `exams` */

DROP TABLE IF EXISTS `exams`;

CREATE TABLE `exams` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `exam_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `exam_type` enum('Lok Sewa','Engineering','Medical','Management','Entrance','Other') DEFAULT 'Other',
  `conducting_body` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `exam_date` date DEFAULT NULL,
  `application_deadline` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `exams` */

insert  into `exams`(`id`,`exam_name`,`slug`,`exam_type`,`conducting_body`,`description`,`exam_date`,`application_deadline`,`is_active`,`created_at`,`updated_at`) values 
(1,Lok Sewa Aayog,lok-sewa-aayog,Lok Sewa,Public Service Commission,NULL,NULL,NULL,1,2026-01-08 22:00:37,2026-01-08 22:00:37),
(2,Engineering Entrance,engineering-entrance,Engineering,IOE,NULL,NULL,NULL,1,2026-01-08 22:00:37,2026-01-08 22:00:37),
(3,Medical Entrance,medical-entrance,Medical,NMC,NULL,NULL,NULL,1,2026-01-08 22:00:37,2026-01-08 22:00:37),
(4,MBA Entrance,mba-entrance,Management,Tribhuvan University,NULL,NULL,NULL,1,2026-01-08 22:00:37,2026-01-08 22:00:37),
(5,Teacher Service Commission,tsc,Lok Sewa,Teacher Service Commission,NULL,NULL,NULL,1,2026-01-08 22:00:37,2026-01-08 22:00:37);

/*Table structure for table `hand_sale_items` */

DROP TABLE IF EXISTS `hand_sale_items`;

CREATE TABLE `hand_sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `rate` decimal(15,2) DEFAULT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`),
  CONSTRAINT `hand_sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `hand_sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `hand_sale_items` */

insert  into `hand_sale_items`(`id`,`sale_id`,`description`,`quantity`,`rate`,`amount`) values 
(7,6,subba tanka kc 1st,2.00,1699.00,3398.00);

/*Table structure for table `hand_sales` */

DROP TABLE IF EXISTS `hand_sales`;

CREATE TABLE `hand_sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bill_no` varchar(50) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `sale_date` date DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT NULL,
  `in_words` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `discount_percent` decimal(5,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `hand_sales` */

insert  into `hand_sales`(`id`,`bill_no`,`customer_name`,`customer_address`,`customer_phone`,`sale_date`,`total_amount`,`in_words`,`created_at`,`discount_percent`,`discount_amount`,`subtotal`) values 
(6,001,Bibek Singh,Birgunj-10, Ranighat,9811144402,2026-01-18,3058.20,,2026-01-18 08:57:09,10.00,339.80,3398.00);

/*Table structure for table `items` */

DROP TABLE IF EXISTS `items`;

CREATE TABLE `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_name` varchar(200) NOT NULL,
  `slug` varchar(200) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `publisher` varchar(100) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `min_stock_level` int(11) DEFAULT 5,
  `image_url` varchar(255) DEFAULT NULL,
  `image_gallery` text DEFAULT NULL,
  `weight` decimal(8,2) DEFAULT NULL,
  `dimensions` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `subcategory_id` (`subcategory_id`),
  KEY `supplier_id` (`supplier_id`),
  FULLTEXT KEY `search_idx` (`item_name`,`author`,`short_description`,`description`),
  CONSTRAINT `items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `items_ibfk_2` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `items_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `items` */

insert  into `items`(`id`,`item_name`,`slug`,`category_id`,`subcategory_id`,`supplier_id`,`author`,`publisher`,`company`,`brand`,`isbn`,`sku`,`description`,`short_description`,`price`,`discount_price`,`stock`,`min_stock_level`,`image_url`,`image_gallery`,`weight`,`dimensions`,`color`,`material`,`is_active`,`is_featured`,`meta_title`,`meta_description`,`views`,`created_at`,`updated_at`) values 
(28,Apsara pencil,NULL,2,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,The pencil is used to write the desired thoughts , ,notes ,,NULL,450.00,NULL,197,5,apsara_pencil.png,NULL,NULL,NULL,NULL,NULL,1,0,NULL,NULL,0,2026-01-09 17:51:22,2026-01-14 08:19:00),
(29,Natraj Pencil,NULL,3,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,this is natraj company\'s pencil used to write in papper,NULL,50.00,NULL,298,5,prod_69648943d0c28.jpg,NULL,NULL,NULL,NULL,NULL,1,0,NULL,NULL,0,2026-01-12 11:25:19,2026-01-16 18:04:35);

/*Table structure for table `order_items` */

DROP TABLE IF EXISTS `order_items`;

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `item_type` enum('item','book') DEFAULT 'item',
  `item_name` varchar(200) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `order_items` */

insert  into `order_items`(`id`,`order_id`,`item_id`,`item_type`,`item_name`,`sku`,`quantity`,`unit_price`,`total_price`,`created_at`) values 
(2,2,29,item,Natraj Pencil,I29-260114,1,50.00,50.00,2026-01-14 19:46:35),
(3,3,4,book,Nayab subba Safalta Ko sathi,B4-260117,1,1490.00,1490.00,2026-01-17 07:10:55);

/*Table structure for table `orders` */

DROP TABLE IF EXISTS `orders`;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `guest_email` varchar(100) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_name` varchar(100) DEFAULT NULL,
  `shipping_phone` varchar(20) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'cash',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `delivery_notes` text DEFAULT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','refunded') DEFAULT 'pending',
  `confirmed_at` datetime DEFAULT NULL,
  `shipped_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `shipping_address` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `orders` */

insert  into `orders`(`id`,`order_number`,`user_id`,`guest_email`,`subtotal`,`shipping_cost`,`total_amount`,`shipping_name`,`shipping_phone`,`payment_method`,`payment_status`,`delivery_notes`,`status`,`confirmed_at`,`shipped_at`,`delivered_at`,`cancelled_at`,`tracking_number`,`created_at`,`updated_at`,`shipping_address`) values 
(2,ORD-WA-20260114-0001,NULL,NULL,50.00,0.00,50.00,Nepal Cyber Firm,98250350412,cod,paid,Auto-created from WhatsApp ID: 10,cancelled,NULL,NULL,2026-01-14 20:31:28,2026-01-16 18:04:35,NULL,2026-01-14 19:46:35,2026-01-16 18:04:35,Nepal Cyber Firm Ward No. 13, Radhemai, Birgunj Metropolitan City Parsa District, Madhesh Province, Nepal Postal Code: 44300),
(3,ORD-WA-20260117-0003,NULL,NULL,1490.00,0.00,1490.00,WhatsApp Guest,Guest User,cod,pending,Auto-created from WhatsApp ID: 12,pending,NULL,NULL,NULL,NULL,NULL,2026-01-17 07:10:55,2026-01-17 07:10:55,WhatsApp Address);

/*Table structure for table `publishers` */

DROP TABLE IF EXISTS `publishers`;

CREATE TABLE `publishers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `publishers` */

insert  into `publishers`(`id`,`name`,`slug`,`contact_email`,`contact_phone`,`address`,`website`,`logo_url`,`is_active`,`created_at`,`updated_at`) values 
(13,Ashish Boook Suppliers Pvt. Ltd.,ashish-boook-suppliers-pvt-ltd-,ashishbookhouse@gmail.com,015148100,Bagbazar Kathmandu,,NULL,1,2026-01-16 13:25:35,2026-01-16 13:25:35),
(14,Cosmic Publications Pvt. Ltd .,cosmic-publications-pvt-ltd-,,9557613322,,,NULL,1,2026-01-16 13:28:38,2026-01-16 13:28:38),
(15,Aditya Books and Distributors,aditya-books-and-distributors,,015346216,Bagbazar, Kathmandu , Nepal,,NULL,1,2026-01-16 13:31:27,2026-01-16 13:31:27),
(16,Rudraskh Research And Publications Pvt. Ltd.,rudraskh-research-and-publications-pvt-ltd-,bagalesatish17@gmail.com,9851233784,Putalisadak , KTM,https://www.facebook.com/profile.php?id=100065728530131&sk=about,NULL,1,2026-01-16 13:35:21,2026-01-16 13:35:21),
(17,Delight Print,delight-print,,Dillibzazar , Kathmandu,,,NULL,1,2026-01-16 13:36:23,2026-01-16 13:36:23),
(18,J B Publications,j-b-publications,,,,,NULL,1,2026-01-16 13:38:26,2026-01-16 13:38:26),
(19,Inspire Publications Pvt  Ltd,inspire-publications-pvt-ltd,publicationsinspire019@gmail.com,9840053629,New Plaza , Putalisadak , Kathmand,,NULL,1,2026-01-16 13:40:18,2026-01-16 13:40:18),
(20,Bidha Bikash Publications Pvt. Ltd.,bidha-bikash-publications-pvt-ltd-,,,Kanlki , Kathmandu,,NULL,1,2026-01-16 13:41:17,2026-01-17 19:50:26),
(21,Dream Publication House Pvt. Ltd,dream-publication-house-pvt-ltd,,5901080,Amanagar , Kathmandu,,NULL,1,2026-01-16 14:54:56,2026-01-16 14:54:56),
(22,GoodWill Prakshak,goodwill-prakshak,publication.goodwill@gmail.com,98023238816,Kalanki KTM,https://goodwillpublication.com.np/,NULL,1,2026-01-16 14:56:34,2026-01-16 14:56:34),
(23,Aksharank Publication Pvt. Ltd.,aksharank-publication-pvt-ltd-,,9860870015,,,NULL,1,2026-01-16 14:57:33,2026-01-16 14:57:33),
(24,New Horizon Publishers and Distributors Pvt. Ltd .,new-horizon-publishers-and-distributors-pvt-ltd-,newhorizonpublication@yahoo.com,015902485,KTM,https://share.google/XHO6YS8m0rFKoqaOI,NULL,1,2026-01-16 15:00:19,2026-01-16 15:00:19),
(26,asmita books publisher and distributer (p) LTD,asmita-books-publisher-and-distributer-p-ltd,,,,,NULL,1,2026-01-17 11:50:09,2026-01-17 11:50:09),
(27,Excellence Publications Pvt. Ltd.,excellence-publications-pvt-ltd-,,,,,NULL,1,2026-01-17 15:35:34,2026-01-17 15:35:34),
(28,Union Education,union-education,,,,,NULL,1,2026-01-17 19:08:05,2026-01-17 19:08:05),
(29,Paravi Publications,paravi-publications,,,,,NULL,1,2026-01-17 19:18:40,2026-01-17 19:18:40),
(30,Heritage Publication,heritage-publication,heritageprakashan@gmail.com,5329770,KTM,https://heritagebooks.com.np/,NULL,1,2026-01-17 19:32:55,2026-01-17 19:32:55);

/*Table structure for table `purchase_book` */

DROP TABLE IF EXISTS `purchase_book`;

CREATE TABLE `purchase_book` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_date` date NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `supplier_name` varchar(255) DEFAULT NULL,
  `supplier_pan` varchar(20) DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `supplier_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_book_ibfk_1` (`supplier_id`),
  CONSTRAINT `purchase_book_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `purchase_book` */

/*Table structure for table `purchase_items` */

DROP TABLE IF EXISTS `purchase_items`;

CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `purchase_id` (`purchase_id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `purchase_items` */

/*Table structure for table `purchases` */

DROP TABLE IF EXISTS `purchases`;

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_number` varchar(50) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','partial') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `purchased_at` datetime DEFAULT current_timestamp(),
  `nepali_date` varchar(20) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_number` (`purchase_number`),
  KEY `supplier_id` (`supplier_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `purchases` */

/*Table structure for table `reviews` */

DROP TABLE IF EXISTS `reviews`;

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `title` varchar(200) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `reviews` */

/*Table structure for table `sale_items` */

DROP TABLE IF EXISTS `sale_items`;

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` enum('item','book') DEFAULT 'item',
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sale_items` */

/*Table structure for table `sales` */

DROP TABLE IF EXISTS `sales`;

CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_number` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(100) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','esewa','khalti','fonepay','card','cod') DEFAULT 'cash',
  `payment_status` enum('paid','pending') DEFAULT 'paid',
  `notes` text DEFAULT NULL,
  `sold_at` timestamp NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sale_number` (`sale_number`),
  KEY `user_id` (`user_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sales` */

/*Table structure for table `sales_book` */

DROP TABLE IF EXISTS `sales_book`;

CREATE TABLE `sales_book` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_date` date NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_pan` varchar(20) DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `sales_book_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sales_book` */

/*Table structure for table `stock_logs` */

DROP TABLE IF EXISTS `stock_logs`;

CREATE TABLE `stock_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) NOT NULL,
  `type` enum('in','out','adjustment') NOT NULL,
  `quantity` int(11) NOT NULL,
  `previous_stock` int(11) NOT NULL,
  `new_stock` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `stock_logs_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `stock_logs` */

insert  into `stock_logs`(`id`,`item_id`,`type`,`quantity`,`previous_stock`,`new_stock`,`reason`,`reference_type`,`reference_id`,`created_by`,`created_at`) values 
(10,28,in,99,99,198,Initial stock,NULL,NULL,NULL,2026-01-09 17:51:22),
(11,29,in,150,150,300,Initial stock,NULL,NULL,NULL,2026-01-12 11:25:19),
(12,28,out,1,198,197,Sale #SAL-20260114-0001: Apsara pencil,sale,4,1,2026-01-14 08:19:00),
(13,29,out,1,300,299,Order #ORD-WA-20260114-0001,NULL,NULL,1,2026-01-14 19:46:35),
(14,29,in,1,299,300,Order cancelled - Stock restored,NULL,NULL,NULL,2026-01-14 20:22:20),
(15,29,in,1,300,301,Order cancelled - Stock restored,NULL,NULL,NULL,2026-01-14 20:22:24),
(16,29,in,1,296,297,Order cancelled - Stock restored,NULL,NULL,NULL,2026-01-16 18:04:31),
(17,29,in,1,297,298,Order cancelled - Stock restored,NULL,NULL,NULL,2026-01-16 18:04:35);

/*Table structure for table `subcategories` */

DROP TABLE IF EXISTS `subcategories`;

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `subcategory_name` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `subcategories` */

insert  into `subcategories`(`id`,`category_id`,`subcategory_name`,`slug`,`description`,`image_url`,`sort_order`,`is_active`,`is_featured`,`created_at`,`updated_at`) values 
(4,2,Pens & Pencils,pens-pencils,Writing instruments,NULL,1,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(5,2,Erasers & Sharpeners,erasers-sharpeners,Erasers and sharpeners,NULL,2,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(6,3,Files & Folders,files-folders,Document organization,NULL,1,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(7,3,Staplers & Pins,staplers-pins,Binding supplies,NULL,2,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(8,4,Notebooks,notebooks,Various sized notebooks,NULL,1,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(9,4,Diaries,diaries,Daily planners and journals,NULL,2,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(10,5,Paints,paints,Watercolors and acrylics,NULL,1,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03),
(11,5,Brushes,brushes,Painting brushes,NULL,2,1,0,2026-01-08 20:19:03,2026-01-08 20:19:03);

/*Table structure for table `suppliers` */

DROP TABLE IF EXISTS `suppliers`;

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `pan_number` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `suppliers` */

/*Table structure for table `system_settings` */

DROP TABLE IF EXISTS `system_settings`;

CREATE TABLE `system_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `system_settings` */

insert  into `system_settings`(`setting_key`,`setting_value`,`updated_at`) values 
(local_notifications_enabled,0,2026-01-15 19:25:29),
(onesignal_api_key,NULL,2026-01-15 19:25:29),
(onesignal_app_id,NULL,2026-01-15 19:25:29),
(push_enabled,0,2026-01-13 23:21:51),
(shop_name,हाम्रो पुस्तक पसल,2026-01-15 19:25:29),
(shop_pan,617376679,2026-01-15 19:25:29);

/*Table structure for table `template_history` */

DROP TABLE IF EXISTS `template_history`;

CREATE TABLE `template_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `template_number` int(11) NOT NULL,
  `book_title` varchar(255) DEFAULT NULL,
  `book_author` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `language` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_template` (`user_id`,`template_number`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `template_history` */

insert  into `template_history`(`id`,`user_id`,`template_number`,`book_title`,`book_author`,`category`,`language`,`created_at`) values 
(1,1,1,NEA fifth level,Bodhi,,mixed,2026-01-17 10:47:35),
(2,1,2,ddsffv,,,mixed,2026-01-17 10:47:52),
(3,1,3,Nea  fifth lebel,Tank K.C,,mixed,2026-01-17 11:02:31),
(4,1,4,Fundament of Marketing,Sandip karna,,mixed,2026-01-17 11:55:46),
(5,1,5,Business Statistics (BBS firsr year),Pralhada baidar,,mixed,2026-01-17 11:55:55),
(6,1,1,Financial Accounting and analysis,Shree ratna shakya,,mixed,2026-01-17 11:57:43),
(7,1,2,Taxation in Nepal,Eshwari Prasad And GiriPrasad Koirala,,mixed,2026-01-17 11:57:59),
(8,1,3,Microeconomics for business (first year),laxmi khanal,,mixed,2026-01-17 11:59:34),
(9,1,4,Principle of management,Ganesh K.Karki,,mixed,2026-01-17 12:01:02),
(10,1,5,Business Law,T sharma,,mixed,2026-01-17 12:02:11),
(11,1,1,Business English,Gyanab Raj Gautam,,mixed,2026-01-17 12:02:16),
(12,1,2,व्यवस्थापन को सिद्धान्त,tricholan sharam,,mixed,2026-01-17 12:04:46),
(13,1,3,Foundations of financial system in Nepal  नेपालमा वित्तीय प्रणालीको आधारशिला,T sharma,,mixed,2026-01-17 12:04:51),
(14,1,4,Microeconomics for business,laxmi khanal,,mixed,2026-01-17 12:06:57),
(15,1,5,वित्तीय लेखा र विश्लेषण,Shree ratna shakya,,mixed,2026-01-17 12:08:29),
(16,1,1,Fundamentals of Marketing बजार शास्त्र को आधारभूत कुराहरु,T sharma,,mixed,2026-01-17 12:09:05),
(17,1,2,व्यापार तथ्याङ्क,Pralhada baidar, T.sharma,,mixed,2026-01-17 12:10:31),
(18,1,3,Business Enviroment and strategic Management,D Bhandari,,mixed,2026-01-17 12:10:58),
(19,1,4,OLD is GOLD,ASMITA PUBLICATOION,,mixed,2026-01-17 12:11:49),
(20,1,5,Old is Gold,Asmita,,mixed,2026-01-17 12:21:28),
(21,1,1,Busines Law,Y Pandey,,mixed,2026-01-17 12:23:08),
(22,1,2,Taxation in Nepal,Ishwari P.Bhattarai & Girija P. Koirala,,mixed,2026-01-17 12:26:44),
(23,1,3,Foundations of Financial System in Nepal,T sharma,,mixed,2026-01-17 12:28:30),
(24,1,4,Business Enviroment and Strategic management,D Bhandari,,mixed,2026-01-17 12:30:15),
(25,1,5,Entrepreneurship,H.B singh,,mixed,2026-01-17 12:49:28),
(26,1,1,Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू,T sharma,,mixed,2026-01-17 12:50:26),
(27,1,2,Business Research Methods,B.Acharya,,mixed,2026-01-17 12:51:52),
(28,1,3,Business Research Methods,B.Acharya,,mixed,2026-01-17 12:52:37),
(29,1,4,Management of financial Institutions,T sharma,,mixed,2026-01-17 12:54:01),
(30,1,5,Entrepreneurships,HB singh,,mixed,2026-01-17 12:56:00),
(31,1,1,Management of financial institute,Sharad Adhikari and T.Sharma,,mixed,2026-01-17 12:59:44),
(32,1,2,Fundamental of INVESTMENT,Prakash Aryal and T.sharma,,mixed,2026-01-17 13:01:12),
(33,1,3,Commercial bank management,Bhola Nepal,,mixed,2026-01-17 13:02:46),
(34,1,4,business research methods  व्यापार अनुसन्धान विधिहरू,T sharma,,mixed,2026-01-17 13:05:42),
(35,1,5,Fundamentals of Services Marketing,Anand Ghimere,,mixed,2026-01-17 13:07:17),
(36,1,1,Fundamental of corporate finance,Prakash Aryal and T.sharma,,mixed,2026-01-17 13:08:52),
(37,1,2,Fundamentals of Advertising वि,,,mixed,2026-01-17 13:10:41),
(38,1,3,Accounting for business,Sushil dahal,,mixed,2026-01-17 13:13:07),
(39,1,4,Advance financial accounting,Shree ratna shakya,,mixed,2026-01-17 13:15:13),
(40,1,5,Fundamentals of Selling बिक्रयका अाधारभूत सिधान्त,Anand Prasad  Ghimere,,mixed,2026-01-17 13:15:33),
(41,1,1,Fundamentals of adversting,Ananda ghimire,,mixed,2026-01-17 13:16:45),
(42,1,2,Fundamentals of Investment,Prakash aryal and T sharma,,mixed,2026-01-17 13:19:30),
(43,1,3,Koshi Pradesh Pravidhik saha,Mirta Prasad Ghimire,,mixed,2026-01-17 13:41:43),
(44,1,4,Koshi Pradhesh 5 level,Devraj luitel,,mixed,2026-01-17 13:44:47),
(45,1,5,sikasha sewa prabidhik sahayak (second paper),rukesh chaulagai,,mixed,2026-01-17 13:47:02),
(46,1,1,Officer's Guru First Ashish Books,Gayenshwar Bhattarai , Chiran Kiorala , Naresh Joshi,,mixed,2026-01-17 15:30:54),
(47,1,2,शाखा  अधिकृत प्रशनाेतर,Excellence,,mixed,2026-01-17 15:37:17),
(48,1,3,शाखा अधिकृत प्रथम चरण,Mitra Prsad Ghimere , Kailash Thkal,,mixed,2026-01-17 15:39:18),
(49,1,4,Administrative Aptitude test  प्रशासनिक अभिरूची परीक्षणा,Chiran Koirala, Naresh Koirala , Kumar P. Bhattarai,,mixed,2026-01-17 15:42:13),
(50,1,5,प्रशासनिक अभिरूची परीक्षण,Tul Khadhka,,mixed,2026-01-17 15:44:30),
(51,1,1,Administrative  Aptitude Test प्रशासनिक अभिरूची परीक्षणा,Tank K.C,,mixed,2026-01-17 15:47:18),
(52,1,2,शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण,Rajendra Rawat,,mixed,2026-01-17 15:51:39),
(53,1,3,शाखा अधिकृत प्रशासनिक अभिरूचि परिक्षण नमुना प्रशनाेतर Section officer,Madan Khadka , Rajiv Niraula . Samundra Bahadur Dhami,,mixed,2026-01-17 15:54:53),
(54,1,4,kharidar furst papper,Tank K.C,,mixed,2026-01-17 16:06:22),
(55,1,5,शाखा अधिकृत प्रशनाेतर,Mitra Prsad Ghimere , Kailash Thakal , Naresh timilsina,,mixed,2026-01-17 18:58:38),
(56,1,1,शिक्षक सेवा अायाेग माध्यमिक तह Teachers Service Commission Secondary Level,Tank K.C Kirshna Subedi,,mixed,2026-01-17 19:02:52),
(57,1,2,माध्यमिक तह प्रथम पत्र Secondary Level First Paper,PadamRaj Acharya , Mitra Prasad Ghimere  kailash Thakal,,mixed,2026-01-17 19:07:21),
(58,1,3,माध्यमिक तह प्रथम पत्र Secondary Level First Papper Union education,Union Education,,mixed,2026-01-17 19:10:23),
(59,1,4,माध्यमिक तह शिक्षक सेवा Secondary Level teacher Service Commision,Arun Timilsina Kumar Prasad , Timilsina  , Rukesh chaugai,,mixed,2026-01-17 19:15:02),
(60,1,5,माध्यमिक तह शिक्षक Secondary Level teacher,Govind Prasad Puadel ., Rishikumar Khanal , Prem Bahadur Bduwal,,mixed,2026-01-17 19:18:02),
(61,1,1,माध्यमिक तह शिक्षक Secondary Level Teacher,Dr Toyanath Adhikari Garima B.C , Dipendra Pandey ,Shankar Paudel,,mixed,2026-01-17 19:20:51),
(62,1,2,माध्यमिक तह शिक्षक Secondary Level Teacher,Kuber Adhikari , Sitaram Khadka Hom, Ramchandra khadka,,mixed,2026-01-17 19:37:48),
(63,1,3,प्राविधिक साहायक Second papper,Rakesh Chaugai,,mixed,2026-01-17 22:35:40),
(64,1,4,Koshi Pradhesh Fifth level Second Papper,Devraj luitel,,mixed,2026-01-17 22:39:07),
(65,1,5,शिक्षा सेवा प्रााविधिक सहायक First Papper and Second Papper,Rukesh chaulagai,,mixed,2026-01-17 22:42:06);

/*Table structure for table `template_tracker` */

DROP TABLE IF EXISTS `template_tracker`;

CREATE TABLE `template_tracker` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `current_template` int(11) DEFAULT 1,
  `total_uses` int(11) DEFAULT 0,
  `last_used` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_last_used` (`last_used`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `template_tracker` */

insert  into `template_tracker`(`id`,`user_id`,`current_template`,`total_uses`,`last_used`,`created_at`) values 
(1,1,1,65,2026-01-17 22:42:06,2026-01-17 10:47:35);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`phone`,`password`,`address`,`role`,`is_active`,`created_at`,`updated_at`,`profile_image`,`phone_number`) values 
(1,Admin User,admin@hamro.com,9800000000,$2y$12$X9Z1OqblNgpPDb0h4LeU0.UHwMvYhxrG8WHdMRw992m787OM4CECK,Birgunj, Nepal,admin,1,2026-01-08 20:10:54,2026-01-09 00:17:05,NULL,),
(19,Devbarat Ji,exceler@gmail.com,9816247609,$2y$12$wMTgSQO9Oe0vRLw30VeZNenjn32npIuCAsQ1gsYKzBF.uK/kkuVJ6,Birgunj,user,1,2026-01-17 07:47:27,2026-01-17 07:47:57,uploads/profile/user_19_1768615377.png,9816247609);

/*Table structure for table `whatsapp_messages` */

DROP TABLE IF EXISTS `whatsapp_messages`;

CREATE TABLE `whatsapp_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_number` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('new','viewed','processed') DEFAULT 'new',
  `product_id` int(11) DEFAULT NULL,
  `product_type` varchar(20) DEFAULT 'item',
  `product_title` varchar(255) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `user_note` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `whatsapp_messages` */

insert  into `whatsapp_messages`(`id`,`sender_number`,`message`,`created_at`,`status`,`product_id`,`product_type`,`product_title`,`product_price`,`product_image`,`user_note`) values 
(12,Guest User,Hello! I'm interested in purchasing:

? Product: Nyab Shubba Safalta Ko sathi
? Price: NPR 1,490.00
? Quantity: 1
?️ Category: General Knowledge
? Product ID: 4
? Image: http://localhost/assets/images/books/book_6969f0a31c330.jpeg

Please confirm availability and delivery details.,2026-01-16 13:49:15,processed,4,book,0,1490.00,assets/images/books/book_6969f0a31c330.jpeg,NULL),
(15,Sudip raj pathak (9816247609),Hello! I'm interested in purchasing:

? Product: NEA Fifth level Vidha Vikash
? Price: NPR 1,095.00
? Quantity: 1
?️ Category: General Knowledge
? Product ID: 16
? Image: http://localhost/assets/images/books/book_696a07389670f.jpeg

Please confirm availability and delivery details.,2026-01-17 07:30:10,new,16,book,0,1095.00,assets/images/books/book_696a07389670f.jpeg,NULL),
(16,Devbarat Ji (9816247609),Hello! I'm interested in purchasing:

? Product: Microeconomics for business (first year)
? Price: NPR 335.00
? Quantity: 1
?️ Category: BBS Books 
? Product ID: 24
? Image: http://localhost/assets/images/books/book_696b2d9b19091.jpeg

Please confirm availability and delivery details.,2026-01-17 20:29:18,new,24,book,0,335.00,assets/images/books/book_696b2d9b19091.jpeg,NULL),
(17,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू
? Price: NPR 265.00
? Quantity: 1
?️ Category: Fourth Year
? Product ID: 42
? Image: http://localhost/assets/images/books/book_696b34c6c7b1d.jpeg

Please confirm availability and delivery details.,2026-01-17 20:42:20,new,42,book,0,265.00,assets/images/books/book_696b34c6c7b1d.jpeg,NULL),
(18,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू
? Price: NPR 265.00
? Quantity: 1
?️ Category: Fourth Year
? Product ID: 42
? Image: http://localhost/assets/images/books/book_696b34c6c7b1d.jpeg

Please confirm availability and delivery details.,2026-01-17 20:43:28,new,42,book,0,265.00,assets/images/books/book_696b34c6c7b1d.jpeg,NULL),
(19,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू
? Price: NPR 265.00
? Quantity: 1
?️ Category: Fourth Year
? Product ID: 42
? Image: http://localhost/assets/images/books/book_696b34c6c7b1d.jpeg

Please confirm availability and delivery details.,2026-01-17 20:43:48,new,42,book,0,265.00,assets/images/books/book_696b34c6c7b1d.jpeg,NULL),
(20,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू
? Price: NPR 265.00
? Quantity: 1
?️ Category: Fourth Year
? Product ID: 42
? Image: http://localhost/assets/images/books/book_696b34c6c7b1d.jpeg

Please confirm availability and delivery details.,2026-01-17 20:51:00,new,42,book,0,265.00,assets/images/books/book_696b34c6c7b1d.jpeg,NULL),
(21,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Fundamentals of Corporate finance कर्पोरेट वित्तको आधारभूत कुराहरू
? Price: NPR 265.00
? Quantity: 1
?️ Category: Fourth Year
? Product ID: 42
? Image: http://localhost/assets/images/books/book_696b34c6c7b1d.jpeg

Please confirm availability and delivery details.,2026-01-17 20:51:57,new,42,book,0,265.00,assets/images/books/book_696b34c6c7b1d.jpeg,NULL),
(22,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Taxation in Nepal
? Price: NPR 365.00
? Quantity: 1
?️ Category: BBS Books 
? Product ID: 23
? Image: http://localhost/assets/images/books/book_696b287ce7b0f.jpeg

Please confirm availability and delivery details.,2026-01-17 20:52:07,new,23,book,0,365.00,assets/images/books/book_696b287ce7b0f.jpeg,NULL),
(23,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: Taxation in Nepal
? Price: NPR 365.00
? Quantity: 1
?️ Category: BBS Books 
? Product ID: 23
? Image: http://localhost/assets/images/books/book_696b287ce7b0f.jpeg

Please confirm availability and delivery details.,2026-01-17 20:52:16,new,23,book,0,365.00,assets/images/books/book_696b287ce7b0f.jpeg,NULL),
(24,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: माध्यमिक तह शिक्षक Secondary Level Teacher
? Price: NPR 1,795.00
? Quantity: 1
?️ Category: Secondary Level
? Product ID: 77
? Image: http://localhost/assets/images/books/book_696b944082083.jpeg

Please confirm availability and delivery details.,2026-01-17 20:52:31,new,77,book,0,1795.00,assets/images/books/book_696b944082083.jpeg,NULL),
(25,Devbarat Ji (9816247609),Hello! I'm interested in purchasing:

? Product: Fundament of Marketing
? Price: NPR 295.00
? Quantity: 1
?️ Category: BBS Books 
? Product ID: 21
? Image: http://localhost/assets/images/books/book_696b27fb26095.jpeg

Please confirm availability and delivery details.,2026-01-17 20:55:14,new,21,book,0,295.00,assets/images/books/book_696b27fb26095.jpeg,NULL),
(26,Admin User (9800000000),Hello! I'm interested in purchasing:

? Product: शिक्षक सेवा अायाेग माध्यमिक तह Teachers Service Commission Secondary Level
? Price: NPR 1,799.00
? Quantity: 1
?️ Category: Secondary Level
? Product ID: 71
? Image: http://localhost/assets/images/books/book_696b8c01aad18.jpeg

Please confirm availability and delivery details.,2026-01-17 20:58:59,new,71,book,0,1799.00,assets/images/books/book_696b8c01aad18.jpeg,NULL);

/*Table structure for table `wishlist` */

DROP TABLE IF EXISTS `wishlist`;

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` enum('item','book') DEFAULT 'item',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_item` (`user_id`,`item_id`),
  UNIQUE KEY `unique_user_item_type` (`user_id`,`item_id`,`item_type`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `wishlist` */

insert  into `wishlist`(`id`,`user_id`,`item_id`,`item_type`,`created_at`) values 
(1,19,14,item,2026-01-17 07:47:33);

/*Table structure for table `vw_daily_sales` */

DROP TABLE IF EXISTS `vw_daily_sales`;

/*!50001 DROP VIEW IF EXISTS `vw_daily_sales` */;
/*!50001 DROP TABLE IF EXISTS `vw_daily_sales` */;

/*!50001 CREATE TABLE  `vw_daily_sales`(
 `sale_date` date ,
 `total_sales` bigint(21) ,
 `total_revenue` decimal(32,2) 
)*/;

/*Table structure for table `vw_monthly_purchases` */

DROP TABLE IF EXISTS `vw_monthly_purchases`;

/*!50001 DROP VIEW IF EXISTS `vw_monthly_purchases` */;
/*!50001 DROP TABLE IF EXISTS `vw_monthly_purchases` */;

/*!50001 CREATE TABLE  `vw_monthly_purchases`(
 `purchase_month` varchar(7) ,
 `total_purchase` decimal(32,2) ,
 `total_purchase_orders` bigint(21) 
)*/;

/*View structure for view vw_daily_sales */

/*!50001 DROP TABLE IF EXISTS `vw_daily_sales` */;
/*!50001 DROP VIEW IF EXISTS `vw_daily_sales` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_daily_sales` AS select cast(`sales`.`sold_at` as date) AS `sale_date`,count(`sales`.`id`) AS `total_sales`,sum(`sales`.`total_amount`) AS `total_revenue` from `sales` group by cast(`sales`.`sold_at` as date) */;

/*View structure for view vw_monthly_purchases */

/*!50001 DROP TABLE IF EXISTS `vw_monthly_purchases` */;
/*!50001 DROP VIEW IF EXISTS `vw_monthly_purchases` */;

/*!50001 CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_monthly_purchases` AS select date_format(`purchases`.`purchased_at`,'%Y-%m') AS `purchase_month`,sum(`purchases`.`total_amount`) AS `total_purchase`,count(`purchases`.`id`) AS `total_purchase_orders` from `purchases` group by date_format(`purchases`.`purchased_at`,'%Y-%m') */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
