-- =============================================================================
-- HappiCasaRD · CuidadoresRD - Seeds Iniciales República Dominicana
-- =============================================================================

SET NAMES utf8mb4;
USE `care_db`;

SET FOREIGN_KEY_CHECKS = 0;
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

-- -----------------------------------------------------------------------------
-- 3. SEEDS: Los 5 Niveles de Servicio (Nivel 5 visible_on_main = 0)
-- -----------------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `homenajes_evaluaciones`;
TRUNCATE TABLE `homenajes_muro`;
TRUNCATE TABLE `solicitudes_servicio`;
TRUNCATE TABLE `proveedores_paquetes`;
TRUNCATE TABLE `proveedores_perfil`;
TRUNCATE TABLE `service_packages`;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `service_packages` (`id`, `nivel`, `slug`, `nombre`, `subtitulo`, `descripcion`, `servicios_incluidos`, `tarifa_base_rd`, `tarifa_max_rd`, `modalidad_tarifa`, `horario_referencia`, `requiere_licencia_clinica`, `permite_calendario`, `visible_on_main`, `icono`, `imagen_portada`, `opciones_detalle`) VALUES
(1, 1, 'happicare', 'HappiCare', 'Atención rápida y puntual a domicilio (mín. 1 hora)', 'Procedimientos clínicos puntuales y asistencia inmediata en el hogar con reserva por calendario.', 'Inyecciones (personal autorizado), signos vitales, vendajes y curas, medias de compresión, administración de medicamentos bajo indicación médica', 1000.00, 1000.00, 'hora', 'Reserva por fecha y hora (mín. 1h)', 1, 1, 1, 'vaccines', 'servicios/nivel_happicare.webp', NULL),
(6, 2, 'happikid', 'HappiKid', 'Cuidado infantil y niñeras verificadas (Niños sanos y necesidades especiales)', 'Niñeras capacitadas para cuidado amoroso en casa con opción básica para niños sanos y opción especializada para niños con autismo y necesidades especiales.', 'Compañía segura, preparación de alimentos/meriendas, rutinas de higiene y sueño, juego e interacción educativa y apoyo escolar', 900.00, 2200.00, 'hora', 'Por hora o turno (diurno / nocturno)', 0, 1, 1, 'child_care', 'servicios/nivel_happikid.webp', '{"basico_sanos":"Opción Básica (Niños sanos): compañía, preparación de alimentos, rutinas e interacción educativa.","especializado_tea":"Opción Especializada (Autismo y necesidades especiales): rutinas visuales/sensoriales, regulación emocional, estimulación temprana y seguimiento terapéutico."}'),
(2, 3, 'compania-plena', 'Compañía Plena', 'Cuidadora certificada para adulto mayor', 'Acompañamiento humano cálido, rutinas diarias seguras y reporte continuo a la familia.', 'Compañía activa, alimentación, paseos cortos, recordatorio de medicamentos, recreación, higiene básica y reportes diarios', 1500.00, 2200.00, 'turno', 'Lun–Vie matutino o diurno', 0, 0, 1, 'diversity_1', 'servicios/nivel_compania.webp', NULL),
(3, 4, 'cuidado-integral', 'Cuidado Integral', 'Enfermera auxiliar o licenciada a domicilio', 'Atención clínica intermedia para recuperación postoperatoria, movilidad reducida o condiciones crónicas.', 'Control de signos vitales, higiene completa en cama, movilización segura, curaciones y seguimiento clínico continuo', 2500.00, 3500.00, 'turno', 'Lun–Vie matutino o diurno', 1, 0, 1, 'medical_services', 'servicios/nivel_integral.webp', NULL),
(4, 5, 'bienestar-total', 'Bienestar Total', 'Equipo interdisciplinario y monitoreo digital', 'Cobertura clínica integral coordinada por especialistas para recuperación compleja o cuidado permanente.', 'Médico, enfermería, fisioterapia, nutrición, psicología, terapia ocupacional, telemedicina y monitoreo digital', 4000.00, 6500.00, 'dia', 'Lun–Vie matutino/diurno o semanal', 1, 0, 1, 'health_and_safety', 'servicios/nivel_bienestar.webp', NULL),
(5, 6, 'legado-y-homenaje', 'Legado y Homenaje', 'Homenajes de Vida y acompañamiento especializado', 'Directorio especializado de servicios fúnebres, diseño de despedidas a medida y conmemoraciones.', 'Tanatología, transporte 24/7, gestoría legal, ceremonia y duelo, ataúdes/urnas personalizadas y conmemoraciones', 0.00, 8000.00, 'evaluacion', 'Atención 24/7 y programada', 0, 0, 0, 'candle', NULL, NULL);

