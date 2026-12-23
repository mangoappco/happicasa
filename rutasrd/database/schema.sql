-- =============================================================================
-- HappiCasaRD · RutasRD - Esquema de Base de Datos (MariaDB / MySQL)
-- =============================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `rutasrd_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `rutasrd_db`;

-- 1. Geografía Oficial RD (32 Provincias y 85 Municipios)
CREATE TABLE IF NOT EXISTS `provincias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(80) NOT NULL,
    `region` VARCHAR(60) NOT NULL,
    `codigo_iso` VARCHAR(10) NOT NULL,
    `lat` DECIMAL(10,7) NULL,
    `lng` DECIMAL(10,7) NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_av_prov_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `municipios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `provincia_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `es_cabecera` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_av_mun_prov` (`provincia_id`),
    CONSTRAINT `fk_av_mun_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Usuarios y Verificación KYC
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(120) NOT NULL,
    `telefono` VARCHAR(20) NOT NULL,
    `avatar` VARCHAR(255) NULL,
    `rol` ENUM('miembro', 'admin') NOT NULL DEFAULT 'miembro',
    `provincia_id` INT UNSIGNED NULL,
    `municipio_id` INT UNSIGNED NULL,
    `cedula_numero` VARCHAR(25) NULL,
    `cedula_frontal` VARCHAR(255) NULL,
    `cedula_reverso` VARCHAR(255) NULL,
    `verificado_kyc` TINYINT(1) NOT NULL DEFAULT 0,
    `advertencias_cancelacion` INT UNSIGNED NOT NULL DEFAULT 0,
    `calificacion_promedio` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
    `estado` ENUM('activo', 'suspendido') NOT NULL DEFAULT 'activo',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_av_user_tel` (`telefono`),
    CONSTRAINT `fk_av_user_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_av_user_mun` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `usuarios_otp` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `telefono` VARCHAR(20) NOT NULL,
    `codigo_otp` VARCHAR(10) NOT NULL,
    `intentos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `usado` TINYINT(1) NOT NULL DEFAULT 0,
    `expira_en` DATETIME NOT NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_av_otp_tel` (`telefono`, `usado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla 1: Vehículos Verificados (carpool_vehicles)
