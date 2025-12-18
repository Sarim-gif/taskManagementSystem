/*
SQLyog Community v13.1.6 (64 bit)
MySQL - 5.7.33 : Database - tms
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`tms` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `tms`;

/*Table structure for table `tasks` */

DROP TABLE IF EXISTS `tasks`;

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8;

/*Data for the table `tasks` */

insert  into `tasks`(`id`,`user_id`,`title`,`description`,`status`,`priority`,`due_date`,`created_at`) values 
(1,1,'Login Page Features','Login page must contain Email and password fields. Create session on success.','completed','high','2025-12-18','2025-12-18 03:14:07'),
(2,1,'Dashboard Module','Show all tasks for logged-in user on main dashboard screen. Title, Status, Priority, Due Date. Color-code priorities (red/yellow/green). Add, Edit, Delete buttons. Search by title. Filter by status','in_progress','medium','2025-12-18','2025-12-18 03:14:07'),
(4,1,'Task Form','Add these fields: Title, Description, Status, Priority, Due Date and do some simple validation','pending','low','2025-12-18','2025-12-18 03:32:38'),
(7,1,'Search Filter','Create a search filter by task title and task status.','in_progress','medium','2025-12-22','2025-12-18 16:17:00'),
(8,1,'Review Project','Review the complete instructions and follow all the steps carefully.','in_progress','high','2025-12-18','2025-12-18 17:28:00'),
(9,1,'Count Filter Results','Show search results count in the heading.','completed','low','2025-12-25','2025-12-19 02:05:58'),
(10,2,'Design Two Tables','Create two tables: Users and Tasks','pending','high','2025-12-23','2025-12-19 02:37:04'),
(11,2,'Update Documentation','Create a Readme.md file and write all the steps in it.','in_progress','medium','2025-12-26','2025-12-19 02:39:06'),
(12,2,'Setup Development Environment','Configure CI3 at your local environment.','pending','low','2025-12-15','2025-12-19 02:40:49'),
(13,2,'Commit & Push','Commit and push the complete project to github and share repo URL link to HR Adeel Mirza.','completed','high','2025-12-19','2025-12-19 02:43:27');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

/*Data for the table `users` */

insert  into `users`(`id`,`email`,`password`,`created_at`) values 
(1,'admin@tms.com','$2y$10$1zXLRQxH.mUeLFioogyXjuDfQYJ2ndmTNWWxDQLVdb.TR.YNP.BIW','2025-12-18 00:43:39'),
(2,'user@tms.com','$2y$10$1zXLRQxH.mUeLFioogyXjuDfQYJ2ndmTNWWxDQLVdb.TR.YNP.BIW','2025-12-18 00:43:39');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
