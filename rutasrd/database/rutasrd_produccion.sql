-- =============================================================================
-- HappiCasaRD · RutasRD - Esquema de Base de Datos (MariaDB / MySQL)
-- =============================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `carpool_wallet_tx`;
DROP TABLE IF EXISTS `carpool_wallets`;
DROP TABLE IF EXISTS `carpool_messages`;
DROP TABLE IF EXISTS `carpool_reviews`;
DROP TABLE IF EXISTS `carpool_bookings`;
DROP TABLE IF EXISTS `carpool_trips`;
DROP TABLE IF EXISTS `carpool_vehicles`;
DROP TABLE IF EXISTS `usuarios_otp`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `municipios`;
DROP TABLE IF EXISTS `provincias`;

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

-- =============================================================================
-- HappiCasaRD · RutasRD - Seeds Iniciales República Dominicana
-- =============================================================================
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
SET FOREIGN_KEY_CHECKS = 1;
INSERT INTO `provincias` (`id`, `nombre`, `region`, `codigo_iso`, `lat`, `lng`) VALUES
(1, 'Distrito Nacional', 'Ozama / Gran Santo Domingo', 'DO-01', 18.4860575, -69.9312117),
(2, 'Santo Domingo', 'Ozama / Gran Santo Domingo', 'DO-32', 18.5204300, -69.8329600),
(3, 'Santiago', 'Cibao Norte', 'DO-25', 19.4517000, -70.6970300),
(4, 'San Cristóbal', 'Valdesia', 'DO-21', 18.4166700, -70.1000000),
(5, 'La Vega', 'Cibao Sur', 'DO-13', 19.2220700, -70.5295600),
(6, 'Puerto Plata', 'Cibao Norte', 'DO-18', 19.7934400, -70.6884000),
(7, 'San Pedro de Macorís', 'Higuamo', 'DO-23', 18.4539000, -69.2974900),
(8, 'Duarte', 'Cibao Nordeste', 'DO-06', 19.3000000, -70.2500000),
(9, 'La Romana', 'Yuma', 'DO-12', 18.4273300, -68.9728500),
(10, 'San Juan', 'El Valle', 'DO-22', 18.8058800, -71.2299100),
(11, 'Espaillat', 'Cibao Norte', 'DO-09', 19.5000000, -70.5000000),
(12, 'La Altagracia', 'Yuma', 'DO-11', 18.6150100, -68.7079800),
(13, 'Monte Plata', 'Higuamo', 'DO-17', 18.8070000, -69.7839900),
(14, 'Barahona', 'Enriquillo', 'DO-04', 18.2085400, -71.1007700),
(15, 'Azua', 'Valdesia', 'DO-02', 18.4531900, -70.7349000),
(16, 'Monseñor Nouel', 'Cibao Sur', 'DO-28', 18.9000000, -70.4000000),
(17, 'Peravia', 'Valdesia', 'DO-19', 18.2796400, -70.3318500),
(18, 'Sánchez Ramírez', 'Cibao Sur', 'DO-24', 19.0000000, -70.1500000),
(19, 'Valverde', 'Cibao Noroeste', 'DO-27', 19.5833300, -71.0833300),
(20, 'María Trinidad Sánchez', 'Cibao Nordeste', 'DO-14', 19.3833300, -70.0166700),
(21, 'Hermanas Mirabal', 'Cibao Nordeste', 'DO-10', 19.3768000, -70.4176000),
(22, 'Samaná', 'Cibao Nordeste', 'DO-20', 19.2056100, -69.3368500),
(23, 'Montecristi', 'Cibao Noroeste', 'DO-15', 19.8486200, -71.6459700),
(24, 'Dajabón', 'Cibao Noroeste', 'DO-05', 19.5487800, -71.7082900),
(25, 'Santiago Rodríguez', 'Cibao Noroeste', 'DO-26', 19.4666700, -71.3333300),
(26, 'El Seibo', 'Yuma', 'DO-08', 18.7655900, -69.0388600),
(27, 'Hato Mayor', 'Higuamo', 'DO-30', 18.7627800, -69.2568100),
(28, 'San José de Ocoa', 'Valdesia', 'DO-31', 18.5466100, -70.5063100),
(29, 'Elías Piña', 'El Valle', 'DO-07', 18.8761100, -71.7030600),
(30, 'Baoruco', 'Enriquillo', 'DO-03', 18.4833300, -71.4166700),
(31, 'Independencia', 'Enriquillo', 'DO-29', 18.4833300, -71.8500000),
(32, 'Pedernales', 'Enriquillo', 'DO-16', 18.0383800, -71.7440300);

