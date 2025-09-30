-- Create database objects
CREATE TABLE `sites` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `host` VARCHAR(255) NOT NULL,
  `port` INT NOT NULL DEFAULT 443,
  `notify_days` INT NOT NULL DEFAULT 30,
  `active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `cert_status` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `site_id` INT NOT NULL,
  `common_name` VARCHAR(512) DEFAULT NULL,
  `issuer` VARCHAR(512) DEFAULT NULL,
  `valid_from` DATETIME DEFAULT NULL,
  `valid_to` DATETIME DEFAULT NULL,
  `days_left` INT DEFAULT NULL,
  `last_checked` DATETIME DEFAULT NULL,
  `last_alert_sent` DATETIME DEFAULT NULL,
  FOREIGN KEY (`site_id`) REFERENCES `sites`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sites` (`name`,`host`,`port`,`notify_days`) VALUES
('example.com','example.com',443,30);