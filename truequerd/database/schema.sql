-- =============================================================================
-- TruequeRD - Base de Datos Relacional Normalizada
-- Motor: MySQL 8.0+ / MariaDB 10.4+ (Compatible con XAMPP)
-- Charset: utf8mb4 / Collation: utf8mb4_unicode_ci
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `truequerd_db` 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE `truequerd_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `notificaciones`;
DROP TABLE IF EXISTS `ledger_trukes`;
DROP TABLE IF EXISTS `wallets`;
DROP TABLE IF EXISTS `envios_interprovinciales`;
DROP TABLE IF EXISTS `banners_publicidad`;
DROP TABLE IF EXISTS `solicitudes_destacados`;
DROP TABLE IF EXISTS `calificaciones_reputacion`;
DROP TABLE IF EXISTS `chat_mensajes`;
DROP TABLE IF EXISTS `propuestas_items`;
DROP TABLE IF EXISTS `propuestas_trueque`;
DROP TABLE IF EXISTS `publicaciones`;
DROP TABLE IF EXISTS `talentos_usuario`;
DROP TABLE IF EXISTS `usuarios_otp`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `zonas_seguras`;
DROP TABLE IF EXISTS `municipios`;
DROP TABLE IF EXISTS `provincias`;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 1. TABLA: provincias (32 Provincias de la República Dominicana)
-- -----------------------------------------------------------------------------
CREATE TABLE `provincias` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `region` ENUM(
        'Ozama / Gran Santo Domingo',
        'Cibao Norte',
        'Cibao Sur',
        'Cibao Nordeste',
        'Cibao Noroeste',
        'Valdesia',
        'El Valle',
        'Enriquillo',
        'Yuma',
        'Higuamo'
    ) NOT NULL,
    `codigo_iso` VARCHAR(10) NULL,
    `lat` DECIMAL(10,8) NULL,
    `lng` DECIMAL(11,8) NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    INDEX `idx_provincia_region` (`region`),
    INDEX `idx_provincia_activo` (`activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. TABLA: municipios (Municipios y Distritos de RD)
-- -----------------------------------------------------------------------------
CREATE TABLE `municipios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `provincia_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(100) NOT NULL,
    `es_cabecera` TINYINT(1) NOT NULL DEFAULT 0,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    INDEX `idx_municipio_provincia` (`provincia_id`),
    CONSTRAINT `fk_municipios_provincia` 
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. TABLA: zonas_seguras (Puntos seguros de encuentro predefinidos en RD)
-- -----------------------------------------------------------------------------
CREATE TABLE `zonas_seguras` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `direccion` VARCHAR(255) NOT NULL,
    `tipo` ENUM(
        'plaza_comercial',
        'metro_estacion',
        'teleferico_estacion',
        'supermercado',
        'espacio_publico_vigilado',
        'otro'
    ) NOT NULL DEFAULT 'plaza_comercial',
    `horario_recomendado` VARCHAR(100) NOT NULL DEFAULT '9:00 AM - 7:00 PM',
    `lat` DECIMAL(10,8) NULL,
    `lng` DECIMAL(11,8) NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    INDEX `idx_zonas_prov_muni` (`provincia_id`, `municipio_id`),
    CONSTRAINT `fk_zonas_provincia` 
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_zonas_municipio` 
        FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. TABLA: categorias (Bienes y Talentos de Economía Circular)
-- -----------------------------------------------------------------------------
CREATE TABLE `categorias` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `descripcion` TEXT NULL,
    `icono` VARCHAR(50) NOT NULL DEFAULT 'tag',
    `tipo_permitido` ENUM('bien', 'talento', 'ambos') NOT NULL DEFAULT 'ambos',
    `orden` INT NOT NULL DEFAULT 0,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    INDEX `idx_cat_tipo` (`tipo_permitido`, `activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. TABLA: usuarios (Identidad, KYC escalonado y reputación comunitaria)
