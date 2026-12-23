-- =============================================================================
-- Migración incremental: HappiKid + Miniportadas de Servicios (mangoapp_cuidadoresrd)
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `service_packages`
    ADD COLUMN `imagen_portada` VARCHAR(255) NULL AFTER `icono`,
    ADD COLUMN `opciones_detalle` TEXT NULL AFTER `imagen_portada`;

ALTER TABLE `proveedores_paquetes`
    ADD COLUMN `subtipo_servicio` VARCHAR(60) NULL AFTER `modalidad_personalizada`;

ALTER TABLE `solicitudes_servicio`
    ADD COLUMN `subtipo_servicio` VARCHAR(60) NULL AFTER `cantidad_unidades`;

-- Reordenar niveles sin colisionar UNIQUE(nivel)
UPDATE `service_packages` SET `nivel` = `nivel` + 10 WHERE `id` IN (2, 3, 4, 5);
UPDATE `service_packages` SET `nivel` = 3, `imagen_portada` = 'servicios/nivel_compania.webp', `subtitulo` = 'Cuidadora certificada para adulto mayor' WHERE `id` = 2;
UPDATE `service_packages` SET `nivel` = 4, `imagen_portada` = 'servicios/nivel_integral.webp' WHERE `id` = 3;
UPDATE `service_packages` SET `nivel` = 5, `imagen_portada` = 'servicios/nivel_bienestar.webp' WHERE `id` = 4;
UPDATE `service_packages` SET `nivel` = 6 WHERE `id` = 5;
UPDATE `service_packages` SET `imagen_portada` = 'servicios/nivel_happicare.webp' WHERE `id` = 1;

INSERT IGNORE INTO `service_packages` (`id`, `nivel`, `slug`, `nombre`, `subtitulo`, `descripcion`, `servicios_incluidos`, `tarifa_base_rd`, `tarifa_max_rd`, `modalidad_tarifa`, `horario_referencia`, `requiere_licencia_clinica`, `permite_calendario`, `visible_on_main`, `icono`, `imagen_portada`, `opciones_detalle`) VALUES
(6, 2, 'happikid', 'HappiKid', 'Cuidado infantil y niñeras verificadas (Niños sanos y necesidades especiales)', 'Niñeras capacitadas para cuidado amoroso en casa con opción básica para niños sanos y opción especializada para niños con autismo y necesidades especiales.', 'Compañía segura, preparación de alimentos/meriendas, rutinas de higiene y sueño, juego e interacción educativa y apoyo escolar', 900.00, 2200.00, 'hora', 'Por hora o turno (diurno / nocturno)', 0, 1, 1, 'child_care', 'servicios/nivel_happikid.webp', '{"basico_sanos":"Opción Básica (Niños sanos): compañía, preparación de alimentos, rutinas e interacción educativa.","especializado_tea":"Opción Especializada (Autismo y necesidades especiales): rutinas visuales/sensoriales, regulación emocional, estimulación temprana y seguimiento terapéutico."}');

INSERT IGNORE INTO `usuarios` (`id`, `telefono`, `nombre`, `email`, `provincia_id`, `municipio_id`, `direccion_referencia`, `bio`, `avatar`, `rol`, `estado`) VALUES
(11, '+18095551005', 'Paola Méndez', 'paola.happikid@cuidadoresrd.do', 1, 1, 'Bella Vista, Distrito Nacional', 'Niñera y educadora inicial certificada en cuidado de bebés, niños sanos y acompañamiento para niños con TEA.', 'avatars/paola_avatar.webp', 'proveedor', 'activo');

INSERT IGNORE INTO `proveedores_perfil` (`id`, `usuario_id`, `titulo_profesional`, `slug`, `especialidad_clinica`, `biografia`, `anos_experiencia`, `disponible_hoy`, `disponible_24_7`, `categoria_nivel5`, `foto_portada`, `cedula_numero`, `cedula_foto_frontal`, `cedula_foto_reverso`, `licencia_clinica_numero`, `licencia_clinica_foto`, `verificacion_estado`, `verificado_en`, `calificacion_promedio`) VALUES
(10, 11, 'Paola Méndez — Niñera HappiKid (Básico y Especializado TEA)', 'paola-mendez-happikid', 'Cuidado Infantil, Educación Inicial y Apoyo TEA', 'Cuidado infantil cálido y estructurado en casa: preparación de alimentos, juego educativo, rutinas sensoriales y apoyo para niños con autismo.', 6, 1, 0, 'ninguna', 'servicios/paola_cover.webp', '001-1748291-2', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', NULL, NULL, 'aprobado', NOW(), 4.98);

INSERT IGNORE INTO `proveedores_paquetes` (`proveedor_id`, `package_id`, `usa_tarifa_sugerida`, `tarifa_personalizada_rd`, `modalidad_personalizada`, `subtipo_servicio`) VALUES
(10, 6, 1, NULL, 'hora', 'ambos');
