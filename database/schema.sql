-- ============================================================
-- Disporapar Event & Venue Management System
-- Database Schema (MySQL 8.x)
-- Version: 1.0.0
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`            CHAR(36)      NOT NULL,
  `name`          VARCHAR(255)  NOT NULL,
  `email`         VARCHAR(255)  NOT NULL,
  `password_hash` VARCHAR(255)  NOT NULL,
  `role`          ENUM('ADMIN','EVENT_ORGANIZER','TENANT') NOT NULL,
  `status`        ENUM('ACTIVE','INACTIVE','SUSPENDED')    NOT NULL DEFAULT 'ACTIVE',
  `avatar_url`    VARCHAR(500)  NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`    TIMESTAMP     NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: tenants
-- ============================================================
CREATE TABLE IF NOT EXISTS `tenants` (
  `id`                  CHAR(36)      NOT NULL,
  `user_id`             CHAR(36)      NOT NULL,
  `organization_name`   VARCHAR(255)  NOT NULL,
  `business_type`       VARCHAR(100)  NULL,
  `contact_person`      VARCHAR(255)  NOT NULL,
  `contact_phone`       VARCHAR(30)   NOT NULL,
  `address`             TEXT          NOT NULL,
  `registration_status` ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `registered_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_by`         CHAR(36)      NULL,
  `approved_at`         TIMESTAMP     NULL,
  `rejection_reason`    TEXT          NULL,
  `created_at`          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`          TIMESTAMP     NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: event_organizers
-- ============================================================
CREATE TABLE IF NOT EXISTS `event_organizers` (
  `id`                CHAR(36)      NOT NULL,
  `user_id`           CHAR(36)      NOT NULL,
  `organization_name` VARCHAR(255)  NOT NULL,
  `contact_person`    VARCHAR(255)  NOT NULL,
  `contact_phone`     VARCHAR(30)   NOT NULL,
  `address`           TEXT          NOT NULL,
  `created_at`        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`        TIMESTAMP     NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: venues
-- ============================================================
CREATE TABLE IF NOT EXISTS `venues` (
  `id`             CHAR(36)        NOT NULL,
  `name`           VARCHAR(255)    NOT NULL,
  `address`        TEXT            NOT NULL,
  `capacity`       INT             NOT NULL DEFAULT 0,
  `description`    TEXT            NULL,
  `facilities`     TEXT            NULL,
  `lowest_price`   DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `highest_price`  DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `available_from` TIMESTAMP       NULL,
  `available_to`   TIMESTAMP       NULL,
  `status`         ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  `image_url`      VARCHAR(500)    NULL,
  `created_by`     CHAR(36)        NULL,
  `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`     TIMESTAMP       NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: events
-- ============================================================
CREATE TABLE IF NOT EXISTS `events` (
  `id`                     CHAR(36)      NOT NULL,
  `name`                   VARCHAR(255)  NOT NULL,
  `description`            TEXT          NULL,
  `organizer_id`           CHAR(36)      NOT NULL,
  `venue_type`             ENUM('INTERNAL','EXTERNAL') NOT NULL DEFAULT 'INTERNAL',
  `venue_id`               CHAR(36)      NULL,
  `external_venue_name`    VARCHAR(255)  NULL,
  `external_venue_address` TEXT          NULL,
  `external_venue_capacity` INT          NULL,
  `event_start`            TIMESTAMP     NOT NULL,
  `event_end`              TIMESTAMP     NOT NULL,
  `slot_size`              INT           NOT NULL DEFAULT 0,
  `capacity`               INT           NOT NULL DEFAULT 0,
  `registration_deadline`  TIMESTAMP     NULL,
  `status`                 ENUM('DRAFT','PENDING_APPROVAL','APPROVED','REJECTED','ONGOING','COMPLETED','CANCELLED') NOT NULL DEFAULT 'DRAFT',
  `banner_url`             VARCHAR(500)  NULL,
  `approved_by`            CHAR(36)      NULL,
  `approved_at`            TIMESTAMP     NULL,
  `rejection_reason`       TEXT          NULL,
  `created_at`             TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`             TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`             TIMESTAMP     NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: venue_bookings
-- ============================================================
CREATE TABLE IF NOT EXISTS `venue_bookings` (
  `id`            CHAR(36)      NOT NULL,
  `venue_id`      CHAR(36)      NOT NULL,
  `organizer_id`  CHAR(36)      NOT NULL,
  `event_id`      CHAR(36)      NULL,
  `booking_start` TIMESTAMP     NOT NULL,
  `booking_end`   TIMESTAMP     NOT NULL,
  `status`        ENUM('PENDING','APPROVED','REJECTED','CANCELLED') NOT NULL DEFAULT 'PENDING',
  `notes`         TEXT          NULL,
  `requested_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_by`   CHAR(36)      NULL,
  `approved_at`   TIMESTAMP     NULL,
  `rejection_reason` TEXT       NULL,
  `final_price`   DECIMAL(15,2) NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`    TIMESTAMP     NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: event_slots
-- ============================================================
CREATE TABLE IF NOT EXISTS `event_slots` (
  `id`          CHAR(36)      NOT NULL,
  `event_id`    CHAR(36)      NOT NULL,
  `slot_number` INT           NOT NULL,
  `slot_label`  VARCHAR(100)  NULL,
  `date_start`  TIMESTAMP     NULL,
  `date_end`    TIMESTAMP     NULL,
  `slot_width`  DECIMAL(8,2)  NULL COMMENT 'Width in meters',
  `slot_long`   DECIMAL(8,2)  NULL COMMENT 'Length in meters',
  `price`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  `is_booked`   TINYINT(1)    NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`  TIMESTAMP     NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: event_registrations
-- ============================================================
CREATE TABLE IF NOT EXISTS `event_registrations` (
  `id`                  CHAR(36)    NOT NULL,
  `event_id`            CHAR(36)    NOT NULL,
  `tenant_id`           CHAR(36)    NOT NULL,
  `registration_status` ENUM('PENDING','APPROVED','REJECTED','CANCELLED') NOT NULL DEFAULT 'PENDING',
  `registered_at`       TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_by`         CHAR(36)    NULL,
  `approved_at`         TIMESTAMP   NULL,
  `rejection_reason`    TEXT        NULL,
  `notes`               TEXT        NULL,
  `created_at`          TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`          TIMESTAMP   NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: registration_documents
-- Documents are reusable: if tenant_id is set and event_registration_id is NULL,
-- it is a profile-level document. Otherwise it is linked to a specific registration.
-- ============================================================
CREATE TABLE IF NOT EXISTS `registration_documents` (
  `id`                    CHAR(36)    NOT NULL,
  `tenant_id`             CHAR(36)    NULL  COMMENT 'Profile-level document owner',
  `event_registration_id` CHAR(36)    NULL  COMMENT 'Linked to a specific registration',
  `document_type`         ENUM('KTP','NIB','SIUP','NPWP','SURAT_IZIN','OTHER') NOT NULL,
  `document_name`         VARCHAR(255) NULL,
  `file_url`              TEXT        NOT NULL,
  `file_size`             INT         NULL COMMENT 'In bytes',
  `verified_status`       ENUM('PENDING','VERIFIED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `verified_by`           CHAR(36)    NULL,
  `verified_at`           TIMESTAMP   NULL,
  `rejection_note`        TEXT        NULL,
  `created_at`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`            TIMESTAMP   NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: registration_slots
-- ============================================================
CREATE TABLE IF NOT EXISTS `registration_slots` (
  `id`                    CHAR(36)    NOT NULL,
  `event_registration_id` CHAR(36)    NOT NULL,
  `slot_id`               CHAR(36)    NOT NULL,
  `status`                ENUM('PENDING','CONFIRMED','CANCELLED') NOT NULL DEFAULT 'PENDING',
  `assigned_by`           CHAR(36)    NULL,
  `assigned_at`           TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`            TIMESTAMP   NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: registration_attendances
-- ============================================================
CREATE TABLE IF NOT EXISTS `registration_attendances` (
  `id`                    CHAR(36)    NOT NULL,
  `event_registration_id` CHAR(36)    NOT NULL,
  `attendance_status`     ENUM('PRESENT','ABSENT','LATE','EXCUSED') NOT NULL DEFAULT 'ABSENT',
  `checked_in_at`         TIMESTAMP   NULL,
  `checked_in_by`         CHAR(36)    NULL,
  `notes`                 TEXT        NULL,
  `created_at`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: notifications
-- ============================================================
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`             CHAR(36)      NOT NULL,
  `user_id`        CHAR(36)      NOT NULL,
  `title`          VARCHAR(255)  NOT NULL,
  `message`        TEXT          NOT NULL,
  `type`           ENUM('INFO','SUCCESS','WARNING','ERROR') NOT NULL DEFAULT 'INFO',
  `is_read`        TINYINT(1)    NOT NULL DEFAULT 0,
  `related_module` VARCHAR(100)  NULL,
  `related_id`     CHAR(36)      NULL,
  `action_url`     VARCHAR(500)  NULL,
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: activity_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id`          BIGINT        NOT NULL AUTO_INCREMENT,
  `user_id`     CHAR(36)      NOT NULL,
  `action`      VARCHAR(255)  NOT NULL,
  `module`      VARCHAR(100)  NOT NULL,
  `target_id`   CHAR(36)      NULL,
  `description` TEXT          NULL,
  `old_data`    JSON          NULL,
  `new_data`    JSON          NULL,
  `ip_address`  VARCHAR(45)   NULL,
  `user_agent`  VARCHAR(500)  NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: settings
-- ============================================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id`          INT           NOT NULL AUTO_INCREMENT,
  `key`         VARCHAR(100)  NOT NULL,
  `value`       TEXT          NULL,
  `label`       VARCHAR(255)  NULL,
  `description` TEXT          NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- FOREIGN KEYS
-- ============================================================
ALTER TABLE `tenants`
  ADD CONSTRAINT `fk_tenants_user_id`      FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`),
  ADD CONSTRAINT `fk_tenants_approved_by`  FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`);

ALTER TABLE `event_organizers`
  ADD CONSTRAINT `fk_eo_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`);

ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_organizer_id` FOREIGN KEY (`organizer_id`) REFERENCES `event_organizers`(`id`),
  ADD CONSTRAINT `fk_events_venue_id`     FOREIGN KEY (`venue_id`)     REFERENCES `venues`(`id`),
  ADD CONSTRAINT `fk_events_approved_by`  FOREIGN KEY (`approved_by`)  REFERENCES `users`(`id`);

ALTER TABLE `venue_bookings`
  ADD CONSTRAINT `fk_vb_venue_id`     FOREIGN KEY (`venue_id`)     REFERENCES `venues`(`id`),
  ADD CONSTRAINT `fk_vb_organizer_id` FOREIGN KEY (`organizer_id`) REFERENCES `event_organizers`(`id`),
  ADD CONSTRAINT `fk_vb_event_id`     FOREIGN KEY (`event_id`)     REFERENCES `events`(`id`),
  ADD CONSTRAINT `fk_vb_approved_by`  FOREIGN KEY (`approved_by`)  REFERENCES `users`(`id`);

ALTER TABLE `event_slots`
  ADD CONSTRAINT `fk_es_event_id` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`);

ALTER TABLE `event_registrations`
  ADD CONSTRAINT `fk_er_event_id`   FOREIGN KEY (`event_id`)   REFERENCES `events`(`id`),
  ADD CONSTRAINT `fk_er_tenant_id`  FOREIGN KEY (`tenant_id`)  REFERENCES `tenants`(`id`),
  ADD CONSTRAINT `fk_er_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`);

ALTER TABLE `registration_documents`
  ADD CONSTRAINT `fk_rd_tenant_id`  FOREIGN KEY (`tenant_id`)             REFERENCES `tenants`(`id`),
  ADD CONSTRAINT `fk_rd_er_id`      FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations`(`id`),
  ADD CONSTRAINT `fk_rd_verified_by` FOREIGN KEY (`verified_by`)          REFERENCES `users`(`id`);

ALTER TABLE `registration_slots`
  ADD CONSTRAINT `fk_rs_er_id`   FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations`(`id`),
  ADD CONSTRAINT `fk_rs_slot_id` FOREIGN KEY (`slot_id`)               REFERENCES `event_slots`(`id`),
  ADD CONSTRAINT `fk_rs_assigned_by` FOREIGN KEY (`assigned_by`)       REFERENCES `users`(`id`);

ALTER TABLE `registration_attendances`
  ADD CONSTRAINT `fk_ra_er_id`         FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations`(`id`),
  ADD CONSTRAINT `fk_ra_checked_in_by` FOREIGN KEY (`checked_in_by`)         REFERENCES `users`(`id`);

ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`);

ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_al_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- DEFAULT SEED DATA
-- ============================================================

-- Default Admin user (password: Admin@123)
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `status`)
VALUES (
  '00000000-0000-0000-0000-000000000001',
  'Super Admin',
  'admin@disporapar.go.id',
  '$2y$12$6dzB8JIu4zBDVYjh2AXL0.MwYt7GtasMLW4HXR.vJTvtckJNpoaBi', -- Admin@123
  'ADMIN',
  'ACTIVE'
);

-- Default Settings
INSERT IGNORE INTO `settings` (`key`, `value`, `label`, `description`) VALUES
('app_name',        'Disporapar',                   'Nama Aplikasi',         'Nama yang tampil pada judul halaman'),
('app_tagline',     'Event & Venue Management System', 'Tagline',            'Tagline aplikasi'),
('app_logo',        '',                             'Logo Aplikasi',         'URL logo aplikasi'),
('contact_email',   'info@disporapar.go.id',        'Email Kontak',          'Email yang tampil di footer'),
('contact_phone',   '',                             'Nomor Telepon',         'Nomor telepon yang tampil di footer'),
('max_file_size',   '5242880',                      'Maks Ukuran File',      'Ukuran maksimum file upload dalam bytes (default 5MB)'),
('allowed_file_types', 'pdf,jpg,jpeg,png',          'Tipe File Diizinkan',   'Ekstensi file yang diizinkan untuk upload dokumen');