-- -----------------------------------------------------------------------------
-- 4. SEEDS: Admin + Proveedores Demo (Posicionamiento híbrido por paquetes)
-- -----------------------------------------------------------------------------
INSERT INTO `usuarios` (`id`, `telefono`, `nombre`, `email`, `provincia_id`, `municipio_id`, `direccion_referencia`, `bio`, `avatar`, `rol`, `estado`) VALUES
(1, '+18095550000', 'Administrador CuidadoresRD', 'admin@cuidadoresrd.do', 1, 1, 'Sede Central HappiCasaRD, Santo Domingo', 'Administración de credenciales clínicas y liquidaciones.', NULL, 'admin', 'activo'),
(2, '+18095551001', 'Lic. Carmen Valerio', 'carmen.enfermeria@cuidadoresrd.do', 1, 1, 'Piantini, Distrito Nacional', 'Licenciada en Enfermería (UASD) con 8 años en cuidado geriátrico y postoperatorio.', 'avatars/carmen_avatar.webp', 'proveedor', 'activo'),
(3, '+18295551002', 'Rosa María Peña', 'rosa.compania@cuidadoresrd.do', 3, 9, 'Los Jardines, Santiago', 'Cuidadora certificada en acompañamiento de adultos mayores y estimulación cognitiva.', 'avatars/rosa_avatar.webp', 'proveedor', 'activo'),
(4, '+18495551003', 'Dr. Mateo Castillo', 'mateo.bienestar@cuidadoresrd.do', 1, 1, 'Naco, Distrito Nacional', 'Coordinador médico domiciliario y rehabilitación integral junto a equipo multidisciplinario.', 'avatars/mateo_avatar.webp', 'proveedor', 'activo'),
(5, '+18095551004', 'Elena Morales', 'elena.cuido@cuidadoresrd.do', 2, 2, 'Alma Rosa I, Santo Domingo Este', 'Auxiliar de enfermería especializada en inyecciones, signos vitales y curas rápidas.', 'avatars/elena_avatar.webp', 'proveedor', 'activo'),
(6, '+18095552001', 'Lic. Héctor Domínguez', 'hector.tanatologia@cuidadoresrd.do', 1, 1, 'Gazcue, Distrito Nacional', 'Tanatólogo certificado en higiene, preparación estética y conservación digna en domicilio o sala.', 'avatars/hector_avatar.webp', 'proveedor', 'activo'),
(7, '+18295552002', 'Marcos Tavárez', 'marcos.traslados@cuidadoresrd.do', 3, 9, 'Villa Olga, Santiago', 'Conductor certificado con furgoneta funeraria acondicionada para traslados locales e interprovinciales 24/7.', 'avatars/marcos_avatar.webp', 'proveedor', 'activo'),
(8, '+18495552003', 'Licda. Sofía Peralta', 'sofia.tramites@cuidadoresrd.do', 1, 1, 'Zona Universitaria, Distrito Nacional', 'Gestora legal experta en Oficialías del Estado Civil, Salud Pública, ayuntamientos y cementerios.', 'avatars/sofia_avatar.webp', 'proveedor', 'activo'),
(9, '+18095552004', 'Licda. Natalia Mejía', 'natalia.duelo@cuidadoresrd.do', 2, 2, 'Los Mina, Santo Domingo Este', 'Maestra de ceremonia y psicóloga de duelo especializada en despedidas íntimas en el hogar y tributos de vida.', 'avatars/natalia_avatar.webp', 'proveedor', 'activo'),
(10, '+18295552005', 'Taller Artesanal Cibao', 'taller.cibao@cuidadoresrd.do', 5, 13, 'La Vega Centro, La Vega', 'Ebanistas y artistas locales dedicados a ataúdes pintados a mano, urnas biodegradables, floristería y montaje en hogar.', 'avatars/taller_cibao_avatar.webp', 'proveedor', 'activo'),
(11, '+18095551005', 'Paola Méndez', 'paola.happikid@cuidadoresrd.do', 1, 1, 'Bella Vista, Distrito Nacional', 'Niñera y educadora inicial certificada en cuidado de bebés, niños sanos y acompañamiento para niños con TEA.', 'avatars/paola_avatar.webp', 'proveedor', 'activo');

