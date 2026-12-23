-- =============================================================================
-- HappiCasaRD · Banco de Ideas RD - Esquema de Base de Datos (MariaDB / MySQL)
-- =============================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `banco_ideas_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `banco_ideas_db`;

-- 1. Geografía Oficial de República Dominicana (32 Provincias y 85 Municipios)
CREATE TABLE IF NOT EXISTS `provincias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(80) NOT NULL,
    `region` VARCHAR(60) NOT NULL,
    `codigo_iso` VARCHAR(10) NOT NULL,
    `lat` DECIMAL(10,7) NULL,
    `lng` DECIMAL(10,7) NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_provincia_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `municipios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `provincia_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `es_cabecera` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_mun_prov` (`provincia_id`),
    CONSTRAINT `fk_bi_mun_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Usuarios y Perfiles Enriquecidos
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(120) NOT NULL,
    `telefono` VARCHAR(20) NOT NULL,
    `avatar` VARCHAR(255) NULL,
    `rol` ENUM('miembro', 'admin') NOT NULL DEFAULT 'miembro',
    `provincia_id` INT UNSIGNED NULL,
    `municipio_id` INT UNSIGNED NULL,
    `areas_interes` VARCHAR(255) NULL,
    `habilidades` VARCHAR(255) NULL,
    `biografia` TEXT NULL,
    `verificado` TINYINT(1) NOT NULL DEFAULT 0,
    `estado` ENUM('activo', 'suspendido') NOT NULL DEFAULT 'activo',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_bi_usuario_tel` (`telefono`),
    KEY `idx_bi_user_prov` (`provincia_id`),
    CONSTRAINT `fk_bi_user_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_bi_user_mun` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Códigos OTP de Acceso vía WhatsApp
CREATE TABLE IF NOT EXISTS `usuarios_otp` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `telefono` VARCHAR(20) NOT NULL,
    `codigo_otp` VARCHAR(10) NOT NULL,
    `intentos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `usado` TINYINT(1) NOT NULL DEFAULT 0,
    `expira_en` DATETIME NOT NULL,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_bi_otp_tel` (`telefono`, `usado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Categorías Oficiales (6) y Subcategorías
CREATE TABLE IF NOT EXISTS `categorias_ideas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `codigo` CHAR(1) NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `icono` VARCHAR(60) NOT NULL DEFAULT 'lightbulb',
    `descripcion` VARCHAR(255) NOT NULL DEFAULT '',
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_bi_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subcategorias_ideas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `categoria_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_bi_sub_cat` (`categoria_id`),
    CONSTRAINT `fk_bi_sub_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_ideas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Ideas / Proyectos (Con Privacidad Granular + Sello SHA-256)
CREATE TABLE IF NOT EXISTS `ideas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario_id` INT UNSIGNED NOT NULL,
    `categoria_id` INT UNSIGNED NOT NULL,
    `subcategoria_id` INT UNSIGNED NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(160) NOT NULL,
    `slug` VARCHAR(180) NOT NULL,
    `descripcion_general` TEXT NOT NULL,
    `problema_resuelve` TEXT NOT NULL,
    `solucion_propuesta` TEXT NOT NULL,
    `visibility_mode` ENUM('resumen_publico', 'abierta_completa') NOT NULL DEFAULT 'resumen_publico',
    `necesidades_trueque` VARCHAR(255) NULL,
    `estado_desarrollo` ENUM(
        'idea_inicial',
        'en_desarrollo',
        'buscando_colaboradores',
        'buscando_asesoramiento',
        'buscando_patrocinadores',
        'en_ejecucion',
        'completado'
    ) NOT NULL DEFAULT 'idea_inicial',
    `es_destacada` TINYINT(1) NOT NULL DEFAULT 0,
    `estado_moderacion` ENUM('aprobada', 'pendiente', 'rechazada') NOT NULL DEFAULT 'aprobada',
    `votos_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `colaboraciones_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `aviso_legal_aceptado` TINYINT(1) NOT NULL DEFAULT 1,
    `idea_hash` CHAR(64) NOT NULL,
    `hash_timestamp` DATETIME NOT NULL,
    `imagen_portada` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_bi_idea_slug` (`slug`),
    KEY `idx_bi_idea_cat` (`categoria_id`),
    KEY `idx_bi_idea_prov` (`provincia_id`, `municipio_id`),
    KEY `idx_bi_idea_estado` (`estado_desarrollo`, `estado_moderacion`),
    CONSTRAINT `fk_bi_idea_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bi_idea_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_ideas` (`id`),
    CONSTRAINT `fk_bi_idea_sub` FOREIGN KEY (`subcategoria_id`) REFERENCES `subcategorias_ideas` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_bi_idea_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`),
    CONSTRAINT `fk_bi_idea_mun` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Adjuntos de Ideas (Públicos o Privados para Colaboradores Aprobados)
