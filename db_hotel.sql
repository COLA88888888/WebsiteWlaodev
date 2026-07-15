-- WLaoDev Database Dump
-- Generated on 2026-07-14 11:56:52
-- Database: db_hotel

SET FOREIGN_KEY_CHECKS=0;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fname` varchar(100) DEFAULT NULL,
  `lname` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'ພະນັກງານ',
  `permissions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_img` varchar(255) DEFAULT 'default_avatar.png',
  `phone` varchar(20) DEFAULT '',
  `email` varchar(100) DEFAULT '',
  `address` text DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Dumping data for table `users`
INSERT INTO `users` (`user_id`, `username`, `password`, `fname`, `lname`, `status`, `permissions`, `created_at`, `profile_img`, `phone`, `email`, `address`) VALUES ('1', 'admin', '$2y$10$oC1CdN9euVUCxv3izG.t1.x7I7wCO2Hhl00ynsduXSuTDLtIMTELG', 'Cola', 'Synontha', 'ຜູ້ບໍລິຫານ', '[]', '2026-04-29 10:00:04', 'user_1778459650.png', '02077354334', 'admin@gmail.com', 'ໂພນໝີ ວຽງຄຳ ວຽງຈັນ');
INSERT INTO `users` (`user_id`, `username`, `password`, `fname`, `lname`, `status`, `permissions`, `created_at`, `profile_img`, `phone`, `email`, `address`) VALUES ('2', 'khola', '$2y$10$gtNJ6tYOpza6v/aJ12Kn3.bhfDx1AaKizRhS8NK1jMDWUPkKxbjW2', 'khola', 'synontha', 'ພະນັກງານ', '[\"bookings\",\"walkin\",\"checkout\",\"room_service\",\"pos\",\"stock\",\"rooms\",\"report\"]', '2026-04-29 10:36:47', 'user_1778459624.png', '020 99999999', 'khola@gmail.com', 'Vientiane Capital');

-- --------------------------------------------------------
-- Table structure for table `site_news`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `site_news`;
CREATE TABLE `site_news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_la` varchar(255) NOT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `title_cn` varchar(255) DEFAULT NULL,
  `content_la` text NOT NULL,
  `content_en` text DEFAULT NULL,
  `content_cn` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Dumping data for table `site_news`
INSERT INTO `site_news` (`id`, `title_la`, `title_en`, `title_cn`, `content_la`, `content_en`, `content_cn`, `image`, `created_at`) VALUES ('1', 'ພັດທະນາລະບົບ pos', '', '', 'ສະດວກສະບາຍ ເຂົ້າໃນການຂາຍ ເເລະ ຄິດໄລ່ເງິນອັດຕະໂນມັດ ອອກໃບບິນ ສະຫຼຸບລາຍຮັບ-ລາຍຈ່າຍ', '', '', 'news_1784022634_8143.png', '2026-07-14 16:50:34');

-- --------------------------------------------------------
-- Table structure for table `site_gallery`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `site_gallery`;
CREATE TABLE `site_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_la` varchar(255) NOT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `title_cn` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_visitors`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `site_visitors`;
CREATE TABLE `site_visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `visit_date` date NOT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_visitor` (`ip_address`,`visit_date`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Dumping data for table `site_visitors`
INSERT INTO `site_visitors` (`id`, `ip_address`, `visit_date`, `user_agent`, `created_at`) VALUES ('1', '::1', '2026-07-14', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-07-14 16:43:35');

-- --------------------------------------------------------
-- Table structure for table `contact_messages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(50) DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_clients`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `site_clients`;
CREATE TABLE `site_clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Dumping data for table `site_clients`
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('1', 'MYKITCHEN', 'mykitchen.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('2', 'ສາງເບຍຊົມວິວສຸກລີຊ່າ', 'somview.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('3', 'ຮ้านอาหารแฟนบอล', 'fanban.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('4', 'ຮ້ານ ປິ້ງເປັດສາວອອບ', 'pingped.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('5', 'I AM FRUIT', 'iamfruit.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('6', 'THE HMONG MUSIC', 'hmongmusic.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('7', 'POKER RESTAURANT&BAR', 'poker.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('8', 'W-BAR', 'wbar.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('9', 'THIRD WAVE CAFE', 'thirdwave.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('10', 'CATWALKCAFE', 'catwalk.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('11', 'ຮ້ານ ທ. ສີທາ & ມ. ອິດຄຳ', 'sitha.png', '2026-07-14 16:53:36');
INSERT INTO `site_clients` (`id`, `name`, `logo`, `created_at`) VALUES ('12', 'ເຄັກໃຕ້ຫວັນ BASTBAKE', 'bastbake.png', '2026-07-14 16:53:36');

-- --------------------------------------------------------
-- Table structure for table `settings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Dumping data for table `settings`
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('24', 'hotel_name', 'ລະບົບໂຮງແຮມຫຼູຫຼາ');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('25', 'hotel_phone', '020 12345678');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('26', 'hotel_address', 'ບ້ານ ໂນນສະຫວ່າງ ເມືອງ ວຽງຄຳ ແຂວງ ວຽງຈັນ');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('27', 'hotel_logo', 'logo_1779081881.png');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('28', 'hotel_qr', 'qr_1779081932.jpeg');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('42', 'package_name', 'ເພັກເກັດເລີ່ມຕົ້ນ (Standard Package)');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('43', 'package_expires', '2026-05-25');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('44', 'receipt_footer', 'ຂໍຂອບໃຈທີ່ໃຊ້ບໍລິການ!');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('45', 'tax_percent', '5');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES ('46', 'hotel_type', 'Guest House');

-- --------------------------------------------------------
-- Table structure for table `system_logs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `system_logs`;
CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=184 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Dumping data for table `system_logs`
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('1', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-18 11:54:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('2', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-18 11:55:05');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('3', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:03:54');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('4', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:05:25');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('5', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:14:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('6', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:15:34');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('7', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:20:43');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('8', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:24:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('9', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:25:12');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('10', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 12:25:32');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('11', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ເບຍໄຮນິເກັນ, ຈຳນວນ: 100 ແກ້ວ', '::1', '2026-05-18 12:34:03');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('12', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ເບຍລາວ, ຈຳນວນ: 100 ແກັດ', '::1', '2026-05-18 12:35:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('13', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ເບຍລາວ, ຈຳນວນ: 100 ປ໋ອງນ້ອຍ', '::1', '2026-05-18 12:37:08');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('14', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ເບຍລາວ, ຈຳນວນ: 100 ເເພັກ', '::1', '2026-05-18 12:38:45');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('15', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ປານຶ້ງໝາກນາວ, ຈຳນວນ: 20 ຈານ', '::1', '2026-05-18 12:40:26');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('16', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ປີ້ງໄກ່, ຈຳນວນ: 50 ຊຸດ', '::1', '2026-05-18 12:42:25');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('17', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-18 13:54:53');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('18', '1', 'ເພີ່ມປະເພດຫ້ອງໃໝ່', 'ປະເພດຫ້ອງ: ຫ້ອງຕ່ຽງດ່ຽວ (LHH001)', '::1', '2026-05-18 14:00:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('19', '1', 'ເພີ່ມປະເພດຫ້ອງໃໝ່', 'ປະເພດຫ້ອງ: ຕຽງຄູ່ (HN002)', '::1', '2026-05-18 14:01:43');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('20', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ຕຽງດ່ຽວ (LHH001)', '::1', '2026-05-18 14:01:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('21', '1', 'ເພີ່ມປະເພດຫ້ອງໃໝ່', 'ປະເພດຫ້ອງ: ທຳມະດາ (HN003)', '::1', '2026-05-18 14:02:36');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('22', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ຕຽງຄູ່ (LHN002)', '::1', '2026-05-18 14:03:30');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('23', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ທຳມະດາ (LHN003)', '::1', '2026-05-18 14:03:37');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('24', '1', 'ເພີ່ມປະເພດຫ້ອງໃໝ່', 'ປະເພດຫ້ອງ: VIP (LHH004)', '::1', '2026-05-18 14:04:04');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('25', '1', 'ເພີ່ມຫ້ອງໃໝ່', 'ເລກຫ້ອງ: A001, ປະເພດ: ຕຽງດ່ຽວ', '::1', '2026-05-18 14:05:51');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('26', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ຫ້ອງຄອບຄົວ (LHH001)', '::1', '2026-05-18 14:10:56');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('27', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ວີໄອພີ (LHH002)', '::1', '2026-05-18 14:11:06');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('28', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ທຳມະດາ (HN003)', '::1', '2026-05-18 14:11:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('29', '1', 'ເພີ່ມຫ້ອງໃໝ່', 'ເລກຫ້ອງ: F-302, ປະເພດ: ຫ້ອງຄອບຄົວ', '::1', '2026-05-18 14:14:47');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('30', '1', 'ເພີ່ມຫ້ອງໃໝ່', 'ເລກຫ້ອງ: F-303, ປະເພດ: ຫ້ອງຄອບຄົວ', '::1', '2026-05-18 14:15:19');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('31', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: khola, ຫ້ອງ: F-302', '::1', '2026-05-18 14:16:05');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('32', '1', 'Check-out ສຳເລັດ', 'Booking ID: 1, ວິທີຊຳລະ: None', '::1', '2026-05-18 14:17:28');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('33', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: ໂຄລ່າ ສີນົນທາ, ຫ້ອງ: V-201', '::1', '2026-05-18 14:19:53');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('34', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: Cola Synontha, ຫ້ອງ: S-101', '::1', '2026-05-18 14:22:01');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('35', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: KHOLA SYNONTHA, ຫ້ອງ: F-303', '::1', '2026-05-18 14:27:28');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('36', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ F-301 ໃຫ້ລູກຄ້າ John Doe, ວັນທີ 2026-05-18 ຫາ 2026-05-19', '::1', '2026-05-18 14:32:05');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('37', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-18 21:35:31');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('38', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: Cola Synontha, ຫ້ອງ: F-301', '::1', '2026-05-18 21:43:09');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('39', '1', 'ຍົກເລີກການຈອງ', 'ຍົກເລີກການຈອງຫ້ອງ F-301 ຂອງລູກຄ້າ John Doe', '::1', '2026-05-18 21:54:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('40', '1', 'Check-out ສຳເລັດ', 'Booking ID: 6, ວິທີຊຳລະ: None', '::1', '2026-05-18 21:55:34');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('41', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ F-301 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-18 21:58:08');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('42', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ F-302 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-18 21:58:16');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('43', '1', 'Check-out ສຳເລັດ', 'Booking ID: 4, ວິທີຊຳລະ: Transfer', '::1', '2026-05-18 22:00:48');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('44', '1', 'Check-out ສຳເລັດ', 'Booking ID: 3, ວິທີຊຳລະ: Cash', '::1', '2026-05-18 22:01:56');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('45', '1', 'ແກ້ໄຂການຕັ້ງຄ່າ', 'ອັບເດດຂໍ້ມູນໂຮງແຮມ / ການຕັ້ງຄ່າລະບົບ', '::1', '2026-05-18 22:05:42');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('46', '1', 'Check-out ສຳເລັດ', 'Booking ID: 2, ວິທີຊຳລະ: Cash', '::1', '2026-05-18 22:07:49');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('47', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026051801', '::1', '2026-05-18 22:08:50');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('48', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026051801', '::1', '2026-05-18 22:09:56');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('49', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ F-303 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-18 22:10:43');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('50', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ F-301 ໃຫ້ລູກຄ້າ khola, ວັນທີ 2026-05-18 ຫາ 2026-05-19', '::1', '2026-05-18 22:11:16');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('51', '1', 'ແກ້ໄຂການຈອງ', 'ແກ້ໄຂການຈອງຫ້ອງ F-301 (ວັນທີອອກ: \'2026-05-19\' -> \'2026-05-20\')', '::1', '2026-05-18 22:11:30');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('52', '1', 'ຍົກເລີກການຈອງ', 'ຍົກເລີກການຈອງຫ້ອງ F-301 ຂອງລູກຄ້າ khola', '::1', '2026-05-18 22:18:20');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('53', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ F-301 ໃຫ້ລູກຄ້າ ໂຄລ່າ ສີນົນທາ, ວັນທີ 2026-05-18 ຫາ 2026-05-19', '::1', '2026-05-18 22:18:48');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('54', '1', 'ຍົກເລີກການຈອງ', 'ຍົກເລີກການຈອງຫ້ອງ F-301 ຂອງລູກຄ້າ ໂຄລ່າ ສີນົນທາ', '::1', '2026-05-18 22:21:59');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('55', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ F-301 ໃຫ້ລູກຄ້າ khola, ວັນທີ 2026-05-18 ຫາ 2026-05-19', '::1', '2026-05-18 22:23:01');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('56', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: khola, ຫ້ອງ: S-102', '::1', '2026-05-18 22:23:42');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('57', '1', 'ກຳນົດສິດການໃຊ້ງານ', 'ກຳນົດສິດໃຫ້ \'@khola\' (ຊື່: khola): [\"bookings\",\"walkin\",\"checkout\",\"room_service\",\"pos\",\"stock\",\"rooms\",\"report\"]', '::1', '2026-05-18 22:29:05');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('58', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-18 22:30:47');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('59', '2', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: khola', '::1', '2026-05-18 22:30:55');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('60', '2', 'ລຶບລາຍການເຂົ້າພັກ', 'Booking ID: 10, ລູກຄ້າ: khola', '::1', '2026-05-18 22:32:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('61', '2', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-102 ເປັນ: Maintenance', '::1', '2026-05-18 22:33:07');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('62', '2', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-102 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-18 22:33:10');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('63', '2', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-102 ເປັນ: Cleaning', '::1', '2026-05-18 22:33:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('64', '2', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-102 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-18 22:33:15');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('65', '2', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-18 22:46:59');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('66', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-18 22:47:05');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('67', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: khola, ຫ້ອງ: S-102', '::1', '2026-05-18 22:48:25');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('68', '1', 'Check-out ສຳເລັດ', 'Booking ID: 11, ວິທີຊຳລະ: Cash', '::1', '2026-05-18 22:48:34');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('69', '1', 'Login', 'Username: admin', '::1', '2026-05-20 12:44:47');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('70', '1', 'Check-in (ຈອງ)', 'ເຂົ້າພັກຫ້ອງ F-301 ຂອງລູກຄ້າ khola', '::1', '2026-05-20 12:45:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('71', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-20 12:58:01');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('72', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-20 13:35:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('73', '1', 'Check-out ສຳເລັດ', 'Booking ID: 9, ວິທີຊຳລະ: Cash', '::1', '2026-05-20 13:35:49');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('74', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: khola, ຫ້ອງ: F-303', '::1', '2026-05-20 13:36:48');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('75', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-23 10:38:16');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('76', '1', 'Check-out ສຳເລັດ', 'Booking ID: 12, ວິທີຊຳລະ: Cash', '::1', '2026-05-23 10:38:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('77', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052301', '::1', '2026-05-23 10:39:38');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('78', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ F-303 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-23 10:41:31');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('79', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ F-301 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-23 10:41:33');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('80', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ V-201 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-23 10:41:34');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('81', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-102 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-23 10:41:36');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('82', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-101 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-23 10:41:38');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('83', '1', 'ເຕີມສະຕັອກສິນຄ້າ', 'ສິນຄ້າ: ປານຶ້ງໝາກນາວ, ຈຳນວນ: +10', '::1', '2026-05-23 11:01:47');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('84', '6', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-25 09:33:42');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('85', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-25 09:33:51');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('86', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-25 18:09:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('87', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-25 18:09:17');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('88', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-25 18:25:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('89', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-25 18:26:10');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('90', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-25 18:27:32');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('91', '6', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-26 07:58:58');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('92', '1', '登录', '用户名: admin', '::1', '2026-05-26 07:59:28');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('93', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-27 07:13:09');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('94', '1', 'ບັນທຶກລາຍຈ່າຍ', '[Internet] ຄ່າໄວຟາຍ, ຈຳນວນ: 300000', '::1', '2026-05-27 07:44:23');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('95', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052701', '::1', '2026-05-27 08:33:34');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('96', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052701', '::1', '2026-05-27 08:37:17');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('97', '1', 'ເຕີມສະຕັອກສິນຄ້າ', 'ສິນຄ້າ: ປີ້ງໄກ່, ຈຳນວນ: +10', '::1', '2026-05-27 08:38:24');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('98', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052701', '::1', '2026-05-27 08:38:58');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('99', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ S-101 ໃຫ້ລູກຄ້າ ໂຄລ່າ ສີນົນທາ, ວັນທີ 2026-05-27 ຫາ 2026-05-28', '::1', '2026-05-27 09:47:37');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('100', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-27 13:39:26');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('101', '1', 'ເຕີມສະຕັອກສິນຄ້າ', 'ສິນຄ້າ: ປີ້ງໄກ່, ຈຳນວນ: +10', '::1', '2026-05-27 13:39:41');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('102', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-28 07:12:25');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('103', '1', 'Check-in (ຈອງ)', 'ເຂົ້າພັກຫ້ອງ S-101 ຂອງລູກຄ້າ ໂຄລ່າ ສີນົນທາ', '::1', '2026-05-28 07:28:52');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('104', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ S-102 ໃຫ້ລູກຄ້າ Cola Synontha, ວັນທີ 2026-05-28 ຫາ 2026-05-29', '::1', '2026-05-28 07:36:45');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('105', '1', 'ຈອງຫ້ອງພັກ', 'ຈອງຫ້ອງ V-201 ໃຫ້ລູກຄ້າ KHOLA SYNONTHA, ວັນທີ 2026-05-28 ຫາ 2026-05-29', '::1', '2026-05-28 07:37:03');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('106', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-28 11:03:16');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('107', '1', 'Check-out ສຳເລັດ', 'Booking ID: 13, ວິທີຊຳລະ: Transfer', '::1', '2026-05-28 11:10:48');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('108', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052801', '::1', '2026-05-28 11:22:44');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('109', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-20260528802', '::1', '2026-05-28 11:39:44');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('110', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202605288803', '::1', '2026-05-28 11:48:08');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('111', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052888804', '::1', '2026-05-28 11:56:44');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('112', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-2026052888805', '::1', '2026-05-28 12:04:01');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('113', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202605280006', '::1', '2026-05-28 12:24:18');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('114', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202605280007', '::1', '2026-05-28 12:31:04');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('115', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-28 20:37:51');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('116', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-29 06:52:54');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('117', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202605290001', '::1', '2026-05-29 07:51:43');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('118', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-29 08:14:12');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('119', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-29 08:14:19');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('120', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-101 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-29 08:30:21');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('121', '1', 'Check-in ເຂົ້າພັກ', 'ລູກຄ້າ: ໂຄລ່າ ສີນົນທາ, ຫ້ອງ: S-101', '::1', '2026-05-29 08:33:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('122', '1', 'Check-in (ຈອງ)', 'ເຂົ້າພັກຫ້ອງ S-102 ຂອງລູກຄ້າ Cola Synontha', '::1', '2026-05-29 08:35:32');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('123', '1', 'Check-out ສຳເລັດ', 'Booking ID: 14, ວິທີຊຳລະ: Cash', '::1', '2026-05-29 08:35:45');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('124', '1', 'ອັບເດດສະຖານະຄວາມພ້ອມ', 'ອັບເດດສະຖານະຄວາມພ້ອມຂອງຫ້ອງ S-102 ເປັນ: ພ້ອມໃຊ້ງານ', '::1', '2026-05-29 08:36:14');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('125', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-29 09:24:46');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('126', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-29 09:41:19');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('127', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ຫ້ອງຄອບຄົວ (LHH001)', '::1', '2026-05-29 10:02:22');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('128', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ວີໄອພີ (LHH002)', '::1', '2026-05-29 10:02:27');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('129', '1', 'ແກ້ໄຂປະເພດຫ້ອງ', 'ປະເພດຫ້ອງ: ທຳມະດາ (HN003)', '::1', '2026-05-29 10:02:31');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('130', '0', 'ອອກຈາກລະບົບ', '', '::1', '2026-05-29 10:28:04');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('131', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-29 14:51:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('132', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-29 21:00:43');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('133', '1', 'Login', 'Username: admin', '::1', '2026-05-30 10:50:54');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('134', '1', 'ຍົກເລີກການຈອງ', 'ຍົກເລີກການຈອງຫ້ອງ V-201 ຂອງລູກຄ້າ KHOLA SYNONTHA', '::1', '2026-05-30 10:51:16');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('135', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-05-31 19:27:07');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('136', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-01 06:53:16');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('137', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ເຂົ້າໜົມເລ, ຈຳນວນ: 100 ຖົງ', '::1', '2026-06-01 07:24:29');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('138', '1', 'ເພີ່ມສິນຄ້າໃໝ່', 'ຊື່: ສິງເລມອນໂຊດາ ປ໋ອງເຫຼືອງ, ຈຳນວນ: 99 ປ໋ອງ', '::1', '2026-06-01 07:44:55');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('139', '1', 'ລຶບສິນຄ້າ', 'ລຶບສິນຄ້າ \'ເບຍລາວ (ປ໋ອງ)\' (ຈຳນວນເຫຼືອຫຼ້າສຸດ: 75 ປ໋ອງ)', '::1', '2026-06-01 07:51:26');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('140', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-01 08:51:44');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('141', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-01 08:53:44');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('142', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-01 12:32:39');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('143', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202606010001', '::1', '2026-06-01 12:35:51');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('144', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-01 13:01:31');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('145', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-01 13:48:06');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('146', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202606010002', '::1', '2026-06-01 13:48:50');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('147', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-01 14:23:32');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('148', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-01 14:50:14');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('149', '0', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-01 15:14:00');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('150', '6', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-01 15:28:30');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('151', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-03 11:11:26');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('152', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-03 11:15:39');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('153', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-03 11:43:56');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('154', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-03 13:47:30');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('155', '1', 'ເຕີມສະຕັອກສິນຄ້າ', 'ສິນຄ້າ: ປີ້ງໄກ່, ຈຳນວນ: +10', '::1', '2026-06-03 13:47:46');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('156', '1', 'ຂາຍສິນຄ້າ (POS)', 'ບິນເລກທີ: S-202606030001', '::1', '2026-06-03 13:48:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('157', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-03 14:23:40');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('158', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-04 17:45:44');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('159', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-04 18:02:35');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('160', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-16 10:33:03');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('161', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-20 15:20:24');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('162', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-20 15:39:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('163', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-20 15:40:18');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('164', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-20 15:45:52');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('165', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-23 22:17:46');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('166', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-23 22:22:10');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('167', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-29 15:23:45');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('168', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-29 15:35:13');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('169', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-29 15:35:21');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('170', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-29 15:39:18');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('171', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-29 15:39:26');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('172', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-29 15:46:47');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('173', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-29 15:49:36');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('174', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-29 16:07:11');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('175', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-30 09:20:57');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('176', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-30 09:37:08');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('177', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-30 10:01:26');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('178', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-30 10:07:46');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('179', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-30 10:07:54');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('180', '1', 'ເຂົ້າສູ່ລະບົບ', 'ຊື່ຜູ້ໃຊ້: admin', '::1', '2026-06-30 10:14:27');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('181', '1', 'ອອກຈາກລະບົບ', '', '::1', '2026-06-30 10:30:08');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('182', '1', 'Login', 'User logged in successfully', NULL, '2026-07-14 16:31:31');
INSERT INTO `system_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES ('183', '1', 'Login', 'User logged in successfully', NULL, '2026-07-14 16:43:53');

SET FOREIGN_KEY_CHECKS=1;