-- -----------------------------------------------------------------------------
-- 2. SEEDS: Municipios y Distritos Principales de RD
-- -----------------------------------------------------------------------------
INSERT INTO `municipios` (`id`, `provincia_id`, `nombre`, `es_cabecera`) VALUES
-- 1. Distrito Nacional
(1, 1, 'Santo Domingo de Guzmán (Distrito Nacional)', 1),

-- 2. Santo Domingo
(2, 2, 'Santo Domingo Este', 1),
(3, 2, 'Santo Domingo Norte', 0),
(4, 2, 'Santo Domingo Oeste', 0),
(5, 2, 'Boca Chica', 0),
(6, 2, 'Los Alcarrizos', 0),
(7, 2, 'Pedro Brand', 0),
(8, 2, 'San Antonio de Guerra', 0),

-- 3. Santiago
(9, 3, 'Santiago de los Caballeros', 1),
(10, 3, 'Tamboril', 0),
(11, 3, 'Villa Bisonó (Navarrete)', 0),
(12, 3, 'Villa González', 0),
(13, 3, 'Licey al Medio', 0),
(14, 3, 'San José de las Matas', 0),
(15, 3, 'Puñal', 0),

-- 4. San Cristóbal
(16, 4, 'San Cristóbal', 1),
(17, 4, 'Bajos de Haina', 0),
(18, 4, 'Villa Altagracia', 0),
(19, 4, 'San Gregorio de Nigua', 0),
(20, 4, 'Yaguate', 0),

-- 5. La Vega
(21, 5, 'Concepción de La Vega', 1),
(22, 5, 'Constanza', 0),
(23, 5, 'Jarabacoa', 0),
(24, 5, 'Jima Abajo', 0),

-- 6. Puerto Plata
(25, 6, 'San Felipe de Puerto Plata', 1),
(26, 6, 'Sosúa', 0),
(27, 6, 'Cabarete', 0),
(28, 6, 'Imbert', 0),
(29, 6, 'Montellano', 0),

-- 7. San Pedro de Macorís
(30, 7, 'San Pedro de Macorís', 1),
(31, 7, 'Consuelo', 0),
(32, 7, 'Guayacanes', 0),

-- 8. Duarte
(33, 8, 'San Francisco de Macorís', 1),
(34, 8, 'Pimentel', 0),
(35, 8, 'Castillo', 0),
(36, 8, 'Las Guáranas', 0),

-- 9. La Romana
(37, 9, 'La Romana', 1),
(38, 9, 'Villa Hermosa', 0),
(39, 9, 'Guaymate', 0),

-- 10. San Juan
(40, 10, 'San Juan de la Maguana', 1),
(41, 10, 'Las Matas de Farfán', 0),
(42, 10, 'El Cercado', 0),

-- 11. Espaillat
(43, 11, 'Moca', 1),
(44, 11, 'Gaspar Hernández', 0),
(45, 11, 'Cayetano Germosén', 0),

-- 12. La Altagracia
(46, 12, 'Salvaleón de Higüey', 1),
(47, 12, 'Bávaro - Punta Cana', 0),
(48, 12, 'San Rafael del Yuma', 0),

-- 13. Monte Plata
(49, 13, 'Monte Plata', 1),
(50, 13, 'Bayaguana', 0),
(51, 13, 'Yamasá', 0),

-- 14. Barahona
(52, 14, 'Santa Cruz de Barahona', 1),
(53, 14, 'Cabral', 0),
(54, 14, 'Vicente Noble', 0),

-- 15. Azua
(55, 15, 'Azua de Compostela', 1),
(56, 15, 'Padre Las Casas', 0),

-- 16. Monseñor Nouel
(57, 16, 'Bonao', 1),
(58, 16, 'Maimón', 0),
(59, 16, 'Piedra Blanca', 0),

-- 17. Peravia
(60, 17, 'Baní', 1),
(61, 17, 'Nizao', 0),

-- 18. Sánchez Ramírez
(62, 18, 'Cotuí', 1),
(63, 18, 'Fantino', 0),

-- 19. Valverde
(64, 19, 'Santa Cruz de Mao', 1),
(65, 19, 'Esperanza', 0),

-- 20. María Trinidad Sánchez
(66, 20, 'Nagua', 1),
(67, 20, 'Río San Juan', 0),

-- 21. Hermanas Mirabal
(68, 21, 'Salcedo', 1),
(69, 21, 'Tenares', 0),

