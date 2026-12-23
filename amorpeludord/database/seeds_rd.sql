-- =============================================================================
-- AmorPeludo - Seeds Iniciales República Dominicana
-- =============================================================================

SET NAMES utf8mb4;
USE `amorpeludo_db`;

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
INSERT INTO `centros_veterinarios_metas` (`id`, `region`, `cobertura_regional`, `es_piloto`, `provincia_id`, `municipio_id`, `nombre_centro`, `meta_rd`, `recaudado_rd`, `insumos_meta`, `insumos_recibidos`, `estado`) VALUES
(1, 'norte', 'Puerto Plata / Santiago · Costa Norte y Cibao', 1, 6, 25, '1. Centro Norte — Costa Norte y Cibao (Piloto)', 1500000.00, 385000.00, 500, 165, 'recaudando'),
(2, 'sur', 'Azua / Barahona · Región Sur', 0, 15, 55, '2. Centro Sur — Región Sur', 1200000.00, 120000.00, 400, 45, 'recaudando'),
(3, 'este', 'La Romana / San Pedro · Región Este', 0, 9, 37, '3. Centro Este — Región Este', 1350000.00, 195000.00, 450, 70, 'recaudando'),
(4, 'oeste', 'San Juan / Elías Piña · Región fronteriza y suroeste', 0, 10, 40, '4. Centro Oeste — Región Fronteriza y Suroeste', 1100000.00, 95000.00, 350, 30, 'recaudando');

-- -----------------------------------------------------------------------------
-- 6. SEEDS: Publicaciones Iniciales de Adopción (Fase 2)
-- -----------------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `adopciones_solicitudes`;
TRUNCATE TABLE `adopciones_publicaciones`;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `adopciones_publicaciones` (`id`, `usuario_id`, `nombre_peludo`, `slug`, `especie`, `raza`, `tamano`, `sexo`, `edad_aprox`, `provincia_id`, `municipio_id`, `descripcion`, `vacunado`, `desparasitado`, `esterilizado`, `foto_principal`, `estado`) VALUES
(1, 2, 'Toby', 'toby-cachorro-mestizo', 'perro', 'Mestizo', 'mediano', 'macho', '5 meses', 1, 1, 'Cachorro alegre, sociable con niños y otros perros. Rescatado en Piantini, ya cuenta con su esquema inicial de vacunas y desparasitación al día.', 1, 1, 0, 'mascotas/toby_cachorro.webp', 'disponible'),
(2, 3, 'Milo', 'milo-gato-naranja-criollo', 'gato', 'Criollo Naranja', 'pequeno', 'macho', '1 año', 3, 9, 'Gato tranquilo y cariñoso, acostumbrado a interiores y caja de arena. Esterilizado, vacunado y desparasitado en Santiago.', 1, 1, 1, 'mascotas/milo_gato.webp', 'disponible'),
(3, 4, 'Nala', 'nala-mestiza-santo-domingo-este', 'perro', 'Mestiza Labrador', 'grande', 'hembra', '2 años', 2, 2, 'Perra noble, protectora y muy obediente en paseos con correa. Ideal para hogar con patio o caminatas diarias en Santo Domingo Este.', 1, 1, 1, 'mascotas/nala_perra.webp', 'disponible');

-- -----------------------------------------------------------------------------
-- 7. SEEDS: Organizaciones, Brigada Vial, Alertas y Guías (Fase 3)
-- -----------------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `guias_cuidados`;
TRUNCATE TABLE `alertas_rescate`;
TRUNCATE TABLE `brigada_vial_reportes`;
TRUNCATE TABLE `organizaciones`;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `organizaciones` (`id`, `usuario_id`, `nombre_org`, `slug`, `tipo_org`, `rnc_registro`, `provincia_id`, `municipio_id`, `direccion`, `whatsapp_contacto`, `descripcion`, `logo`, `verificada`, `estado`) VALUES
(1, 2, 'Fundación Huellas del Caribe RD', 'fundacion-huellas-del-caribe-rd', 'fundacion', '430-19284-2', 1, 1, 'Ensanche Naco, Distrito Nacional', '+18095557100', 'Rescate, rehabilitación veterinaria y jornadas de esterilización comunitaria en el Gran Santo Domingo.', NULL, 1, 'activa'),
(2, 3, 'Refugio Esperanza Cibao', 'refugio-esperanza-cibao', 'refugio', '430-88412-9', 3, 9, 'Gurabo, Santiago de los Caballeros', '+18295557200', 'Albergue temporal libre de jaulas para perros rescatados de la calle y coordinación de adopciones responsables en el Cibao.', NULL, 1, 'activa'),
(3, 4, 'Brigada Rescate Oriental', 'brigada-rescate-oriental', 'rescatista_independiente', NULL, 2, 2, 'Alma Rosa II, Santo Domingo Este', '+18495557300', 'Red ciudadana de respuesta rápida para rescates viales, hogares temporales y traslados de emergencia.', NULL, 0, 'activa');