CREATE TABLE IF NOT EXISTS `carpool_vehicles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `brand` VARCHAR(50) NOT NULL,
    `model` VARCHAR(50) NOT NULL,
    `year` SMALLINT UNSIGNED NOT NULL,
    `color` VARCHAR(30) NOT NULL,
    `plate_number` VARCHAR(20) NOT NULL,
    `seats_capacity` TINYINT UNSIGNED NOT NULL DEFAULT 4,
    `has_ac` TINYINT(1) NOT NULL DEFAULT 1,
    `license_doc_url` VARCHAR(255) NOT NULL,
    `registration_doc_url` VARCHAR(255) NOT NULL,
    `vehicle_photo_url` VARCHAR(255) NOT NULL,
    `verification_status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `rejection_reason` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_carpool_plate` (`plate_number`),
    KEY `idx_vehicle_user` (`user_id`, `verification_status`),
    CONSTRAINT `fk_cv_user` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla 2: Viajes Programados (carpool_trips)
CREATE TABLE IF NOT EXISTS `carpool_trips` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `driver_id` INT UNSIGNED NOT NULL,
    `vehicle_id` INT UNSIGNED NOT NULL,
    `origin_city` VARCHAR(100) NOT NULL,
    `origin_landmark` VARCHAR(150) NOT NULL,
    `destination_city` VARCHAR(100) NOT NULL,
    `destination_landmark` VARCHAR(150) NOT NULL,
    `waypoints` JSON NULL,
    `departure_datetime` DATETIME NOT NULL,
    `is_recurring` TINYINT(1) NOT NULL DEFAULT 0,
    `recurring_days` JSON NULL,
    `total_seats` TINYINT UNSIGNED NOT NULL,
    `available_seats` TINYINT UNSIGNED NOT NULL,
    `base_price_per_seat` DECIMAL(10,2) NOT NULL,
    `instant_booking` TINYINT(1) NOT NULL DEFAULT 0,
    `preferences` JSON NULL,
    `notes` TEXT NULL,
    `status` ENUM('open', 'full', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'open',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_route_date` (`origin_city`, `destination_city`, `departure_datetime`, `status`),
    KEY `idx_trip_driver` (`driver_id`),
    KEY `idx_trip_vehicle` (`vehicle_id`),
    CONSTRAINT `fk_ct_driver` FOREIGN KEY (`driver_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ct_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `carpool_vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla 3: Reservas y Liquidación 4.5% + 4.5% (carpool_bookings)
CREATE TABLE IF NOT EXISTS `carpool_bookings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `trip_id` INT UNSIGNED NOT NULL,
    `passenger_id` INT UNSIGNED NOT NULL,
    `seats_booked` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `base_subtotal` DECIMAL(10,2) NOT NULL,
    `passenger_fee` DECIMAL(10,2) NOT NULL,
    `driver_fee` DECIMAL(10,2) NOT NULL,
    `platform_total_fee` DECIMAL(10,2) NOT NULL,
    `passenger_total_paid` DECIMAL(10,2) NOT NULL,
    `driver_net_payout` DECIMAL(10,2) NOT NULL,
    `boarding_pin` CHAR(4) NOT NULL,
    `pin_verified_at` DATETIME NULL,
    `payment_method` ENUM('online_card', 'cash') NOT NULL DEFAULT 'online_card',
    `status` ENUM(
        'pending_approval',
        'confirmed',
        'boarded',
        'completed',
        'cancelled_by_passenger',
        'cancelled_by_driver',
        'no_show'
    ) NOT NULL DEFAULT 'pending_approval',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cb_trip` (`trip_id`, `status`),
    KEY `idx_cb_passenger` (`passenger_id`),
    CONSTRAINT `fk_cb_trip` FOREIGN KEY (`trip_id`) REFERENCES `carpool_trips` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cb_passenger` FOREIGN KEY (`passenger_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla 4: Reseñas Mutuas (carpool_reviews — UNIQUE booking_id + reviewer_id)
CREATE TABLE IF NOT EXISTS `carpool_reviews` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `reviewer_id` INT UNSIGNED NOT NULL,
    `reviewed_user_id` INT UNSIGNED NOT NULL,
    `role_reviewed` ENUM('driver', 'passenger') NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `comment` VARCHAR(500) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_review_booking_reviewer` (`booking_id`, `reviewer_id`),
    CONSTRAINT `fk_cr_booking` FOREIGN KEY (`booking_id`) REFERENCES `carpool_bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cr_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cr_reviewed` FOREIGN KEY (`reviewed_user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Chat Privado por Reserva Confirmada (carpool_messages)
CREATE TABLE IF NOT EXISTS `carpool_messages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` INT UNSIGNED NOT NULL,
    `sender_id` INT UNSIGNED NOT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cm_booking` (`booking_id`, `created_at`),
    CONSTRAINT `fk_cm_booking` FOREIGN KEY (`booking_id`) REFERENCES `carpool_bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cm_sender` FOREIGN KEY (`sender_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Monedero del Conductor y Movimientos (carpool_wallets & carpool_wallet_tx)
CREATE TABLE IF NOT EXISTS `carpool_wallets` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `available_balance_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `pending_release_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `prepaid_commission_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_cw_user` (`user_id`),
    CONSTRAINT `fk_cw_user` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `carpool_wallet_tx` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `booking_id` INT UNSIGNED NULL,
    `tx_type` ENUM('payout_pending', 'payout_released', 'cash_fee_deducted', 'prepaid_topup', 'cancellation_comp', 'refund') NOT NULL,
    `amount_rd` DECIMAL(12,2) NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `release_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cwt_user` (`user_id`, `created_at`),
    CONSTRAINT `fk_cwt_user` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cwt_booking` FOREIGN KEY (`booking_id`) REFERENCES `carpool_bookings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