-- -----------------------------------------------------------------------------
CREATE TABLE `usuarios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `telefono` VARCHAR(20) NOT NULL UNIQUE,
    `nombre` VARCHAR(120) NOT NULL,
    `email` VARCHAR(150) NULL UNIQUE,
    `password_hash` VARCHAR(255) NULL,
    `provincia_id` INT UNSIGNED NULL,
    `municipio_id` INT UNSIGNED NULL,
    `direccion_referencia` VARCHAR(255) NULL,
    `avatar` VARCHAR(255) NULL,
    `bio` TEXT NULL,
    `kyc_nivel` ENUM('nivel_1_telefono', 'nivel_2_identidad') NOT NULL DEFAULT 'nivel_1_telefono',
    `cedula_numero` VARCHAR(20) NULL UNIQUE,
    `cedula_foto_frontal` VARCHAR(255) NULL,
    `cedula_foto_reverso` VARCHAR(255) NULL,
    `kyc_estado` ENUM('no_iniciado', 'pendiente_revision', 'aprobado', 'rechazado') NOT NULL DEFAULT 'no_iniciado',
    `kyc_motivo_rechazo` TEXT NULL,
    `kyc_aprobado_en` DATETIME NULL,
    `reputacion_puntos` INT NOT NULL DEFAULT 100,
    `calificacion_promedio` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
    `total_calificaciones` INT UNSIGNED NOT NULL DEFAULT 0,
    `total_trueques_completados` INT UNSIGNED NOT NULL DEFAULT 0,
    `impacto_articulos_reutilizados` INT UNSIGNED NOT NULL DEFAULT 0,
    `impacto_kg_reutilizados` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    `rol` ENUM('usuario', 'comercio_b2b', 'moderador', 'admin') NOT NULL DEFAULT 'usuario',
    `es_comercio_b2b` TINYINT(1) NOT NULL DEFAULT 0,
    `nombre_comercio` VARCHAR(150) NULL,
    `rnc_comercio` VARCHAR(20) NULL,
    `b2b_slug` VARCHAR(160) NULL UNIQUE,
    `b2b_categoria` VARCHAR(100) NULL,
    `b2b_horario` VARCHAR(150) NULL,
    `b2b_whatsapp` VARCHAR(25) NULL,
    `b2b_estado` ENUM('no_solicitado', 'pendiente_revision', 'aprobado', 'rechazado') NOT NULL DEFAULT 'no_solicitado',
    `b2b_motivo_rechazo` TEXT NULL,
    `b2b_aprobado_en` DATETIME NULL,
    `estado` ENUM('activo', 'suspendido', 'bloqueado') NOT NULL DEFAULT 'activo',
    `ultimo_acceso` DATETIME NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_usuarios_prov_muni` (`provincia_id`, `municipio_id`),
    INDEX `idx_usuarios_estado` (`estado`),
    INDEX `idx_usuarios_kyc` (`kyc_nivel`, `kyc_estado`),
    CONSTRAINT `fk_usuarios_provincia` 
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_usuarios_municipio` 
        FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. TABLA: usuarios_otp (Acceso resiliente sin passwords vía WhatsApp)
-- -----------------------------------------------------------------------------
CREATE TABLE `usuarios_otp` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `telefono` VARCHAR(20) NOT NULL,
    `codigo_otp` VARCHAR(6) NOT NULL,
    `intentos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `expira_en` DATETIME NOT NULL,
    `usado` TINYINT(1) NOT NULL DEFAULT 0,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_otp_validar` (`telefono`, `codigo_otp`, `usado`, `expira_en`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. TABLA: talentos_usuario (Portafolio de oficios y talentos certificados)
-- -----------------------------------------------------------------------------
CREATE TABLE `talentos_usuario` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `categoria_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(150) NOT NULL,
    `descripcion` TEXT NOT NULL,
    `experiencia_anios` INT UNSIGNED NOT NULL DEFAULT 1,
    `tarifa_referencial_rd` DECIMAL(10,2) NULL,
    `tarifa_referencial_trukes` DECIMAL(10,2) NULL,
    `certificado` TINYINT(1) NOT NULL DEFAULT 0,
    `certificacion_detalles` TEXT NULL,
    `total_intercambios` INT UNSIGNED NOT NULL DEFAULT 0,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_talento_cat` (`categoria_id`),
    CONSTRAINT `fk_talentos_usuario` 
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_talentos_categoria` 
        FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 8. TABLA: publicaciones (Ofertas de Bienes y Talentos/Servicios)