INSERT INTO `proveedores_perfil` (`id`, `usuario_id`, `titulo_profesional`, `slug`, `especialidad_clinica`, `biografia`, `anos_experiencia`, `disponible_hoy`, `disponible_24_7`, `categoria_nivel5`, `foto_portada`, `cedula_numero`, `cedula_foto_frontal`, `cedula_foto_reverso`, `licencia_clinica_numero`, `licencia_clinica_foto`, `verificacion_estado`, `verificado_en`, `calificacion_promedio`) VALUES
(1, 2, 'Lic. Carmen Valerio — Enfermería Integral y HappiCare', 'lic-carmen-valerio-enfermeria-integral', 'Enfermería Geriátrica y Curaciones', 'Atención humana y protocolos clínicos estrictos en domicilio en el Distrito Nacional: curas, control de presión/glicemia, higiene completa y acompañamiento postoperatorio.', 8, 1, 0, 'ninguna', 'servicios/carmen_cover.webp', '001-1429812-3', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'EXQ-ENF-90214', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.97),
(2, 3, 'Rosa María Peña — Compañía Plena en Santiago', 'rosa-maria-pena-compania-plena', 'Cuidado de Adulto Mayor e Infantil', 'Acompañamiento diario con paciencia, preparación de meriendas, caminatas suaves y reportes fotográficos para familiares dentro y fuera de RD.', 6, 1, 0, 'ninguna', 'servicios/rosa_cover.webp', '031-0381924-5', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', NULL, NULL, 'aprobado', NOW(), 4.94),
(3, 4, 'Dr. Mateo Castillo — Bienestar Total Interdisciplinario', 'dr-mateo-castillo-bienestar-total', 'Medicina Domiciliaria y Rehabilitación', 'Coordinación médica integral en casa con fisioterapia, nutrición clínica, terapia ocupacional y monitoreo continuo para pacientes de alta complejidad.', 11, 1, 0, 'ninguna', 'servicios/mateo_cover.webp', '001-0982341-7', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'EXQ-MED-31840', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.99),
(4, 5, 'Elena Morales — HappiCare Puntual en Santo Domingo Este', 'elena-morales-happicare-sde', 'Auxiliar de Enfermería', 'Visitas puntuales para inyectables con receta, toma de signos vitales, retiro de suturas simples y colocación de medias de compresión.', 5, 1, 0, 'ninguna', 'servicios/elena_cover.webp', '223-0148291-8', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'CERT-AUX-7741', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.91),
(5, 6, 'Lic. Héctor Domínguez — Tanatología y Preparación Digna', 'lic-hector-dominguez-tanatologia', 'Tanatología y Conservación Estética', 'Higiene, preparación estética respetuosa y conservación en domicilio o sala, cuidando cada detalle para la tranquilidad de la familia.', 9, 1, 1, 'tanatologo', 'servicios/hector_cover.webp', '001-1182934-2', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'CERT-TAN-4410', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.98),
(6, 7, 'Marcos Tavárez — Traslados Fúnebres 24/7 RD', 'marcos-tavarez-traslados-24-7', 'Transporte Especializado Local e Interprovincial', 'Furgoneta y carroza fúnebre acondicionada para traslados dignos desde hospitales o residencias hacia cualquier provincia las 24 horas.', 10, 1, 1, 'transportista', 'servicios/marcos_cover.webp', '031-0449281-1', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'HAB-TRANS-8821', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.96),
(7, 8, 'Licda. Sofía Peralta — Gestoría Legal y Actas', 'licda-sofia-peralta-gestoria-legal', 'Oficialía Civil, Salud Pública y Cementerios', 'Tramitación ágil de actas de defunción, permisos de inhumación/traslado y gestiones municipales sin que la familia tenga que hacer filas.', 7, 1, 1, 'gestor_legal', 'servicios/sofia_cover.webp', '001-1620918-4', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'GEST-RD-1920', NULL, 'aprobado', NOW(), 4.95),
(8, 9, 'Licda. Natalia Mejía — Ceremonias y Apoyo en Duelo', 'licda-natalia-mejia-ceremonias-duelo', 'Maestra de Ceremonia y Psicología de Duelo', 'Facilitación de despedidas íntimas en el hogar, celebraciones de vida, tributos de aniversario y acompañamiento emocional en duelo.', 8, 1, 0, 'coordinador_duelo', 'servicios/natalia_cover.webp', '223-0091827-6', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', 'EXQ-PSI-6120', 'licencias/demo_licencia.webp', 'aprobado', NOW(), 4.99),
(9, 10, 'Taller Artesanal Cibao — Ataúdes Pintados, Urnas y Velación', 'taller-artesanal-cibao-insumos', 'Ebanistería, Arte Conmemorativo y Montaje en Hogar', 'Ataúdes ecológicos en madera noble, piezas pintadas a mano con motivos dominicanos, urnas biodegradables, flores y alquiler de carpas/sillas.', 14, 1, 0, 'aliado_insumos', 'servicios/taller_cibao_cover.webp', '047-0129384-9', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', NULL, NULL, 'aprobado', NOW(), 4.93),
(10, 11, 'Paola Méndez — Niñera HappiKid (Básico y Especializado TEA)', 'paola-mendez-happikid', 'Cuidado Infantil, Educación Inicial y Apoyo TEA', 'Cuidado infantil cálido y estructurado en casa: preparación de alimentos, juego educativo, rutinas sensoriales y apoyo para niños con autismo.', 6, 1, 0, 'ninguna', 'servicios/paola_cover.webp', '001-1748291-2', 'cedulas/demo_frontal.webp', 'cedulas/demo_reverso.webp', NULL, NULL, 'aprobado', NOW(), 4.98);

INSERT INTO `proveedores_paquetes` (`proveedor_id`, `package_id`, `usa_tarifa_sugerida`, `tarifa_personalizada_rd`, `modalidad_personalizada`) VALUES
(1, 1, 1, NULL, 'hora'),
(1, 3, 0, 2900.00, 'turno'),
(2, 2, 0, 1850.00, 'turno'),
(3, 4, 0, 4800.00, 'dia'),
(4, 1, 1, NULL, 'hora'),
(4, 3, 1, NULL, 'turno'),
(5, 5, 0, 9500.00, 'servicio'),
(6, 5, 0, 6500.00, 'servicio'),
(7, 5, 0, 4500.00, 'servicio'),
(8, 5, 0, 6000.00, 'servicio'),
(9, 5, 0, 12000.00, 'servicio'),
(10, 6, 1, NULL, 'hora');

-- -----------------------------------------------------------------------------
-- 5. SEEDS: Catálogo Base de Ataúdes, Urnas y Montaje (Nivel 5)
-- -----------------------------------------------------------------------------
INSERT INTO `homenajes_insumos` (`id`, `titulo`, `tipo`, `descripcion`, `tematica_ejemplo`, `provincia_id`, `entrega_inmediata`, `permite_personalizacion`, `precio_referencial_rd`, `activo`) VALUES
(1, 'Ataúd Pintado a Mano · Jardín y Paisaje Dominicano', 'ataud_pintado', 'Pieza intervenida por artistas locales con pinturas ecológicas según la historia, flores, colores o pasiones de tu ser querido.', 'Cayenas, palmas, atardecer caribeño, partituras musicales o mensaje familiar', 1, 1, 1, 24000.00, 1),
(2, 'Ataúd Ecológico en Madera Noble / Fibras Naturales', 'ataud_ecologico', 'Elaboración artesanal por ebanistas dominicanos en pino tratado o caoba certificada con acabados cálidos sin barnices tóxicos.', 'Grabado de nombre, fechas y motivo natural discreto', 5, 1, 1, 19500.00, 1),
(3, 'Urna Biodegradable «Semilla de Vida»', 'urna_biodegradable', 'Urna orgánica diseñada para plantar un árbol conmemorativo (caoba, roble o frutal) en finca o jardín familiar.', 'Incluye cápsula orgánica y placa grabada', 1, 1, 1, 6800.00, 1),
(4, 'Urna Artesanal en Madera y Cerámica Pintada', 'urna_artesanal', 'Urna hecha a mano por artesanos locales, personalizable con flores, símbolos espirituales o paleta de colores favorita.', 'Motivos florales, musicales o religiosos pintados a mano', 3, 1, 1, 8500.00, 1),
(5, 'Montaje Completo de Velación Íntima en el Hogar', 'montaje_velacion', 'Carpas discretas, 24 sillas, iluminación cálida, mesa altar para fotografías, velas y arreglos florales naturales.', 'Ambientación cálida en tonos marfil, verde salvia o flores favoritas', 2, 1, 1, 11000.00, 1);

-- -----------------------------------------------------------------------------
-- 5. SEEDS: Muro Conmemorativo Nivel 5 (RD$ 0) y Solicitud Demo
-- -----------------------------------------------------------------------------
INSERT INTO `homenajes_muro` (`id`, `usuario_id`, `nombre_homenajeado`, `fechas_vida`, `relacion_familiar`, `dedicatoria`, `provincia_id`, `estado`) VALUES
(1, 2, 'Don Rafael Alcántara', '1938 – 2026', 'Padre y abuelo', 'Gracias por enseñarnos el valor de la bondad, el café compartido cada mañana y la serenidad en los momentos difíciles. Tu legado vive en toda tu familia.', 1, 'publicado'),
(2, 3, 'Doña Mercedes Tavares', '1945 – 2026', 'Madre', 'Siempre recordaremos tu sonrisa en los jardines de Santiago y el amor incondicional con el que cuidaste a tus nietos.', 3, 'publicado');

INSERT INTO `solicitudes_servicio` (`id`, `usuario_id`, `package_id`, `proveedor_id`, `provincia_id`, `municipio_id`, `nombre_solicitante`, `telefono_contacto`, `fecha_servicio`, `hora_inicio`, `cantidad_unidades`, `es_familia_activa`, `subtotal_rd`, `descuento_rd`, `pago_familia_rd`, `retencion_plataforma_rd`, `pago_proveedor_rd`, `detalles_caso`, `estado`) VALUES
(1, 1, 3, 1, 1, 1, 'Familia Gómez Pérez', '+18095559901', CURDATE(), '08:00', 1, 0, 2900.00, 0.00, 2900.00, 261.00, 2639.00, 'Control postoperatorio matutino para adulto mayor en Piantini.', 'pendiente');