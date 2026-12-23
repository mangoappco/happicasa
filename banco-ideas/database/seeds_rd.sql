-- =============================================================================
-- HappiCasaRD · Banco de Ideas RD - Seeds Iniciales República Dominicana
-- =============================================================================
SET NAMES utf8mb4;
USE `banco_ideas_db`;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `idea_denuncias`;
TRUNCATE TABLE `idea_bitacora`;
TRUNCATE TABLE `idea_colaboraciones`;
TRUNCATE TABLE `idea_votos`;
TRUNCATE TABLE `idea_adjuntos`;
TRUNCATE TABLE `ideas`;
TRUNCATE TABLE `subcategorias_ideas`;
TRUNCATE TABLE `categorias_ideas`;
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
-- 3. SEEDS: 6 Categorías Oficiales + Subtemas
-- -----------------------------------------------------------------------------
INSERT INTO `categorias_ideas` (`id`, `codigo`, `nombre`, `slug`, `icono`, `descripcion`, `orden`) VALUES
(1, 'A', 'Emprendimiento y negocios', 'emprendimiento-y-negocios', 'storefront', 'Nuevos modelos, emprendimientos locales, productos innovadores y servicios comerciales.', 1),
(2, 'B', 'Innovación tecnológica', 'innovacion-tecnologica', 'memory', 'Aplicaciones, software, herramientas digitales, automatización e inteligencia artificial.', 2),
(3, 'C', 'Desarrollo comunitario', 'desarrollo-comunitario', 'groups', 'Mejoramiento comunitario, proyectos educativos, infraestructura e iniciativas sociales.', 3),
(4, 'D', 'Medioambiente y sostenibilidad', 'medioambiente-y-sostenibilidad', 'eco', 'Reciclaje, agricultura sostenible, energías alternativas y economía circular.', 4),
(5, 'E', 'Salud y bienestar', 'salud-y-bienestar', 'health_and_safety', 'Prevención, bienestar familiar, adultos mayores, inclusión y salud comunitaria.', 5),
(6, 'F', 'Cultura, arte y creatividad', 'cultura-arte-y-creatividad', 'palette', 'Proyectos artísticos, eventos culturales, artesanía, turismo creativo e identidad dominicana.', 6);

INSERT INTO `subcategorias_ideas` (`id`, `categoria_id`, `nombre`, `slug`) VALUES
(1, 1, 'Nuevos modelos de negocio', 'nuevos-modelos-de-negocio'),
(2, 1, 'Emprendimientos locales', 'emprendimientos-locales'),
(3, 1, 'Productos innovadores', 'productos-innovadores'),
(4, 1, 'Servicios comerciales y economía local', 'servicios-comerciales'),
(5, 2, 'Aplicaciones móviles y web', 'aplicaciones-moviles-y-web'),
(6, 2, 'Automatización e IA', 'automatizacion-e-ia'),
(7, 2, 'Soluciones tecnológicas cívicas', 'soluciones-tecnologicas-civicas'),
(8, 3, 'Proyectos educativos comunitarios', 'proyectos-educativos'),
(9, 3, 'Infraestructura y espacios públicos', 'infraestructura-espacios'),
(10, 3, 'Iniciativas sociales barriales', 'iniciativas-sociales'),
(11, 4, 'Reciclaje y economía circular', 'reciclaje-economia-circular'),
(12, 4, 'Agricultura sostenible', 'agricultura-sostenible'),
(13, 4, 'Energías alternativas y agua', 'energias-alternativas'),
(14, 5, 'Prevención y educación en salud', 'prevencion-educacion-salud'),
(15, 5, 'Bienestar familiar y adultos mayores', 'bienestar-familiar'),
(16, 5, 'Inclusión y accesibilidad', 'inclusion-accesibilidad'),
(17, 6, 'Artesanía e identidad dominicana', 'artesania-identidad-rd'),
(18, 6, 'Turismo creativo y cultural', 'turismo-creativo'),
(19, 6, 'Eventos y espacios artísticos', 'eventos-espacios-artisticos');

