-- =============================================================================
-- Migración incremental Nivel 5 · Homenajes de Vida (mangoapp_cuidadoresrd)
-- Ejecutar en phpMyAdmin sobre mangoapp_cuidadoresrd sin borrar datos existentes
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `proveedores_perfil`
    ADD COLUMN `disponible_24_7` TINYINT(1) NOT NULL DEFAULT 0 AFTER `disponible_hoy`,
    ADD COLUMN `categoria_nivel5` ENUM('ninguna', 'tanatologo', 'transportista', 'gestor_legal', 'coordinador_duelo', 'aliado_insumos') NOT NULL DEFAULT 'ninguna' AFTER `disponible_24_7`;

CREATE TABLE IF NOT EXISTS `homenajes_insumos` (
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

CREATE TABLE IF NOT EXISTS `homenajes_disenos` (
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

CREATE TABLE IF NOT EXISTS `homenajes_aniversarios` (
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

INSERT IGNORE INTO `usuarios` (`id`, `telefono`, `nombre`, `email`, `provincia_id`, `municipio_id`, `direccion_referencia`, `bio`, `avatar`, `rol`, `estado`) VALUES
(6, '+18095552001', 'Lic. Héctor Domínguez', 'hector.tanatologia@cuidadoresrd.do', 1, 1, 'Gazcue, Distrito Nacional', 'Tanatólogo certificado en higiene, preparación estética y conservación digna en domicilio o sala.', 'avatars/hector_avatar.webp', 'proveedor', 'activo'),
(7, '+18295552002', 'Marcos Tavárez', 'marcos.traslados@cuidadoresrd.do', 3, 9, 'Villa Olga, Santiago', 'Conductor certificado con furgoneta funeraria acondicionada para traslados locales e interprovinciales 24/7.', 'avatars/marcos_avatar.webp', 'proveedor', 'activo'),
(8, '+18495552003', 'Licda. Sofía Peralta', 'sofia.tramites@cuidadoresrd.do', 1, 1, 'Zona Universitaria, Distrito Nacional', 'Gestora legal experta en Oficialías del Estado Civil, Salud Pública, ayuntamientos y cementerios.', 'avatars/sofia_avatar.webp', 'proveedor', 'activo'),
(9, '+18095552004', 'Licda. Natalia Mejía', 'natalia.duelo@cuidadoresrd.do', 2, 2, 'Los Mina, Santo Domingo Este', 'Maestra de ceremonia y psicóloga de duelo especializada en despedidas íntimas en el hogar y tributos de vida.', 'avatars/natalia_avatar.webp', 'proveedor', 'activo'),
(10, '+18295552005', 'Taller Artesanal Cibao', 'taller.cibao@cuidadoresrd.do', 5, 13, 'La Vega Centro, La Vega', 'Ebanistas y artistas locales dedicados a ataúdes pintados a mano, urnas biodegradables, floristería y montaje en hogar.', 'avatars/taller_cibao_avatar.webp', 'proveedor', 'activo');

INSERT IGNORE INTO `proveedores_perfil` (`id`, `usuario_id`, `titulo_profesional`, `slug`, `especialidad_clinica`, `biografia`, `anos_experiencia`, `disponible_hoy`, `disponible_24_7`, `categoria_nivel5`, `foto_portada`, `cedula_numero`, `cedula_foto_frontal`, `cedula_foto_reverso`, `licencia_clinica_numero`, `licencia_clinica_foto`, `verificacion_estado`, `verificado_en`, `calificacion_promedio`) VALUES
(5, 6, 'Lic. Héctor Domínguez — Tanatología y Preparación Digna', 'lic-hector-dominguez-tanatologia', 'Tanatología y Conservación Estética', 'Higiene, preparación estética respetuosa y conservación en domicilio o sala, cuidando cada detalle para la tranquilidad de la familia.', 9, 1, 1, 'tanatologo', 'servicios/hector_cover.webp', '001-1182934-2', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'CERT-TAN-4410', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.98),
(6, 7, 'Marcos Tavárez — Traslados Fúnebres 24/7 RD', 'marcos-tavarez-traslados-24-7', 'Transporte Especializado Local e Interprovincial', 'Furgoneta y carroza fúnebre acondicionada para traslados dignos desde hospitales o residencias hacia cualquier provincia las 24 horas.', 10, 1, 1, 'transportista', 'servicios/marcos_cover.webp', '031-0449281-1', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'HAB-TRANS-8821', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.96),
(7, 8, 'Licda. Sofía Peralta — Gestoría Legal y Actas', 'licda-sofia-peralta-gestoria-legal', 'Oficialía Civil, Salud Pública y Cementerios', 'Tramitación ágil de actas de defunción, permisos de inhumación/traslado y gestiones municipales sin que la familia tenga que hacer filas.', 7, 1, 1, 'gestor_legal', 'servicios/sofia_cover.webp', '001-1620918-4', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'GEST-RD-1920', NULL, 'aprobado', NOW(), 4.95),
(8, 9, 'Licda. Natalia Mejía — Ceremonias y Apoyo en Duelo', 'licda-natalia-mejia-ceremonias-duelo', 'Maestra de Ceremonia y Psicología de Duelo', 'Facilitación de despedidas íntimas en el hogar, celebraciones de vida, tributos de aniversario y acompañamiento emocional en duelo.', 8, 1, 0, 'coordinador_duelo', 'servicios/natalia_cover.webp', '223-0091827-6', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'EXQ-PSI-6120', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.99),
(9, 10, 'Taller Artesanal Cibao — Ataúdes Pintados, Urnas y Velación', 'taller-artesanal-cibao-insumos', 'Ebanistería, Arte Conmemorativo y Montaje en Hogar', 'Ataúdes ecológicos en madera noble, piezas pintadas a mano con motivos dominicanos, urnas biodegradables, flores y alquiler de carpas/sillas.', 14, 1, 0, 'aliado_insumos', 'servicios/taller_cibao_cover.webp', '047-0129384-9', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', NULL, NULL, 'aprobado', NOW(), 4.93);

INSERT IGNORE INTO `proveedores_paquetes` (`proveedor_id`, `package_id`, `usa_tarifa_sugerida`, `tarifa_personalizada_rd`, `modalidad_personalizada`) VALUES
(5, 5, 0, 9500.00, 'servicio'),
(6, 5, 0, 6500.00, 'servicio'),
(7, 5, 0, 4500.00, 'servicio'),
(8, 5, 0, 6000.00, 'servicio'),
(9, 5, 0, 12000.00, 'servicio');

INSERT IGNORE INTO `homenajes_insumos` (`id`, `titulo`, `tipo`, `descripcion`, `tematica_ejemplo`, `provincia_id`, `entrega_inmediata`, `permite_personalizacion`, `precio_referencial_rd`, `activo`) VALUES
(1, 'Ataúd Pintado a Mano · Jardín y Paisaje Dominicano', 'ataud_pintado', 'Pieza intervenida por artistas locales con pinturas ecológicas según la historia, flores, colores o pasiones de tu ser querido.', 'Cayenas, palmas, atardecer caribeño, partituras musicales o mensaje familiar', 1, 1, 1, 24000.00, 1),
(2, 'Ataúd Ecológico en Madera Noble / Fibras Naturales', 'ataud_ecologico', 'Elaboración artesanal por ebanistas dominicanos en pino tratado o caoba certificada con acabados cálidos sin barnices tóxicos.', 'Grabado de nombre, fechas y motivo natural discreto', 5, 1, 1, 19500.00, 1),
(3, 'Urna Biodegradable «Semilla de Vida»', 'urna_biodegradable', 'Urna orgánica diseñada para plantar un árbol conmemorativo (caoba, roble o frutal) en finca o jardín familiar.', 'Incluye cápsula orgánica y placa grabada', 1, 1, 1, 6800.00, 1),
(4, 'Urna Artesanal en Madera y Cerámica Pintada', 'urna_artesanal', 'Urna hecha a mano por artesanos locales, personalizable con flores, símbolos espirituales o paleta de colores favorita.', 'Motivos florales, musicales o religiosos pintados a mano', 3, 1, 1, 8500.00, 1),
(5, 'Montaje Completo de Velación Íntima en el Hogar', 'montaje_velacion', 'Carpas discretas, 24 sillas, iluminación cálida, mesa altar para fotografías, velas y arreglos florales naturales.', 'Ambientación cálida en tonos marfil, verde salvia o flores favoritas', 2, 1, 1, 11000.00, 1);