-- 22. Samaná
(70, 22, 'Santa Bárbara de Samaná', 1),
(71, 22, 'Las Terrenas', 0),

-- 23. Montecristi
(72, 23, 'San Fernando de Montecristi', 1),
(73, 23, 'Villa Vásquez', 0),

-- 24. Dajabón
(74, 24, 'Dajabón', 1),
(75, 24, 'Loma de Cabrera', 0),

-- 25. Santiago Rodríguez
(76, 25, 'San Ignacio de Sabaneta', 1),

-- 26. El Seibo
(77, 26, 'Santa Cruz de El Seibo', 1),
(78, 26, 'Miches', 0),

-- 27. Hato Mayor
(79, 27, 'Hato Mayor del Rey', 1),
(80, 27, 'Sabana de la Mar', 0),

-- 28. San José de Ocoa
(81, 28, 'San José de Ocoa', 1),

-- 29. Elías Piña
(82, 29, 'Comendador', 1),

-- 30. Baoruco
(83, 30, 'Neiba', 1),

-- 31. Independencia
(84, 31, 'Jimaní', 1),

-- 32. Pedernales
(85, 32, 'Pedernales', 1);


-- -----------------------------------------------------------------------------
-- 3. SEEDS: Usuarios Demo + Monederos
-- -----------------------------------------------------------------------------
INSERT INTO `usuarios` (`id`, `nombre`, `telefono`, `rol`, `provincia_id`, `municipio_id`, `cedula_numero`, `verificado_kyc`, `calificacion_promedio`, `estado`) VALUES
(1, 'Administrador RutasRD', '+18095550000', 'admin', 1, 1, '001-0000000-0', 1, 5.00, 'activo'),
(2, 'Mateo Santana', '+18095553001', 'miembro', 1, 1, '001-1234567-8', 1, 4.95, 'activo'),
(3, 'Camila Rodríguez', '+18095553002', 'miembro', 3, 9, '031-9876543-2', 1, 4.90, 'activo'),
(4, 'Luis Fermín', '+18095553003', 'miembro', 12, 47, '028-4567890-1', 0, 5.00, 'activo'),
(5, 'Valeria Núñez', '+18095553004', 'miembro', 3, 9, '031-4455667-9', 1, 5.00, 'activo'),
(6, 'Carlos Mejía', '+18095553005', 'miembro', 9, 37, '026-1122334-5', 1, 4.80, 'activo');

INSERT INTO `carpool_wallets` (`user_id`, `available_balance_rd`, `pending_release_rd`, `prepaid_commission_rd`) VALUES
(1, 0.00, 0.00, 500.00),
(2, 1910.00, 955.00, 600.00),
(3, 0.00, 0.00, 350.00),
(4, 0.00, 0.00, 0.00),
(5, 1050.50, 525.25, 450.00),
(6, 620.75, 0.00, 300.00);

-- -----------------------------------------------------------------------------
-- 4. SEEDS: Vehículos Verificados (Aprobados, Pendiente y Rechazado para QA)
-- -----------------------------------------------------------------------------
INSERT INTO `carpool_vehicles` (
    `id`, `user_id`, `brand`, `model`, `year`, `color`, `plate_number`,
    `seats_capacity`, `has_ac`, `license_doc_url`, `registration_doc_url`, `vehicle_photo_url`, `verification_status`, `rejection_reason`
) VALUES
(1, 2, 'Toyota', 'Corolla', 2021, 'Gris Plata', 'A948210', 4, 1, 'licencias/demo_licencia.webp', 'matriculas/demo_matricula.webp', 'vehiculos/corolla_gris.webp', 'approved', NULL),
(2, 4, 'Honda', 'CR-V', 2020, 'Blanco Perla', 'G512904', 4, 1, 'licencias/demo_licencia.webp', 'matriculas/demo_matricula.webp', 'vehiculos/crv_blanca.webp', 'pending', NULL),
(3, 5, 'Hyundai', 'Tucson', 2022, 'Azul Metálico', 'G623418', 4, 1, 'licencias/demo_licencia.webp', 'matriculas/demo_matricula.webp', 'vehiculos/tucson_azul.webp', 'approved', NULL),
(4, 6, 'Honda', 'Civic', 2019, 'Rojo Carmesí', 'A812390', 4, 1, 'licencias/demo_licencia.webp', 'matriculas/demo_matricula.webp', 'vehiculos/civic_rojo.webp', 'approved', NULL),
(5, 2, 'Toyota', 'Hilux', 2022, 'Plata', 'L410298', 4, 1, 'licencias/demo_licencia.webp', 'matriculas/demo_matricula.webp', 'vehiculos/hilux_plata.webp', 'approved', NULL),
(6, 6, 'Kia', 'Sportage', 2021, 'Negro', 'G590112', 4, 1, 'licencias/demo_licencia.webp', 'matriculas/demo_matricula.webp', 'vehiculos/kia_sportage_negra.webp', 'rejected', 'Foto de matrícula borrosa; favor subir imagen nítida.');