INSERT INTO `brigada_vial_reportes` (`id`, `usuario_id`, `provincia_id`, `municipio_id`, `ubicacion_vial`, `especie`, `descripcion_situacion`, `foto_reporte`, `estado`, `atendido_por_org_id`) VALUES
(1, 3, 1, 1, 'Av. 27 de Febrero esq. Ortega y Gasset, Distrito Nacional', 'perro', 'Perro mediano desorientado en el lateral derecho; no presenta heridas visibles pero corre riesgo por el tráfico.', NULL, 'en_camino', 1),
(2, 4, 2, 2, 'Autopista Las Américas km 14, Santo Domingo Este', 'gato', 'Gatito atrapado cerca de la baranda central, requiere jaula trampa para levantamiento seguro.', NULL, 'reportado', NULL);

INSERT INTO `alertas_rescate` (`id`, `usuario_id`, `provincia_id`, `municipio_id`, `titulo`, `urgencia`, `especie`, `descripcion`, `ubicacion_referencia`, `telefono_contacto`, `foto_alerta`, `estado`) VALUES
(1, 2, 1, 1, 'Cachorra herida requiere hogar temporal urgente', 'alta', 'perro', 'Rescatada tras lluvia intensa, ya estabilizada en consulta veterinaria. Necesita hogar de paso por 15 días mientras completa antibióticos.', 'Gazcue, Distrito Nacional', '+18095551100', NULL, 'activa'),
(2, 3, 3, 9, 'Camada de 3 gatitos lactantes busca nodriza', 'media', 'gato', 'Encontrados en caja cerrada en Los Jardines. Buscamos voluntario con experiencia en biberón o gata lactante en Santiago.', 'Los Jardines Metropolitanos, Santiago', '+18295552200', NULL, 'activa');

INSERT INTO `guias_cuidados` (`id`, `autor_id`, `especie`, `tema`, `titulo`, `slug`, `resumen`, `contenido`, `publicado`) VALUES
(1, 2, 'general', 'primeros_auxilios', 'Qué hacer ante un golpe de calor en el clima tropical de RD', 'golpe-de-calor-clima-tropical-rd', 'Señales tempranas de alerta y pasos seguros para estabilizar a tu perro o gato antes de llegar al veterinario.', "En el clima cálido de República Dominicana, nunca dejes a tu mascota dentro de un vehículo estacionado ni la pasees sobre asfalto caliente entre las 11:00 a. m. y las 4:00 p. m.\n\nSeñales de alerta: jadeo excesivo, encías muy rojas, debilidad o salivación espesa.\n\nPrimeros auxilios: traslada al animal a la sombra, humedece sus patas, cuello y abdomen con agua fresca (nunca hielo directo) y ofrece pequeños sorbos de agua mientras contactas a un veterinario.", 1),
(2, 2, 'perro', 'vacunacion', 'Esquema esencial de vacunación y desparasitación canina', 'esquema-vacunacion-desparasitacion-canina', 'Calendario recomendado desde las 6 semanas hasta el refuerzo anual para prevenir parvovirus, moquillo y leptospirosis.', "La prevención salva vidas y reduce costos médicos de emergencia.\n\n1. A las 6-8 semanas: primera desparasitación y vacuna múltiple inicial.\n2. Cada 21 días hasta las 16 semanas: refuerzos indicados por tu veterinario colegiado.\n3. Desde los 3 meses: vacuna antirrábica obligatoria y control mensual contra gusano del corazón (dirofilaria), muy frecuente en zonas costeras y húmedas de RD.", 1),
(3, 2, 'gato', 'nutricion', 'Hidratación y nutrición segura para gatos de interior', 'hidratacion-nutricion-gatos-interior', 'Cómo prevenir problemas renales y qué alimentos humanos están prohibidos para felinos.', "Los gatos domésticos suelen beber poca agua de forma natural. Ubica bebederos amplios lejos de la caja de arena y combina alimento seco de calidad con alimento húmedo.\n\nAlimentos prohibidos: cebolla, ajo, uvas, chocolate, cafeína, huesos cocidos y lácteos con lactosa.", 1);
