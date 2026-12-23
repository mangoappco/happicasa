-- AmorPeludo Fase 1 - Importacion Segura HostGator cPanel (mangoapp_amorpeludo)
SET NAMES utf8mb4;

-- =============================================================================
-- AmorPeludo - Esquema Completo de Base de Datos (Fases 1 a 4)
-- Motor: InnoDB | Charset: utf8mb4_unicode_ci
-- =============================================================================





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
    `provincia_id` INT UNSIGNED NOT NULL,
    `municipio_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(160) NOT NULL,
    `urgencia` ENUM('alta', 'media') NOT NULL DEFAULT 'alta',
    `especie` ENUM('perro', 'gato', 'otro') NOT NULL DEFAULT 'perro',
    `descripcion` TEXT NOT NULL,
    `ubicacion_referencia` VARCHAR(255) NOT NULL,
    `telefono_contacto` VARCHAR(25) NOT NULL,
    `foto_alerta` VARCHAR(255) NULL,
    `estado` ENUM('activa', 'en_proceso', 'rescatado') NOT NULL DEFAULT 'activa',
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
    `centro_id` INT UNSIGNED NOT NULL,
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
    CONSTRAINT `fk_dc_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_dc_muni` FOREIGN KEY (`municipio_destino_id`) REFERENCES `municipios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- AmorPeludo - Seeds Iniciales República Dominicana
-- =============================================================================



SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `donaciones_centros`;
TRUNCATE TABLE `centros_veterinarios_metas`;
TRUNCATE TABLE `proveedores_servicios`;
TRUNCATE TABLE `proveedores_perfil`;
TRUNCATE TABLE `categorias_servicios`;
TRUNCATE TABLE `usuarios_otp`;
TRUNCATE TABLE `usuarios`;
TRUNCATE TABLE `municipios`;
TRUNCATE TABLE `provincias`;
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


-- -----------------------------------------------------------------------------
-- 3. SEEDS: Categorías de Servicios Animales (Fase 1)
-- -----------------------------------------------------------------------------
INSERT INTO `categorias_servicios` (`id`, `nombre`, `slug`, `descripcion`, `icono`, `requiere_licencia_vet`, `orden`, `activo`) VALUES
(1, 'Paseadores de perros', 'paseadores-de-perros', 'Paseos diarios seguros con correa, hidratación y reporte de ruta.', 'directions_walk', 0, 1, 1),
(2, 'Cuidado en casa del dueño', 'cuidado-en-casa-dueno', 'Visitas o estadía en el hogar del dueño para mantener la rutina de la mascota.', 'home', 0, 2, 1),
(3, 'Hospedaje en casa del cuidador', 'hospedaje-casa-cuidador', 'Alojamiento familiar libre de jaulas en el hogar verificado del cuidador.', 'cottage', 0, 3, 1),
(4, 'Estética / Grooming a domicilio', 'estetica-grooming-domicilio', 'Baño medicado, corte de pelo, limpieza de oídos y corte de uñas a domicilio.', 'content_cut', 0, 4, 1),
(5, 'Veterinaria a domicilio', 'veterinaria-a-domicilio', 'Consultas médicas, vacunación y primeros auxilios por médico veterinario colegiado.', 'medical_services', 1, 5, 1);

-- -----------------------------------------------------------------------------
-- 4. SEEDS: Usuario Administrador Génesis (+18095550000) y Proveedores Demo
-- -----------------------------------------------------------------------------
INSERT INTO `usuarios` (`id`, `telefono`, `nombre`, `email`, `provincia_id`, `municipio_id`, `direccion_referencia`, `bio`, `avatar`, `rol`, `estado`) VALUES
(1, '+18095550000', 'Administrador AmorPeludo', 'admin@amorpeludo.do', 1, 1, 'Sede Central AmorPeludo, Santo Domingo', 'Cuenta oficial de administración y verificación de proveedores.', NULL, 'admin', 'activo'),
(2, '+18095551100', 'Dra. Camila Méndez', 'camila.vet@amorpeludo.do', 1, 1, 'Piantini, Distrito Nacional', 'Médico Veterinario egresada de la UNPHU con 7 años de experiencia en medicina preventiva.', 'avatars/camila_avatar.webp', 'proveedor', 'activo'),
(3, '+18295552200', 'Luis Alberto Marte', 'luis.paseos@amorpeludo.do', 3, 9, 'Los Jardines Metropolitanos, Santiago', 'Paseador certificado y cuidador canino con experiencia en razas medianas y grandes.', 'avatars/luis_avatar.webp', 'proveedor', 'activo'),
(4, '+18095553300', 'Sofía Almonte', 'sofia.cuido@amorpeludo.do', 2, 2, 'Alma Rosa I, Santo Domingo Este', 'Cuidadora a domicilio para perros y gatos, con seguimiento por fotos y administración de medicación oral.', 'avatars/sofia_avatar.webp', 'proveedor', 'activo'),
(5, '+18295554400', 'Carlos & Ana (Hogar Bávaro)', 'hogar.bavaro@amorpeludo.do', 12, 47, 'Cocotal / Bávaro, Punta Cana', 'Pareja amante de los animales con patio cerrado seguro para hospedaje familiar libre de jaulas.', 'avatars/carlos_ana_avatar.webp', 'proveedor', 'activo'),
(6, '+18495555500', 'Valeria Peña Grooming', 'valeria.grooming@amorpeludo.do', 1, 1, 'Naco, Distrito Nacional', 'Estilista canina y felina certificada con equipo portátil completo para atención sin estrés en tu hogar.', 'avatars/valeria_avatar.webp', 'proveedor', 'activo');