-- -----------------------------------------------------------------------------
-- 5. SEEDS: Viajes Programados en RD (6 rutas con fotos distintas)
-- -----------------------------------------------------------------------------
INSERT INTO `carpool_trips` (
    `id`, `driver_id`, `vehicle_id`, `origin_city`, `origin_landmark`,
    `destination_city`, `destination_landmark`, `waypoints`, `departure_datetime`,
    `is_recurring`, `recurring_days`, `total_seats`, `available_seats`,
    `base_price_per_seat`, `instant_booking`, `preferences`, `notes`, `status`
) VALUES
(
    1, 2, 1,
    'Santo Domingo', 'Plaza Lama 27 de Febrero esq. Winston Churchill',
    'Santiago de los Caballeros', 'Monumento a los Héroes de la Restauración',
    '[{"city":"Bonao","landmark":"Parada Jacaranda Autopista Duarte"},{"city":"La Vega","landmark":"Bomba Texaco Entrada La Vega"}]',
    DATE_ADD(NOW(), INTERVAL 1 DAY),
    1, '["MON","WED","FRI"]',
    3, 2, 1000.00, 1,
    '{"luggage":"Maleta mediana","pets":false,"smoking":false,"women_only":false,"children":false,"seniors":true}',
    'Salgo puntual por la Autopista Duarte. Aire acondicionado encendido y espacio para una maleta mediana por pasajero.',
    'open'
),
(
    2, 6, 4,
    'Santo Domingo', 'Agora Mall, Av. John F. Kennedy',
    'Bávaro - Punta Cana', 'Downtown Punta Cana (Coco Bongo)',
    '[{"city":"San Pedro de Macorís","landmark":"Entrada Autovía del Este"},{"city":"La Romana","landmark":"Multiplaza La Romana"}]',
    DATE_ADD(NOW(), INTERVAL 2 DAY),
    0, NULL,
    3, 2, 1200.00, 0,
    '{"luggage":"Mochila o carry-on","pets":false,"smoking":false,"women_only":false,"children":true,"seniors":true}',
    'Viaje directo por la Autovía del Coral en Honda Civic rojo. Peajes incluidos en el aporte del asiento.',
    'open'
),
(
    3, 5, 3,
    'Santiago de los Caballeros', 'PUCMM Autopista Duarte',
    'Puerto Plata', 'Malecón de Puerto Plata (Long Beach)',
    '[{"city":"Navarrete","landmark":"Cruce Principal"}]',
    DATE_ADD(NOW(), INTERVAL 3 DAY),
    1, '["SAT"]',
    3, 3, 550.00, 1,
    '{"luggage":"Equipaje ligero","pets":true,"smoking":false,"women_only":true,"children":true,"seniors":false}',
    'Trayecto exclusivo Solo Mujeres en Hyundai Tucson. Se aceptan mascotas pequeñas en transportadora.',
    'open'
),
(
    4, 2, 5,
    'Santo Domingo', 'Pintura / Prolongación 27 de Febrero',
    'Barahona', 'Malecón de Barahona',
    '[{"city":"Baní","landmark":"Parque Central"},{"city":"Azua","landmark":"Cruce de Azua"}]',
    DATE_SUB(NOW(), INTERVAL 1 DAY),
    0, NULL,
    3, 2, 950.00, 1,
    '{"luggage":"Maleta grande","pets":false,"smoking":false,"women_only":false,"children":false,"seniors":false}',
    'Ruta sur completada en Toyota Hilux doble cabina sin contratiempos.',
    'completed'
),
(
    5, 6, 4,
    'La Romana', 'Multiplaza La Romana',
    'Santo Domingo', 'Estación Metro Juan Bosch (27 de Febrero)',
    '[{"city":"San Pedro de Macorís","landmark":"Bomba Total Autovía"}]',
    DATE_ADD(NOW(), INTERVAL 4 DAY),
    1, '["MON","THU"]',
    3, 3, 650.00, 1,
    '{"luggage":"Mochila","pets":false,"smoking":false,"women_only":false,"children":false,"seniors":true}',
    'Regreso temprano a la capital. Acepto reserva instantánea.',
    'open'
),
(
    6, 5, 3,
    'Santo Domingo', 'Sambil Santo Domingo (Av. John F. Kennedy)',
    'Las Terrenas (Samaná)', 'Bulevar Turístico del Atlántico / Pueblo de los Pescadores',
    '[{"city":"Nagua","landmark":"Entrada Boulevard Samaná"}]',
    NOW(),
    0, NULL,
    3, 1, 1100.00, 1,
    '{"luggage":"Maleta mediana","pets":false,"smoking":false,"women_only":false,"children":true,"seniors":true}',
    'Viaje en curso rumbo a Samaná por la Autopista del Nordeste.',
    'in_progress'
);

