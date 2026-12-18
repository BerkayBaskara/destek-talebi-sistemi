-- Destek Talebi Sistemi - Aşama 3 veritabanı şeması (MySQL 8 / MariaDB 10.4+)
-- Çalıştırma sırası: 1) schema.sql  2) seed.sql   (bin/kur.php ikisini de sırayla çalıştırır)
-- phpMyAdmin / mysql istemcisinden de elle çalıştırılabilir: mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS `destek_talebi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `destek_talebi`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `runtime_state`, `attempts`, `admin_audit_logs`, `system_settings`, `escalations`, `notifications`,
  `ticket_activities`, `ticket_logs`, `attachments`, `replies`, `tickets`, `special_days`, `holidays`, `work_hours`,
  `staff_leaves`, `category_staff`, `category_fields`, `sla_policies`, `priorities`, `categories`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_no` VARCHAR(20) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('customer','agent','admin') NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `surname` VARCHAR(100) NOT NULL,
  `secret_question` VARCHAR(255) NOT NULL DEFAULT '',
  `secret_answer_hash` VARCHAR(255) NOT NULL DEFAULT '',
  `total_points` INT NOT NULL DEFAULT 0,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `capacity` INT NULL,
  `last_login_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_customer_no` (`customer_no`),
  CONSTRAINT `ck_users_points` CHECK (`total_points` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `parent_id` INT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  KEY `ix_categories_parent` (`parent_id`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `priorities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `rank` INT NOT NULL,
  `default_sla_hours` INT NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `keywords` JSON NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_priorities_rank` (`rank`),
  CONSTRAINT `ck_priorities_sla` CHECK (`default_sla_hours` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sla_policies` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `priority` INT NOT NULL,
  `duration_hours` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sla_category_priority` (`category_id`, `priority`),
  CONSTRAINT `fk_sla_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `category_fields` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `label` VARCHAR(150) NOT NULL,
  `type` VARCHAR(30) NOT NULL,
  `required` TINYINT(1) NOT NULL DEFAULT 0,
  `options` JSON NULL,
  `max_length` INT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_fields_category` (`category_id`),
  CONSTRAINT `fk_fields_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `category_staff` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `level` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_category_staff` (`category_id`, `user_id`),
  CONSTRAINT `fk_cs_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `staff_leaves` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `start` DATE NOT NULL,
  `end` DATE NOT NULL,
  `note` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `ix_leaves_user` (`user_id`),
  CONSTRAINT `fk_leaves_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_hours` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `day` TINYINT NOT NULL,
  `works` TINYINT(1) NOT NULL DEFAULT 1,
  `start` VARCHAR(5) NULL DEFAULT '09:00',
  `end` VARCHAR(5) NULL DEFAULT '18:00',
  `break_start` VARCHAR(5) NULL,
  `break_end` VARCHAR(5) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_work_hours_day` (`day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `holidays` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_holidays_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `special_days` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `start` VARCHAR(5) NOT NULL,
  `end` VARCHAR(5) NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `ix_special_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tickets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NULL,
  `creator_id` INT UNSIGNED NOT NULL,
  `agent_id` INT UNSIGNED NULL,
  `previous_agent_id` INT UNSIGNED NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `status` ENUM('pending','taken','in_review','resolved','closed','cancelled') NOT NULL DEFAULT 'pending',
  `priority` INT NOT NULL,
  `customer_priority` INT NOT NULL,
  `attempt_count` INT NOT NULL DEFAULT 0,
  `agent_question_count` INT NOT NULL DEFAULT 0,
  `earned_points` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  `deadline` DATETIME NOT NULL,
  `original_deadline` DATETIME NULL,
  `resolved_at` DATETIME NULL,
  `hold_until` DATETIME NULL,
  `paused_at` DATETIME NULL,
  `question_due_at` DATETIME NULL,
  `warned_at` DATETIME NULL,
  `breach_handled_at` DATETIME NULL,
  `compliance_deadline` DATETIME NULL,
  `closure_reason` VARCHAR(255) NULL,
  `awaiting_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `extra_fields` JSON NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tickets_code` (`code`),
  KEY `ix_tickets_status` (`status`),
  KEY `ix_tickets_creator` (`creator_id`),
  KEY `ix_tickets_agent` (`agent_id`),
  KEY `ix_tickets_category` (`category_id`),
  CONSTRAINT `fk_tickets_creator` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_tickets_agent` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_tickets_prev_agent` FOREIGN KEY (`previous_agent_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_tickets_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `replies` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  `is_question` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_replies_ticket` (`ticket_id`),
  CONSTRAINT `fk_replies_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_replies_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attachments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(100) NOT NULL,
  `uploaded_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_attach_ticket` (`ticket_id`),
  CONSTRAINT `fk_attach_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_attach_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- user_id = 0 "sistem" kaydı anlamına gelir; bu nedenle user_id için yabancı anahtar tanımlanmamıştır.
CREATE TABLE `ticket_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `old_status` VARCHAR(20) NULL,
  `new_status` VARCHAR(20) NOT NULL,
  `changed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_logs_ticket` (`ticket_id`),
  CONSTRAINT `fk_logs_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ticket_activities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `action` VARCHAR(60) NOT NULL,
  `target_user_id` INT UNSIGNED NULL,
  `note` TEXT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_activities_ticket` (`ticket_id`),
  CONSTRAINT `fk_activities_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `ticket_id` INT UNSIGNED NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  `read_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `ix_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notif_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `escalations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT UNSIGNED NOT NULL,
  `from_agent_id` INT UNSIGNED NOT NULL,
  `to_agent_id` INT UNSIGNED NULL,
  `reason` VARCHAR(100) NOT NULL,
  `note` TEXT NULL,
  `created_at` DATETIME NOT NULL,
  `attempts` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_esc_ticket` (`ticket_id`),
  CONSTRAINT `fk_esc_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_esc_from` FOREIGN KEY (`from_agent_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_esc_to` FOREIGN KEY (`to_agent_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `system_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(100) NOT NULL,
  `value` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `admin_audit_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(60) NOT NULL,
  `entity` VARCHAR(60) NOT NULL,
  `entity_id` INT UNSIGNED NULL,
  `old_value` JSON NULL,
  `new_value` JSON NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_audit_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(190) NOT NULL,
  `at` BIGINT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_attempts_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `runtime_state` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(100) NOT NULL,
  `value` BIGINT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_runtime_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