-- -----------------------------------------------------------------------------
-- 4. SEEDS: Usuarios Demo
-- -----------------------------------------------------------------------------
INSERT INTO `usuarios` (`id`, `nombre`, `telefono`, `rol`, `provincia_id`, `municipio_id`, `areas_interes`, `habilidades`, `biografia`, `verificado`) VALUES
(1, 'Administrador HappiCasaRD', '+18095550000', 'admin', 1, 1, 'Innovación cívica, Emprendimiento', 'Curaduría editorial, Gestión comunitaria', 'Equipo coordinador del ecosistema HappiCasaRD en República Dominicana.', 1),
(2, 'Sofía Méndez', '+18095552001', 'miembro', 3, 9, 'Medioambiente, Economía circular', 'Ingeniería industrial, Logística comunitaria', 'Impulsora de proyectos de economía circular y aprovechamiento de residuos en Santiago.', 1),
(3, 'Carlos Ramírez', '+18095552002', 'miembro', 1, 1, 'Innovación tecnológica, Educación', 'Desarrollo PHP/JS, Diseño de producto', 'Desarrollador dominicano enfocado en herramientas digitales accesibles para MiPymes.', 1),
(4, 'Dra. Laura Peña', '+18095552003', 'miembro', 6, 25, 'Salud y bienestar, Desarrollo comunitario', 'Medicina preventiva, Coordinación de brigadas', 'Médica familiar interesada en redes de prevención e inclusión comunitaria en Puerto Plata.', 1);

-- -----------------------------------------------------------------------------
-- 5. SEEDS: 4 Ideas de Demostración en Distintos Estados de Madurez
-- -----------------------------------------------------------------------------
INSERT INTO `ideas` (
    `id`, `usuario_id`, `categoria_id`, `subcategoria_id`, `provincia_id`, `municipio_id`,
    `titulo`, `slug`, `descripcion_general`, `problema_resuelve`, `solucion_propuesta`,
    `visibility_mode`, `necesidades_trueque`, `estado_desarrollo`, `es_destacada`,
    `estado_moderacion`, `votos_count`, `colaboraciones_count`, `aviso_legal_aceptado`,
    `idea_hash`, `hash_timestamp`
) VALUES
(
    1, 2, 4, 11, 3, 9,
    'Puntos Inteligentes de Reciclaje con Crédito Comunitario en Santiago',
    'puntos-reciclaje-credito-santiago',
    'Red de puntos barriales en Santiago donde las familias entregan plásticos y cartón clasificado a cambio de créditos intercambiables por productos y servicios locales.',
    'Baja tasa de separación de residuos en sectores urbanos de Santiago y falta de incentivos directos para los hogares recicladores.',
    'Implementar contenedores modulares con pesaje digital conectado por QR a una libreta comunitaria. Los créditos acumulados se canjean por talleres, alimentos agrícolas locales o servicios dentro de TruequeRD, financiando la logística con la venta del material compactado a recicladoras certificadas.',
    'resumen_publico',
    'diseño gráfico carpintería transporte',
    'buscando_colaboradores',
    1,
    'aprobada',
    14,
    2,
    1,
    SHA2('2|Puntos Inteligentes de Reciclaje con Crédito Comunitario en Santiago|2026-12-01 10:15:00', 256),
    '2026-12-01 10:15:00'
),
(
    2, 3, 2, 5, 1, 1,
    'Mapa Vivo de Rutas de Agua Potable y Cisternas Comunitarias',
    'mapa-vivo-agua-potable-rd',
    'Plataforma web ligera para reportar horarios reales de llegada de agua por sector en el Gran Santo Domingo y coordinar cisternas compartidas entre vecinos.',
    'Incertidumbre diaria sobre los días de suministro de agua potable y sobrecosto individual al contratar camiones cisterna por separado.',
    'Aplicación móvil progresiva (PWA) sin consumo alto de datos que agrupa reportes vecinales verificados por sector, muestra alertas de servicio y calcula compras grupales de camiones cisterna entre 5 y 10 viviendas cercanas.',
    'abierta_completa',
    'programación diseño ux',
    'en_desarrollo',
    1,
    'aprobada',
    11,
    1,
    1,
    SHA2('3|Mapa Vivo de Rutas de Agua Potable y Cisternas Comunitarias|2026-12-03 14:30:00', 256),
    '2026-12-03 14:30:00'
),
(
    3, 4, 5, 14, 6, 25,
    'Cabinas Móviles de Chequeo Preventivo para Adultos Mayores en Costa Norte',
    'cabinas-chequeo-preventivo-costa-norte',
    'Jornadas itinerantes mensuales en parques y clubes comunitarios de Puerto Plata para toma gratuita de presión arterial, glicemia y orientación nutricional.',
    'Muchos adultos mayores en zonas periféricas postergan controles básicos de hipertensión y diabetes por costos de transporte y largas filas.',
    'Unidad plegable portátil operada por enfermeras y estudiantes de medicina voluntarios con registro digital simplificado y seguimiento mensual coordinado con centros de atención primaria.',
    'resumen_publico',
    'enfermería carpa transporte',
    'buscando_patrocinadores',
    0,
    'aprobada',
    8,
    1,
    1,
    SHA2('4|Cabinas Móviles de Chequeo Preventivo para Adultos Mayores en Costa Norte|2026-12-05 09:00:00', 256),
    '2026-12-05 09:00:00'
),
(
    4, 2, 6, 17, 22, 70,
    'Rutas de Turismo Creativo con Artesanos de Coco y Cacao en Samaná',
    'rutas-turismo-creativo-samana',
    'Circuito guiado de medio día que conecta visitantes con talleres familiares de artesanía en coco, talla en madera y elaboración artesanal de cacao.',
    'Los ingresos del turismo de cruceros y hoteles se concentran en grandes operadores mientras talleres artesanales rurales reciben poca visibilidad directa.',
    'Catálogo geolocalizado con reservación directa de talleres demostrativos de 90 minutos, empaque sostenible y pago directo al artesano sin intermediarios comisionistas altos.',
    'abierta_completa',
    'fotografía traducción marketing',
    'en_ejecucion',
    1,
    'aprobada',
    9,
    1,
    1,
    SHA2('2|Rutas de Turismo Creativo con Artesanos de Coco y Cacao en Samaná|2026-12-06 16:45:00', 256),
    '2026-12-06 16:45:00'
);