INSERT INTO `proveedores_perfil` (
    `id`, `usuario_id`, `titulo_profesional`, `slug`, `descripcion_servicio`,
    `tarifa_desde_rd`, `modalidad_tarifa`, `anos_experiencia`,
    `acepta_perros`, `acepta_gatos`, `acepta_otros`, `disponible_hoy`, `foto_portada`,
    `cedula_numero`, `cedula_foto_frontal`, `cedula_foto_reverso`,
    `es_veterinario`, `licencia_vet_numero`, `licencia_vet_foto`,
    `verificacion_estado`, `verificado_en`, `calificacion_promedio`, `total_resenas`
) VALUES
(1, 2, 'Dra. Camila Méndez — Veterinaria a Domicilio', 'dra-camila-mendez-veterinaria-domicilio',
 'Consultas clínicas generales, esquema de vacunación completo, desparasitación y toma de muestras en la comodidad de tu hogar en el Distrito Nacional.',
 1500.00, 'por_visita', 7, 1, 1, 1, 1, 'servicios/vet_camila_cover.webp',
 '001-1482910-5', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp',
 1, 'EXQ-VET-48219', 'licencias/demo_licencia.webp',
 'aprobado', NOW(), 4.95, 18),
(2, 3, 'Luis Marte — Paseos y Cuidado Canino en Santiago', 'luis-marte-paseos-cuidado-santiago',
 'Paseos individuales o en grupos pequeños (máximo 3 perros), hidratación constante y cuidado en casa del dueño en Santiago de los Caballeros.',
 450.00, 'por_hora', 4, 1, 0, 0, 1, 'servicios/paseador_luis_cover.webp',
 '031-0491823-7', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp',
 0, NULL, NULL,
 'aprobado', NOW(), 4.90, 12),
(3, 4, 'Sofía Almonte — Cuidado en Casa del Dueño', 'sofia-almonte-cuidado-en-casa-sde',
 'Visitas de 1 a 2 horas o estadía en tu hogar en Santo Domingo Este para alimentar, jugar y mantener la rutina de perros y gatos sin sacarlos de su entorno.',
 700.00, 'por_visita', 5, 1, 1, 0, 1, 'servicios/cuidadora_sofia_cover.webp',
 '223-0184920-4', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp',
 0, NULL, NULL,
 'aprobado', NOW(), 4.98, 21),
(4, 5, 'Hogar Peludo Bávaro — Hospedaje Familiar sin Jaulas', 'hogar-peludo-bavaro-hospedaje-punta-cana',
 'Alojamiento dentro de casa con patio cerrado en Bávaro - Punta Cana. Ideal para viajes: máximo 3 huéspedes a la vez y reportes diarios por WhatsApp.',
 1200.00, 'por_dia', 6, 1, 0, 0, 1, 'servicios/hospedaje_bavaro_cover.webp',
 '028-0094812-3', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp',
 0, NULL, NULL,
 'aprobado', NOW(), 4.92, 15),
(5, 6, 'Valeria Peña — Estética y Grooming a Domicilio', 'valeria-pena-estetica-grooming-domicilio',
 'Baño relajante con productos hipoalergénicos, corte según raza, limpieza de oídos y corte de uñas directamente en tu hogar en el Distrito Nacional.',
 950.00, 'por_servicio', 5, 1, 1, 0, 1, 'servicios/grooming_valeria_cover.webp',
 '001-1928374-1', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp',
 0, NULL, NULL,
 'aprobado', NOW(), 4.96, 27);

INSERT INTO `proveedores_servicios` (`proveedor_id`, `categoria_id`) VALUES
(1, 5),
(2, 1),
(2, 2),
(3, 2),
(4, 3),
(5, 4);

-- -----------------------------------------------------------------------------
-- 5. SEEDS: Metas iniciales de Centros Veterinarios (Fase 4)
-- -----------------------------------------------------------------------------
INSERT INTO `centros_veterinarios_metas` (`id`, `provincia_id`, `municipio_id`, `nombre_centro`, `meta_rd`, `recaudado_rd`, `insumos_meta`, `insumos_recibidos`, `estado`) VALUES
(1, 1, 1, 'Centro Veterinario Comunitario Distrito Nacional', 1500000.00, 320000.00, 500, 140, 'recaudando'),
(2, 3, 9, 'Centro Veterinario Comunitario Santiago', 1200000.00, 185000.00, 400, 85, 'recaudando');