-- -----------------------------------------------------------------------------
CREATE TABLE `publicaciones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `tipo` ENUM('bien', 'talento', 'donacion', 'voluntariado') NOT NULL,
    `intencion` ENUM('ofrecer', 'necesito') NOT NULL DEFAULT 'ofrecer',
    `categoria_id` INT UNSIGNED NOT NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(200) NOT NULL,
    `descripcion` TEXT NOT NULL,
    `que_busco_a_cambio` TEXT NOT NULL,
    `estado_bien` ENUM(
        'nuevo',
        'como_nuevo',
        'buen_estado',
        'detalles_leves',
        'para_reparar_piezas',
        'no_aplica'
    ) NOT NULL DEFAULT 'buen_estado',
    `valor_estimado_rd` DECIMAL(10,2) NULL,
    `valor_estimado_trukes` DECIMAL(10,2) NULL,
    `peso_estimado_kg` DECIMAL(6,2) NOT NULL DEFAULT 1.00,
    `imagen_principal` VARCHAR(255) NOT NULL,
    `imagenes_galeria` JSON NULL,
    `permite_trueque_mixto` TINYINT(1) NOT NULL DEFAULT 1,
    `disponible_hoy` TINYINT(1) NOT NULL DEFAULT 0,
    `destacada_hasta` DATETIME NULL,
    `visualizaciones` INT UNSIGNED NOT NULL DEFAULT 0,
    `estado` ENUM(
        'activa',
        'pausada',
        'en_negociacion',
        'completada',
        'eliminada'
    ) NOT NULL DEFAULT 'activa',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_pub_geoloc` (`provincia_id`, `municipio_id`, `estado`),
    INDEX `idx_pub_tipo_cat` (`tipo`, `categoria_id`, `estado`),
    INDEX `idx_pub_destacada` (`disponible_hoy`, `destacada_hasta`, `estado`),
    CONSTRAINT `fk_pub_usuario` 
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pub_categoria` 
        FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_pub_provincia` 
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_pub_municipio` 
        FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 9. TABLA: propuestas_trueque (Motor de ofertas: 100% trueque o mixto)
-- -----------------------------------------------------------------------------
CREATE TABLE `propuestas_trueque` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `codigo_propuesta` VARCHAR(20) NOT NULL UNIQUE,
    `publicacion_objetivo_id` INT UNSIGNED NOT NULL,
    `usuario_proponente_id` INT UNSIGNED NOT NULL,
    `usuario_receptor_id` INT UNSIGNED NOT NULL,
    `tipo_propuesta` ENUM('100_trueque', 'mixto', 'trukes') NOT NULL DEFAULT '100_trueque',
    `monto_diferencia_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `monto_trukes` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `quien_paga_diferencia` ENUM('proponente', 'receptor', 'ninguno') NOT NULL DEFAULT 'ninguno',
    `mensaje_inicial` TEXT NOT NULL,
    `estado` ENUM(
        'pendiente',
        'en_negociacion',
        'aceptada',
        'rechazada',
        'cancelada',
        'completada'
    ) NOT NULL DEFAULT 'pendiente',
    `zona_segura_id` INT UNSIGNED NULL,
    `fecha_encuentro` DATETIME NULL,
    `pin_cierre` VARCHAR(6) NULL,
    `qr_token` VARCHAR(64) NULL,
    `pin_validado_en` DATETIME NULL,
    `cancelado_por` INT UNSIGNED NULL,
    `motivo_cancelacion` TEXT NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_propuestas_usuarios` (`usuario_proponente_id`, `usuario_receptor_id`, `estado`),
    INDEX `idx_propuestas_codigo` (`codigo_propuesta`),
    CONSTRAINT `fk_prop_pub_obj` 
        FOREIGN KEY (`publicacion_objetivo_id`) REFERENCES `publicaciones` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_prop_proponente` 
        FOREIGN KEY (`usuario_proponente_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_prop_receptor` 
        FOREIGN KEY (`usuario_receptor_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_prop_zona_segura` 
        FOREIGN KEY (`zona_segura_id`) REFERENCES `zonas_seguras` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_prop_cancelador` 
        FOREIGN KEY (`cancelado_por`) REFERENCES `usuarios` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 10. TABLA: propuestas_items (Items ofrecidos por el proponente)
-- -----------------------------------------------------------------------------
CREATE TABLE `propuestas_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `propuesta_id` INT UNSIGNED NOT NULL,
    `publicacion_ofrecida_id` INT UNSIGNED NOT NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_pitems_propuesta` (`propuesta_id`),
    CONSTRAINT `fk_pitems_propuesta` 
        FOREIGN KEY (`propuesta_id`) REFERENCES `propuestas_trueque` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pitems_publicacion` 
        FOREIGN KEY (`publicacion_ofrecida_id`) REFERENCES `publicaciones` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 11. TABLA: chat_mensajes (Chat interno seguro en tiempo real)
-- -----------------------------------------------------------------------------
CREATE TABLE `chat_mensajes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `propuesta_id` INT UNSIGNED NOT NULL,
    `emisor_id` INT UNSIGNED NOT NULL,
    `receptor_id` INT UNSIGNED NOT NULL,
    `mensaje` TEXT NOT NULL,
    `tipo_mensaje` ENUM(
        'texto',
        'proposicion_zona_segura',
        'cambio_oferta',
        'sistema'
    ) NOT NULL DEFAULT 'texto',
    `zona_segura_propuesta_id` INT UNSIGNED NULL,
    `leido` TINYINT(1) NOT NULL DEFAULT 0,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_chat_propuesta_tiempo` (`propuesta_id`, `creado_en`),
    INDEX `idx_chat_receptor_leido` (`receptor_id`, `leido`),
    CONSTRAINT `fk_chat_propuesta` 
        FOREIGN KEY (`propuesta_id`) REFERENCES `propuestas_trueque` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_chat_emisor` 
        FOREIGN KEY (`emisor_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_chat_receptor` 
        FOREIGN KEY (`receptor_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_chat_zona_propuesta` 
        FOREIGN KEY (`zona_segura_propuesta_id`) REFERENCES `zonas_seguras` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 12. TABLA: calificaciones_reputacion (Puntos de confianza e impacto ecológico)
-- -----------------------------------------------------------------------------
CREATE TABLE `calificaciones_reputacion` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `propuesta_id` INT UNSIGNED NOT NULL,
    `calificador_id` INT UNSIGNED NOT NULL,
    `calificado_id` INT UNSIGNED NOT NULL,
    `puntuacion` TINYINT UNSIGNED NOT NULL, -- 1 a 5
    `puntualidad` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `veracidad_producto` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `talento_validado` TINYINT(1) NOT NULL DEFAULT 0,
    `comentario` TEXT NULL,
    `puntos_confianza_sumados` INT NOT NULL DEFAULT 10,
    `kg_sustentables_sumados` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_calif_propuesta_usuario` (`propuesta_id`, `calificador_id`),
    INDEX `idx_calif_calificado` (`calificado_id`),
    CONSTRAINT `fk_calif_propuesta` 
        FOREIGN KEY (`propuesta_id`) REFERENCES `propuestas_trueque` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_calif_calificador` 
        FOREIGN KEY (`calificador_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_calif_calificado` 
        FOREIGN KEY (`calificado_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 13. TABLA: solicitudes_destacados (Fase 1 - M2: Impulsor / "Disponible Hoy")
-- -----------------------------------------------------------------------------
CREATE TABLE `solicitudes_destacados` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `publicacion_id` INT UNSIGNED NOT NULL,
    `usuario_id` INT UNSIGNED NOT NULL,
    `dias_duracion` INT NOT NULL DEFAULT 3,
    `monto_rd` DECIMAL(10,2) NOT NULL DEFAULT 150.00,
    `metodo_pago` ENUM('transferencia_bancaria', 'tarjeta', 'trukes') NOT NULL DEFAULT 'transferencia_bancaria',
    `comprobante_imagen` VARCHAR(255) NULL,
    `referencia_pago` VARCHAR(100) NULL,
    `estado` ENUM('pendiente', 'aprobado', 'rechazado') NOT NULL DEFAULT 'pendiente',
    `aprobado_por` INT UNSIGNED NULL,
    `notas_admin` TEXT NULL,
    `activado_en` DATETIME NULL,
    `vence_en` DATETIME NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_dest_estado` (`estado`),
    CONSTRAINT `fk_dest_publicacion` 
        FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_dest_usuario` 
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_dest_admin` 
        FOREIGN KEY (`aprobado_por`) REFERENCES `usuarios` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 14. TABLA: banners_publicidad (Fase 2 - M3: Publicidad Local Hipersegmentada)
-- -----------------------------------------------------------------------------
CREATE TABLE `banners_publicidad` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `anunciante_nombre` VARCHAR(150) NOT NULL,
    `titulo` VARCHAR(150) NOT NULL,
    `imagen_desktop` VARCHAR(255) NOT NULL,
    `imagen_mobile` VARCHAR(255) NULL,
    `enlace_url` VARCHAR(255) NOT NULL,
    `posicion` ENUM('top_catalogo', 'sidebar_catalogo', 'entre_publicaciones', 'footer') NOT NULL DEFAULT 'top_catalogo',
    `provincia_id` INT UNSIGNED NULL,
    `municipio_id` INT UNSIGNED NULL,
    `categoria_id` INT UNSIGNED NULL,
    `impresiones` INT UNSIGNED NOT NULL DEFAULT 0,
    `clicks` INT UNSIGNED NOT NULL DEFAULT 0,
    `fecha_inicio` DATE NOT NULL,
    `fecha_fin` DATE NOT NULL,
    `activo` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_banners_segmentacion` (`provincia_id`, `categoria_id`, `activo`),
    CONSTRAINT `fk_banners_provincia` 
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_banners_municipio` 
        FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_banners_categoria` 
        FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 15. TABLA: envios_interprovinciales (Fase 2 - M4: Logística Interprovincial)
-- -----------------------------------------------------------------------------
CREATE TABLE `envios_interprovinciales` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `propuesta_id` INT UNSIGNED NOT NULL,
    `empresa_transporte` ENUM(
        'caribe_tours',
        'metro_pac',
        'vimenpaq',
        'bm_cargo',
        'aptpra',
        'otro'
    ) NOT NULL DEFAULT 'caribe_tours',
    `numero_guia` VARCHAR(100) NOT NULL,
    `sucursal_origen` VARCHAR(150) NOT NULL,
    `sucursal_destino` VARCHAR(150) NOT NULL,
    `remitente_id` INT UNSIGNED NOT NULL,
    `destinatario_id` INT UNSIGNED NOT NULL,
    `costo_envio_rd` DECIMAL(10,2) NULL,
    `quien_paga_envio` ENUM('remitente', 'destinatario', 'mitad_y_mitad') NOT NULL DEFAULT 'destinatario',
    `foto_comprobante_guia` VARCHAR(255) NULL,
    `estado_envio` ENUM(
        'guia_registrada',
        'en_transito',
        'disponible_sucursal',
        'recibido_y_verificado'
    ) NOT NULL DEFAULT 'guia_registrada',
    `observaciones` TEXT NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_envio_guia` (`numero_guia`),
    CONSTRAINT `fk_envio_propuesta` 
        FOREIGN KEY (`propuesta_id`) REFERENCES `propuestas_trueque` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_envio_remitente` 
        FOREIGN KEY (`remitente_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_envio_destinatario` 
        FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 16. TABLA: wallets (Fase 3 - M5: Moneda Comunitaria "Trukes")
-- -----------------------------------------------------------------------------
CREATE TABLE `wallets` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL UNIQUE,
    `saldo_trukes` DECIMAL(12,2) NOT NULL DEFAULT 50.00,
    `saldo_bloqueado` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_ingresado_historico` DECIMAL(12,2) NOT NULL DEFAULT 50.00,
    `total_gastado_historico` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `bloqueado` TINYINT(1) NOT NULL DEFAULT 0,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_wallets_usuario` 
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 17. TABLA: ledger_trukes (Fase 3 - M5: Libro Mayor Inmutable de Doble Partida)
-- -----------------------------------------------------------------------------
CREATE TABLE `ledger_trukes` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transaccion_hash` VARCHAR(64) NOT NULL UNIQUE,
    `tipo_movimiento` ENUM(
        'bono_registro',
        'trueque_directo',
        'trueque_triangular',
        'compra_paquete_trukes',
        'comision_plataforma',
        'reembolso',
        'ajuste_admin'
    ) NOT NULL,
    `wallet_origen_id` INT UNSIGNED NULL,
    `wallet_destino_id` INT UNSIGNED NULL,
    `monto` DECIMAL(12,2) NOT NULL,
    `comision_plataforma_5pct` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `referencia_tipo` VARCHAR(50) NULL,
    `referencia_id` INT UNSIGNED NULL,
    `descripcion` VARCHAR(255) NOT NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ledger_wallets` (`wallet_origen_id`, `wallet_destino_id`, `creado_en`),
    INDEX `idx_ledger_hash` (`transaccion_hash`),
    CONSTRAINT `fk_ledger_origen` 
        FOREIGN KEY (`wallet_origen_id`) REFERENCES `wallets` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_ledger_destino` 
        FOREIGN KEY (`wallet_destino_id`) REFERENCES `wallets` (`id`) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 18. TABLA: notificaciones (Notificaciones internas y de actividad PWA)
-- -----------------------------------------------------------------------------
CREATE TABLE `notificaciones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(150) NOT NULL,
    `mensaje` TEXT NOT NULL,
    `enlace` VARCHAR(255) NULL,
    `tipo` ENUM('propuesta', 'chat', 'kyc', 'sistema', 'reputacion') NOT NULL DEFAULT 'sistema',
    `leido` TINYINT(1) NOT NULL DEFAULT 0,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_notif_usuario_leido` (`usuario_id`, `leido`),
    CONSTRAINT `fk_notif_usuario` 
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) 
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
