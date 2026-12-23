-- =============================================================================
-- AmorPeludo - Esquema Completo de Base de Datos (Fases 1 a 4)
-- Motor: InnoDB | Charset: utf8mb4_unicode_ci
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `amorpeludo_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `amorpeludo_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `donaciones_centros`;
DROP TABLE IF EXISTS `centros_veterinarios_metas`;
DROP TABLE IF EXISTS `guias_cuidados`;
DROP TABLE IF EXISTS `alertas_rescate`;
DROP TABLE IF EXISTS `brigada_vial_reportes`;
DROP TABLE IF EXISTS `organizaciones`;
DROP TABLE IF EXISTS `adopciones_solicitudes`;
DROP TABLE IF EXISTS `adopciones_publicaciones`;
DROP TABLE IF EXISTS `proveedores_servicios`;
DROP TABLE IF EXISTS `proveedores_perfil`;
DROP TABLE IF EXISTS `categorias_servicios`;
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
    INDEX `idx_muni_prov` (`provincia_id`),
    CONSTRAINT `fk_muni_prov`
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. FASE 1: usuarios y usuarios_otp (Login WhatsApp OTP)
-- -----------------------------------------------------------------------------
CREATE TABLE `usuarios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `telefono` VARCHAR(20) NOT NULL UNIQUE,
    `nombre` VARCHAR(120) NOT NULL,
    `email` VARCHAR(150) NULL UNIQUE,
    `provincia_id` INT UNSIGNED NULL,
    `municipio_id` INT UNSIGNED NULL,
    `direccion_referencia` VARCHAR(255) NULL,
    `avatar` VARCHAR(255) NULL,
    `bio` TEXT NULL,
    `rol` ENUM('usuario', 'proveedor', 'organizacion', 'admin') NOT NULL DEFAULT 'usuario',
    `estado` ENUM('activo', 'suspendido', 'bloqueado') NOT NULL DEFAULT 'activo',
    `ultimo_acceso` DATETIME NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_usuarios_prov_muni` (`provincia_id`, `municipio_id`),
    CONSTRAINT `fk_ap_usuarios_prov`
        FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_ap_usuarios_muni`
        FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `usuarios_otp` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `telefono` VARCHAR(20) NOT NULL,
    `codigo_otp` VARCHAR(6) NOT NULL,
    `intentos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `expira_en` DATETIME NOT NULL,
    `usado` TINYINT(1) NOT NULL DEFAULT 0,
    `ip_solicitud` VARCHAR(45) NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_otp_tel` (`telefono`, `usado`, `expira_en`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. FASE 1: Categorías de Servicios Animales y Perfiles de Proveedores
-- -----------------------------------------------------------------------------
CREATE TABLE `categorias_servicios` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `descripcion` VARCHAR(255) NOT NULL,
    `icono` VARCHAR(60) NOT NULL DEFAULT 'pets',
    `requiere_licencia_vet` TINYINT(1) NOT NULL DEFAULT 0,
    `orden` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `activo` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `proveedores_perfil` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL UNIQUE,
    `titulo_profesional` VARCHAR(160) NOT NULL,
    `slug` VARCHAR(180) NOT NULL UNIQUE,
    `descripcion_servicio` TEXT NOT NULL,
    `tarifa_desde_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `modalidad_tarifa` ENUM('por_hora', 'por_dia', 'por_visita', 'por_servicio') NOT NULL DEFAULT 'por_visita',
    `anos_experiencia` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `acepta_perros` TINYINT(1) NOT NULL DEFAULT 1,
    `acepta_gatos` TINYINT(1) NOT NULL DEFAULT 1,
    `acepta_otros` TINYINT(1) NOT NULL DEFAULT 0,
    `disponible_hoy` TINYINT(1) NOT NULL DEFAULT 1,
    `foto_portada` VARCHAR(255) NULL,
    `cedula_numero` VARCHAR(20) NOT NULL,
    `cedula_foto_frontal` VARCHAR(255) NOT NULL,
    `cedula_foto_reverso` VARCHAR(255) NOT NULL,
    `es_veterinario` TINYINT(1) NOT NULL DEFAULT 0,
    `licencia_vet_numero` VARCHAR(60) NULL,
    `licencia_vet_foto` VARCHAR(255) NULL,
    `verificacion_estado` ENUM('no_iniciado', 'pendiente_revision', 'aprobado', 'rechazado') NOT NULL DEFAULT 'pendiente_revision',
    `verificacion_motivo_rechazo` TEXT NULL,
    `verificado_en` DATETIME NULL,
    `calificacion_promedio` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
    `total_resenas` INT UNSIGNED NOT NULL DEFAULT 0,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_prov_estado` (`verificacion_estado`, `es_veterinario`),
    CONSTRAINT `fk_prov_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `proveedores_servicios` (
    `proveedor_id` INT UNSIGNED NOT NULL,
    `categoria_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`proveedor_id`, `categoria_id`),
    CONSTRAINT `fk_ps_proveedor`
        FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores_perfil` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ps_categoria`
        FOREIGN KEY (`categoria_id`) REFERENCES `categorias_servicios` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. FASE 2: Catálogo de Adopción y Solicitudes Estructuradas
-- -----------------------------------------------------------------------------
CREATE TABLE `adopciones_publicaciones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `nombre_peludo` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(150) NOT NULL UNIQUE,
    `especie` ENUM('perro', 'gato', 'otro') NOT NULL DEFAULT 'perro',
    `raza` VARCHAR(100) NULL,
    `tamano` ENUM('pequeno', 'mediano', 'grande') NOT NULL DEFAULT 'mediano',
    `sexo` ENUM('macho', 'hembra') NOT NULL DEFAULT 'macho',
    `edad_aprox` VARCHAR(60) NOT NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `descripcion` TEXT NOT NULL,
    `vacunado` TINYINT(1) NOT NULL DEFAULT 0,
    `desparasitado` TINYINT(1) NOT NULL DEFAULT 0,
    `esterilizado` TINYINT(1) NOT NULL DEFAULT 0,
    `foto_principal` VARCHAR(255) NULL,
    `estado` ENUM('disponible', 'en_proceso', 'adoptado', 'pausado') NOT NULL DEFAULT 'disponible',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_adop_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_adop_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_adop_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `adopciones_solicitudes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `publicacion_id` INT UNSIGNED NOT NULL,
    `solicitante_id` INT UNSIGNED NOT NULL,
    `tipo_vivienda` ENUM('casa_propia', 'casa_alquilada', 'apartamento', 'finca') NOT NULL,
    `tiene_patio_cerrado` TINYINT(1) NOT NULL DEFAULT 0,
    `otros_animales` VARCHAR(160) NULL,
    `experiencia_previa` TEXT NOT NULL,
    `motivo_adopcion` TEXT NOT NULL,
    `estado` ENUM('pendiente', 'en_revision', 'aprobada', 'rechazada') NOT NULL DEFAULT 'pendiente',
    `notas_evaluador` TEXT NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_sol_pub` FOREIGN KEY (`publicacion_id`) REFERENCES `adopciones_publicaciones` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_sol_user` FOREIGN KEY (`solicitante_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. FASE 3: Organizaciones, Brigada Vial, Alertas de Rescate y Guías
-- -----------------------------------------------------------------------------
CREATE TABLE `organizaciones` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `nombre_org` VARCHAR(160) NOT NULL,
    `slug` VARCHAR(180) NOT NULL UNIQUE,
    `tipo_org` ENUM('refugio', 'fundacion', 'rescatista_independiente') NOT NULL DEFAULT 'fundacion',
    `rnc_registro` VARCHAR(40) NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `direccion` VARCHAR(255) NOT NULL,
    `whatsapp_contacto` VARCHAR(25) NOT NULL,
    `descripcion` TEXT NOT NULL,
    `logo` VARCHAR(255) NULL,
    `verificada` TINYINT(1) NOT NULL DEFAULT 0,
    `recaudado_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `insumos_recibidos` INT UNSIGNED NOT NULL DEFAULT 0,
    `estado` ENUM('activa', 'pendiente', 'suspendida') NOT NULL DEFAULT 'pendiente',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_org_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_org_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_org_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `brigada_vial_reportes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NULL,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `ubicacion_vial` VARCHAR(255) NOT NULL,
    `lat` DECIMAL(10,7) NULL,
    `lng` DECIMAL(10,7) NULL,
    `especie` ENUM('perro', 'gato', 'otro') NOT NULL DEFAULT 'perro',
    `descripcion_situacion` TEXT NOT NULL,
    `foto_reporte` VARCHAR(255) NULL,
    `estado` ENUM('reportado', 'en_camino', 'levantado_atendido') NOT NULL DEFAULT 'reportado',
    `atendido_por_org_id` INT UNSIGNED NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_bv_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_bv_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_bv_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_bv_org` FOREIGN KEY (`atendido_por_org_id`) REFERENCES `organizaciones` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `alertas_rescate` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `tipo_alerta` ENUM('rescate', 'desaparecido') NOT NULL DEFAULT 'rescate',
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(160) NOT NULL,
    `urgencia` ENUM('alta', 'media') NOT NULL DEFAULT 'alta',
    `especie` ENUM('perro', 'gato', 'otro') NOT NULL DEFAULT 'perro',
    `fecha_extravio` DATE NULL,
    `descripcion` TEXT NOT NULL,
    `ubicacion_referencia` VARCHAR(255) NOT NULL,
    `latitud` DECIMAL(10,7) NULL,
    `longitud` DECIMAL(10,7) NULL,
    `telefono_contacto` VARCHAR(25) NOT NULL,
    `foto_alerta` VARCHAR(255) NULL,
    `estado` ENUM('activa', 'en_proceso', 'rescatado', 'encontrado') NOT NULL DEFAULT 'activa',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_al_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_al_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_al_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `guias_cuidados` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `autor_id` INT UNSIGNED NOT NULL,
    `especie` ENUM('perro', 'gato', 'general') NOT NULL DEFAULT 'general',
    `tema` ENUM('nutricion', 'primeros_auxilios', 'vacunacion', 'tenencia_responsable') NOT NULL,
    `titulo` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(200) NOT NULL UNIQUE,
    `resumen` VARCHAR(255) NOT NULL,
    `contenido` TEXT NOT NULL,
    `imagen_portada` VARCHAR(255) NULL,
    `publicado` TINYINT(1) NOT NULL DEFAULT 1,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_guia_autor` FOREIGN KEY (`autor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. FASE 4: Donaciones para Centros Veterinarios Gratuitos (CERO TEXTO LIBRE)
-- -----------------------------------------------------------------------------
CREATE TABLE `centros_veterinarios_metas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `region` ENUM('norte', 'sur', 'este', 'oeste') NOT NULL DEFAULT 'norte',
    `cobertura_regional` VARCHAR(160) NOT NULL DEFAULT '',
    `es_piloto` TINYINT(1) NOT NULL DEFAULT 0,
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `nombre_centro` VARCHAR(160) NOT NULL,
    `meta_rd` DECIMAL(12,2) NOT NULL,
    `recaudado_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `insumos_meta` INT UNSIGNED NOT NULL DEFAULT 100,
    `insumos_recibidos` INT UNSIGNED NOT NULL DEFAULT 0,
    `estado` ENUM('recaudando', 'en_construccion', 'operativo') NOT NULL DEFAULT 'recaudando',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_cvm_prov` FOREIGN KEY (`provincia_id`) REFERENCES `provincias` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_cvm_muni` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- IMPORTANTE: Esta tabla NO contiene columnas de mensaje ni comentario libre por diseño.
CREATE TABLE `donaciones_centros` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `destino_tipo` ENUM('centro', 'organizacion') NOT NULL DEFAULT 'centro',
    `centro_id` INT UNSIGNED NULL,
    `organizacion_id` INT UNSIGNED NULL,
    `usuario_id` INT UNSIGNED NULL,
    `nombre_donante_publico` VARCHAR(120) NOT NULL DEFAULT 'Anónimo',
    `tipo_aporte` ENUM('dinero', 'insumo') NOT NULL DEFAULT 'dinero',
    `monto` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `moneda` ENUM('RD$', 'USD') NOT NULL DEFAULT 'RD$',
    `insumo_estructurado` ENUM('ninguno', 'vacunas', 'gasas_suturas', 'alimento_kg', 'mobiliario_clinico', 'equipo_quirurgico') NOT NULL DEFAULT 'ninguno',
    `cantidad_insumo` INT UNSIGNED NOT NULL DEFAULT 0,
    `municipio_destino_id` INT UNSIGNED NOT NULL,
    `estado` ENUM('registrado', 'verificado') NOT NULL DEFAULT 'registrado',
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_dc_centro` FOREIGN KEY (`centro_id`) REFERENCES `centros_veterinarios_metas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dc_org` FOREIGN KEY (`organizacion_id`) REFERENCES `organizaciones` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dc_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_dc_muni` FOREIGN KEY (`municipio_destino_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