-- -----------------------------------------------------------------------------
-- 6. SEEDS: Votos, Colaboraciones Estructuradas y Bitácora de Evolución
-- -----------------------------------------------------------------------------
INSERT INTO `idea_votos` (`idea_id`, `usuario_id`) VALUES
(1, 3), (1, 4), (2, 2), (2, 4), (3, 2), (4, 3);

INSERT INTO `idea_colaboraciones` (`id`, `idea_id`, `usuario_id`, `intencion`, `mensaje`, `estado`) VALUES
(1, 1, 3, 'colaborar_desarrollo', 'Puedo apoyar desarrollando el prototipo de lectura QR y el tablero de pesaje por sector.', 'aprobada'),
(2, 1, 4, 'aportar_conocimientos', 'Tengo experiencia organizando juntas de vecinos para campañas de salud y limpieza ambiental.', 'pendiente'),
(3, 2, 2, 'ofrecer_asesoramiento', 'Puedo conectar la prueba piloto con dos asociaciones comunitarias en Santiago.', 'aprobada'),
(4, 3, 2, 'patrocinar_invertir', 'Nos interesa patrocinar los insumos de tirillas y tensiómetros para la primera jornada.', 'pendiente'),
(5, 4, 3, 'colaborar_desarrollo', 'Puedo ayudar con la ficha web multilingüe para los talleres de Samaná.', 'aprobada');

INSERT INTO `idea_bitacora` (`idea_id`, `usuario_id`, `tipo_hito`, `titulo`, `detalle`) VALUES
(1, 2, 'objetivo_cumplido', 'Validación inicial con 35 familias de Los Jardines', 'El 88% de los hogares encuestados confirmó disposición a separar plástico PET si existe punto de entrega a menos de 4 cuadras.'),
(1, 2, 'necesidad_actual', 'Buscamos apoyo en carpintería y señalética visual', 'Necesitamos prototipar 2 estaciones piloto con madera reciclada e infografía clara de separación.'),
(2, 3, 'avance_logrado', 'Prototipo funcional del mapa de sectores', 'Completamos la interfaz ligera para reportar horarios de llegada por barrio y calcular el costo dividido por cisterna.'),
(4, 2, 'proximo_paso', 'Primera ruta piloto con 4 talleres en Samaná', 'Estamos coordinando fechas de visita de prueba para el próximo mes junto a guías locales.');