CREATE TABLE IF NOT EXISTS `idea_adjuntos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `idea_id` INT UNSIGNED NOT NULL,
    `nombre_original` VARCHAR(180) NOT NULL,
    `archivo_ruta` VARCHAR(255) NOT NULL,
    `tipo_mime` VARCHAR(80) NOT NULL,
    `es_privado` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_bi_adj_idea` (`idea_id`),
    CONSTRAINT `fk_bi_adj_idea` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Votos / Apoyo Único por Usuario
CREATE TABLE IF NOT EXISTS `idea_votos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `idea_id` INT UNSIGNED NOT NULL,
    `usuario_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_bi_voto` (`idea_id`, `usuario_id`),
    CONSTRAINT `fk_bi_voto_idea` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bi_voto_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Solicitudes de Colaboración Estructurada (5 Intenciones Cerradas)
CREATE TABLE IF NOT EXISTS `idea_colaboraciones` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `idea_id` INT UNSIGNED NOT NULL,
    `usuario_id` INT UNSIGNED NOT NULL,
    `intencion` ENUM(
        'me_interesa',
        'colaborar_desarrollo',
        'aportar_conocimientos',
        'ofrecer_asesoramiento',
        'patrocinar_invertir'
    ) NOT NULL,
    `mensaje` TEXT NOT NULL,
    `estado` ENUM('pendiente', 'aprobada', 'rechazada') NOT NULL DEFAULT 'pendiente',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_bi_col_idea` (`idea_id`, `estado`),
    KEY `idx_bi_col_user` (`usuario_id`),
    CONSTRAINT `fk_bi_col_idea` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bi_col_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Bitácora de Evolución del Proyecto
CREATE TABLE IF NOT EXISTS `idea_bitacora` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `idea_id` INT UNSIGNED NOT NULL,
    `usuario_id` INT UNSIGNED NOT NULL,
    `tipo_hito` ENUM('avance_logrado', 'necesidad_actual', 'objetivo_cumplido', 'proximo_paso') NOT NULL,
    `titulo` VARCHAR(140) NOT NULL,
    `detalle` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_bi_bit_idea` (`idea_id`),
    CONSTRAINT `fk_bi_bit_idea` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bi_bit_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Denuncias y Moderación
CREATE TABLE IF NOT EXISTS `idea_denuncias` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `idea_id` INT UNSIGNED NOT NULL,
    `usuario_id` INT UNSIGNED NOT NULL,
    `motivo` ENUM('plagio', 'fraude', 'contenido_enganoso', 'inapropiado', 'otro') NOT NULL,
    `detalle` TEXT NOT NULL,
    `estado` ENUM('pendiente', 'revisada', 'desestimada') NOT NULL DEFAULT 'pendiente',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_bi_den_idea` (`idea_id`, `estado`),
    CONSTRAINT `fk_bi_den_idea` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bi_den_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Tablas Base Fase 2 / Monetización Futura (Preparadas en Esquema)
CREATE TABLE IF NOT EXISTS `convocatorias_innovacion` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `titulo` VARCHAR(160) NOT NULL,
    `organizador` VARCHAR(120) NOT NULL,
    `categoria_id` INT UNSIGNED NULL,
    `premio_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `fecha_cierre` DATE NULL,
    `estado` ENUM('abierta', 'cerrada', 'borrador') NOT NULL DEFAULT 'borrador',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `espacios_patrocinados` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patrocinador` VARCHAR(120) NOT NULL,
    `titulo` VARCHAR(160) NOT NULL,
    `url_destino` VARCHAR(255) NOT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `salas_inversionistas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `idea_id` INT UNSIGNED NOT NULL,
    `inversor_usuario_id` INT UNSIGNED NOT NULL,
    `estado` ENUM('solicitada', 'activa', 'cerrada') NOT NULL DEFAULT 'solicitada',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_bi_sala_idea` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bi_sala_user` FOREIGN KEY (`inversor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