-- -----------------------------------------------------------------------------
-- 6. SEEDS: Reservas Demo en múltiples estados + Chat + Monedero + Reseñas
-- -----------------------------------------------------------------------------
INSERT INTO `carpool_bookings` (
    `id`, `trip_id`, `passenger_id`, `seats_booked`,
    `base_subtotal`, `passenger_fee`, `driver_fee`, `platform_total_fee`,
    `passenger_total_paid`, `driver_net_payout`, `boarding_pin`, `pin_verified_at`,
    `payment_method`, `status`
) VALUES
(1, 1, 3, 1, 1000.00, 45.00, 45.00, 90.00, 1045.00, 955.00, '4829', NULL, 'online_card', 'confirmed'),
(2, 4, 3, 1, 950.00, 42.75, 42.75, 85.50, 992.75, 907.25, '7310', DATE_SUB(NOW(), INTERVAL 1 DAY), 'online_card', 'completed'),
(3, 2, 3, 1, 1200.00, 54.00, 54.00, 108.00, 1254.00, 1146.00, '5912', NULL, 'online_card', 'pending_approval'),
(4, 6, 3, 2, 2200.00, 99.00, 99.00, 198.00, 2299.00, 2101.00, '8403', NOW(), 'online_card', 'boarded'),
(5, 4, 5, 1, 950.00, 42.75, 42.75, 85.50, 992.75, 907.25, '3194', DATE_SUB(NOW(), INTERVAL 1 DAY), 'cash', 'completed'),
(6, 5, 4, 1, 650.00, 29.25, 29.25, 58.50, 679.25, 620.75, '2205', NULL, 'online_card', 'cancelled_by_passenger');

INSERT INTO `carpool_messages` (`booking_id`, `sender_id`, `message`) VALUES
(1, 3, 'Hola Mateo, confirmo que estaré 10 minutos antes frente a Plaza Lama.'),
(1, 2, 'Perfecto Camila, llevo el Corolla gris plata placa A948210. Al llegar me compartes tu PIN de 4 dígitos.'),
(4, 5, '¡Ya abordamos en Sambil! Rumbo a Las Terrenas con aire acondicionado.'),
(4, 3, 'Todo excelente, gracias por la puntualidad Valeria.');

INSERT INTO `carpool_wallet_tx` (`user_id`, `booking_id`, `tx_type`, `amount_rd`, `description`) VALUES
(2, 2, 'payout_released', 907.25, 'Pago neto liberado por viaje #4 completado (Santo Domingo -> Barahona)'),
(2, 1, 'payout_pending', 955.00, 'Pago neto retenido (95.5%) reserva confirmada #1'),
(2, NULL, 'prepaid_topup', 600.00, 'Recarga prepagada para aceptar reservas en efectivo'),
(5, 4, 'payout_pending', 2101.00, 'Pago neto retenido (95.5%) viaje #6 en curso'),
(6, 6, 'cancellation_comp', 429.75, 'Compensación por cancelación tardía reserva #6');

INSERT INTO `carpool_reviews` (`booking_id`, `reviewer_id`, `reviewed_user_id`, `role_reviewed`, `rating`, `comment`) VALUES
(2, 3, 2, 'driver', 5, 'Conductor muy puntual, vehículo Hilux impecable y conducción segura por la carretera del Sur.'),
(2, 2, 3, 'passenger', 5, 'Excelente pasajera, muy respetuosa y puntual en el punto de encuentro.'),
(5, 5, 2, 'driver', 5, 'Excelente experiencia compartiendo viaje hacia Barahona, aire frío y parada rápida en Baní.'),
(5, 2, 5, 'passenger', 5, 'Camila y Valeria fueron pasajeras ejemplares. 100% recomendadas.');
