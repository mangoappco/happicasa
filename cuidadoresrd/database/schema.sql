-- =============================================================================
-- HappiCasaRD · CuidadoresRD - Esquema de Base de Datos (Fases 1, 2 y 3)
-- Motor: InnoDB | Charset: utf8mb4_unicode_ci
-- =============================================================================
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `care_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `care_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `homenajes_aniversarios`;
DROP TABLE IF EXISTS `homenajes_disenos`;
DROP TABLE IF EXISTS `homenajes_insumos`;
DROP TABLE IF EXISTS `homenajes_evaluaciones`;
DROP TABLE IF EXISTS `homenajes_muro`;
DROP TABLE IF EXISTS `solicitudes_servicio`;
DROP TABLE IF EXISTS `proveedores_paquetes`;
DROP TABLE IF EXISTS `proveedores_perfil`;
DROP TABLE IF EXISTS `service_packages`;
DROP TABLE IF EXISTS `usuarios_otp`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `municipios`;
DROP TABLE IF EXISTS `provincias`;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 1. TERRITORIO RD: provincias y municipios
-- -----------------------------------------------------------------------------
CREATE TABLE `provincias` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `region` VARCHAR(100) NOT NULL,
    `codigo_iso` VARCHAR(10) NOT NULL,
    `lat` DECIMAL(10,7) NULL,
    `lng` DECIMAL(10,7) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `municipios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `provincia_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(120) NOT NULL,
    `es_cabecera` TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT `fk_care_muni_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. USUARIOS Y AUTENTICACIÓN WHATSAPP OTP
-- -----------------------------------------------------------------------------
CREATE TABLE `usuarios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `telefono` VARCHAR(25) NOT NULL UNIQUE,
    `nombre` VARCHAR(120) NOT NULL,
    `email` VARCHAR(150) NULL,
    `provincia_id` INT UNSIGNED NULL,
    `municipio_id` INT UNSIGNED NULL,
    `direccion_referencia` VARCHAR(255) NULL,
    `bio` TEXT NULL,
    `avatar` VARCHAR(255) NULL,
    `rol` ENUM('familia', 'proveedor', 'admin') NOT NULL DEFAULT 'familia',
    `estado` ENUM('activo', 'suspendido') NOT NULL DEFAULT 'activo',
    `ultimo_login` DATETIME NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_care_user_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_care_user_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `usuarios_otp` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `telefono` VARCHAR(25) NOT NULL,
    `codigo_otp` VARCHAR(10) NOT NULL,
    `intentos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `expira_en` DATETIME NOT NULL,
    `usado` TINYINT(1) NOT NULL DEFAULT 0,
    `ip_solicitud` VARCHAR(45) NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_care_otp_tel` (`telefono`, `usado`, `expira_en`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. LOS 5 NIVELES DE SERVICIO (service_packages)
-- Nivel 5 (Legado y Homenaje) tiene visible_on_main = 0 por regla de UX.
-- -----------------------------------------------------------------------------
CREATE TABLE `service_packages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nivel` TINYINT UNSIGNED NOT NULL UNIQUE,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `nombre` VARCHAR(120) NOT NULL,
    `subtitulo` VARCHAR(180) NOT NULL,
    `descripcion` TEXT NOT NULL,
    `servicios_incluidos` TEXT NOT NULL,
    `tarifa_base_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tarifa_max_rd` DECIMAL(10,2) NULL,
    `modalidad_tarifa` ENUM('hora', 'turno', 'dia', 'semana', 'evaluacion') NOT NULL DEFAULT 'turno',
    `horario_referencia` VARCHAR(120) NOT NULL,
    `requiere_licencia_clinica` TINYINT(1) NOT NULL DEFAULT 0,
    `permite_calendario` TINYINT(1) NOT NULL DEFAULT 0,
    `visible_on_main` TINYINT(1) NOT NULL DEFAULT 1,
    `icono` VARCHAR(60) NOT NULL DEFAULT 'medical_services',
    `imagen_portada` VARCHAR(255) NULL,
    `opciones_detalle` TEXT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. PERFILES DE PROVEEDORES Y POSICIONAMIENTO HÍBRIDO POR PAQUETES
-- -----------------------------------------------------------------------------
CREATE TABLE `proveedores_perfil` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL UNIQUE,
    `titulo_profesional` VARCHAR(160) NOT NULL,
    `slug` VARCHAR(180) NOT NULL UNIQUE,
    `especialidad_clinica` VARCHAR(140) NOT NULL,
    `biografia` TEXT NOT NULL,
    `anos_experiencia` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `disponible_hoy` TINYINT(1) NOT NULL DEFAULT 1,
    `disponible_24_7` TINYINT(1) NOT NULL DEFAULT 0,
    `categoria_nivel5` ENUM('ninguna', 'tanatologo', 'transportista', 'gestor_legal', 'coordinador_duelo', 'aliado_insumos') NOT NULL DEFAULT 'ninguna',
    `foto_portada` VARCHAR(255) NULL,
    `cedula_numero` VARCHAR(20) NOT NULL,
    `cedula_foto_frontal` VARCHAR(255) NOT NULL,
    `cedula_foto_reverso` VARCHAR(255) NOT NULL,
    `licencia_clinica_numero` VARCHAR(80) NULL,
    `licencia_clinica_foto` VARCHAR(255) NULL,
    `verificacion_estado` ENUM('pendiente_revision', 'aprobado', 'rechazado') NOT NULL DEFAULT 'pendiente_revision',
    `verificacion_motivo_rechazo` TEXT NULL,
    `verificado_en` DATETIME NULL,
    `calificacion_promedio` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_care_prov_estado` (`verificacion_estado`),
    CONSTRAINT `fk_care_prov_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `proveedores_paquetes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `proveedor_id` INT UNSIGNED NOT NULL,
    `package_id` INT UNSIGNED NOT NULL,
    `usa_tarifa_sugerida` TINYINT(1) NOT NULL DEFAULT 1,
    `tarifa_personalizada_rd` DECIMAL(10,2) NULL,
    `modalidad_personalizada` ENUM('hora', 'visita', 'turno', 'dia', 'semana', 'servicio') NOT NULL DEFAULT 'turno',
    `subtipo_servicio` VARCHAR(60) NULL,
    UNIQUE KEY `uq_prov_pkg` (`proveedor_id`, `package_id`),
    CONSTRAINT `fk_pp_prov` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores_perfil` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pp_pkg` FOREIGN KEY (`package_id`) REFERENCES `service_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. SOLICITUDES DE SERVICIO FAMILIAR Y LIQUIDACIÓN TRANSPARENTE (9% / 91%)
-- -----------------------------------------------------------------------------
CREATE TABLE `solicitudes_servicio` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NULL,
    `package_id` INT UNSIGNED NOT NULL,
    `proveedor_id` INT UNSIGNED NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `nombre_solicitante` VARCHAR(120) NOT NULL,
    `telefono_contacto` VARCHAR(25) NOT NULL,
    `fecha_servicio` DATE NULL,
    `hora_inicio` VARCHAR(20) NULL,
    `cantidad_unidades` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    `subtipo_servicio` VARCHAR(60) NULL,
    `es_familia_activa` TINYINT(1) NOT NULL DEFAULT 0,
    `subtotal_rd` DECIMAL(10,2) NOT NULL,
    `descuento_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `pago_familia_rd` DECIMAL(10,2) NOT NULL,
    `retencion_plataforma_rd` DECIMAL(10,2) NOT NULL,
    `pago_proveedor_rd` DECIMAL(10,2) NOT NULL,
    `detalles_caso` TEXT NOT NULL,
    `estado` ENUM('pendiente', 'en_revision', 'asignada', 'completada', 'cancelada') NOT NULL DEFAULT 'pendiente',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_sol_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_sol_pkg` FOREIGN KEY (`package_id`) REFERENCES `service_packages` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_sol_prov_p` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores_perfil` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_sol_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_sol_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. FASE 2: NIVEL 5 — LEGADO Y HOMENAJE (Muro RD$ 0 + Evaluación Previa)
-- -----------------------------------------------------------------------------
CREATE TABLE `homenajes_muro` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NULL,
    `nombre_homenajeado` VARCHAR(140) NOT NULL,
    `fechas_vida` VARCHAR(80) NOT NULL,
    `relacion_familiar` VARCHAR(80) NOT NULL,
    `dedicatoria` TEXT NOT NULL,
    `provincia_id` INT UNSIGNED NULL,
    `estado` ENUM('pendiente', 'publicado', 'rechazado') NOT NULL DEFAULT 'pendiente',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_hm_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_hm_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `homenajes_evaluaciones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NULL,
    `nombre_solicitante` VARCHAR(120) NOT NULL,
    `telefono_contacto` VARCHAR(25) NOT NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `tipo_acompanamiento` ENUM('paliativo_hogar', 'ceremonia_despedida', 'acompanamiento_integral') NOT NULL DEFAULT 'paliativo_hogar',
    `es_familia_activa` TINYINT(1) NOT NULL DEFAULT 0,
    `tarifa_referencia_rd` DECIMAL(10,2) NOT NULL DEFAULT 8000.00,
    `descuento_preferencial_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total_estimado_rd` DECIMAL(10,2) NOT NULL DEFAULT 8000.00,
    `detalles_necesidad` TEXT NOT NULL,
    `estado` ENUM('en_analisis', 'aprobado_preferencial', 'cerrado') NOT NULL DEFAULT 'en_analisis',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_he_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_he_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_he_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. NIVEL 5 EXPANDIDO: CATÁLOGO DE ATAÚDES/URNAS, DESPEDIDAS A MEDIDA Y ANIVERSARIOS
-- -----------------------------------------------------------------------------
CREATE TABLE `homenajes_insumos` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `titulo` VARCHAR(160) NOT NULL,
    `tipo` ENUM('ataud_pintado', 'ataud_ecologico', 'urna_biodegradable', 'urna_artesanal', 'montaje_velacion') NOT NULL,
    `descripcion` TEXT NOT NULL,
    `tematica_ejemplo` VARCHAR(200) NULL,
    `provincia_id` INT UNSIGNED NULL,
    `entrega_inmediata` TINYINT(1) NOT NULL DEFAULT 1,
    `permite_personalizacion` TINYINT(1) NOT NULL DEFAULT 1,
    `precio_referencial_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT `fk_hi_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `homenajes_disenos` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NULL,
    `nombre_solicitante` VARCHAR(120) NOT NULL,
    `telefono_contacto` VARCHAR(25) NOT NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `estilo_despedida` ENUM('intima_hogar', 'naturaleza_espacio', 'celebracion_vida', 'tradicional_espiritual') NOT NULL,
    `insumo_id` INT UNSIGNED NULL,
    `personalizacion_ataud` TEXT NULL,
    `servicios_requeridos` TEXT NOT NULL,
    `urgencia` ENUM('inmediata_24_7', 'programada') NOT NULL DEFAULT 'programada',
    `es_familia_activa` TINYINT(1) NOT NULL DEFAULT 0,
    `tarifa_base_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `descuento_preferencial_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total_estimado_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `detalles_adicionales` TEXT NULL,
    `estado` ENUM('en_analisis', 'coordinado', 'completado') NOT NULL DEFAULT 'en_analisis',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_hd_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_hd_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_hd_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_hd_ins` FOREIGN KEY (`insumo_id`) REFERENCES `homenajes_insumos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `homenajes_aniversarios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NULL,
    `nombre_solicitante` VARCHAR(120) NOT NULL,
    `telefono_contacto` VARCHAR(25) NOT NULL,
    `nombre_homenajeado` VARCHAR(140) NOT NULL,
    `fecha_aniversario` DATE NOT NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `lugar_encuentro` ENUM('hogar', 'espacio_significativo', 'iglesia_capilla') NOT NULL DEFAULT 'hogar',
    `tono_ceremonia` ENUM('recogido', 'celebratorio') NOT NULL DEFAULT 'recogido',
    `servicios_aniversario` TEXT NOT NULL,
    `canciones_detalles` TEXT NULL,
    `es_familia_activa` TINYINT(1) NOT NULL DEFAULT 0,
    `estado` ENUM('pendiente', 'coordinado', 'completado') NOT NULL DEFAULT 'pendiente',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_ha_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_ha_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_ha_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
