-- =============================================================================
-- TruequeRD - Seeds Iniciales para República Dominicana
-- Incluye: 32 Provincias, Municipios Clave, Zonas Seguras de Trueque,
-- Categorías de Bienes/Talentos y Usuario Administrador Semilla.
-- =============================================================================

USE `truequerd_db`;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `calificaciones_reputacion`;
TRUNCATE TABLE `chat_mensajes`;
TRUNCATE TABLE `propuestas_items`;
TRUNCATE TABLE `propuestas_trueque`;
TRUNCATE TABLE `publicaciones`;
TRUNCATE TABLE `talentos_usuario`;
TRUNCATE TABLE `usuarios_otp`;
TRUNCATE TABLE `ledger_trukes`;
TRUNCATE TABLE `wallets`;
TRUNCATE TABLE `usuarios`;
TRUNCATE TABLE `zonas_seguras`;
TRUNCATE TABLE `municipios`;
TRUNCATE TABLE `provincias`;
TRUNCATE TABLE `categorias`;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 1. SEEDS: Provincias de la República Dominicana (32 Divisiones Territoriales)
-- -----------------------------------------------------------------------------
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
-- 3. SEEDS: Zonas Seguras de Encuentro en RD
-- -----------------------------------------------------------------------------
INSERT INTO `zonas_seguras` (`id`, `provincia_id`, `municipio_id`, `nombre`, `direccion`, `tipo`, `horario_recomendado`, `lat`, `lng`) VALUES
-- Gran Santo Domingo / Distrito Nacional
(1, 1, 1, 'Ágora Mall', 'Av. John F. Kennedy con Av. Abraham Lincoln', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.4830, -69.9400),
(2, 1, 1, 'Sambil Santo Domingo', 'Av. John F. Kennedy esq. Paseo Los Aviadores', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.4820, -69.9130),
(3, 1, 1, 'Galería 360', 'Av. John F. Kennedy, Jardines Metropolitanos', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.4845, -69.9380),
(4, 1, 1, 'Downtown Center', 'Av. Núñez de Cáceres esq. Rómulo Betancourt, Bella Vista', 'plaza_comercial', '10:00 AM - 8:00 PM', 18.4505, -69.9535),
(5, 1, 1, 'BlueMall Santo Domingo', 'Av. Winston Churchill esq. Gustavo Mejía Ricart, Piantini', 'plaza_comercial', '10:00 AM - 8:00 PM', 18.4715, -69.9415),
(6, 1, 1, 'Estación Metro Juan Pablo Duarte', 'Intersección Línea 1 y Línea 2, Av. Máximo Gómez esq. JFK', 'metro_estacion', '7:00 AM - 8:00 PM', 18.4835, -69.9145),
(7, 1, 1, 'Estación Metro Centro de los Héroes', 'Terminal Sur L1, La Feria / Centro de los Héroes', 'metro_estacion', '7:00 AM - 8:00 PM', 18.4485, -69.9300),
(8, 1, 1, 'Multicentro La Sirena Churchill', 'Av. Winston Churchill esq. Ángel Severo Cabral', 'supermercado', '8:30 AM - 8:00 PM', 18.4680, -69.9420),

-- Santo Domingo Este, Norte y Oeste
(9, 2, 2, 'Megacentro', 'Av. San Vicente de Paúl esq. Carretera Mella, SDE', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.5085, -69.8550),
(10, 2, 2, 'Coral Mall', 'Autopista de San Isidro esq. Charles de Gaulle, SDE', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.4965, -69.8320),
(11, 2, 3, 'Estación Metro Mamá Tingó', 'Terminal Norte L1, Hermanas Mirabal, Villa Mella, SDN', 'metro_estacion', '7:00 AM - 7:30 PM', 18.5440, -69.9075),
(12, 2, 4, 'Occidental Mall', 'Prolongación 27 de Febrero, Manoguayabo, SDO', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.4645, -69.9920),
(13, 2, 4, 'Estación Metro María Montez', 'Terminal Oeste L2, KM 9 Autopista Duarte, SDO', 'metro_estacion', '7:00 AM - 8:00 PM', 18.4905, -69.9675),
(14, 2, 2, 'Terminal Teleférico Gualey / Sabana Perdida', 'Estación de conexión Teleférico de Santo Domingo', 'teleferico_estacion', '7:00 AM - 7:00 PM', 18.5060, -69.8820),

-- Santiago de los Caballeros
(15, 3, 9, 'Plaza Internacional Santiago', 'Av. Juan Pablo Duarte esq. Calle México', 'plaza_comercial', '9:00 AM - 8:00 PM', 19.4520, -70.6860),
(16, 3, 9, 'Bella Terra Mall', 'Av. Juan Pablo Duarte, La Esmeralda', 'plaza_comercial', '10:00 AM - 8:00 PM', 19.4545, -70.6840),
(17, 3, 9, 'Monumento a los Héroes (Área Vigilada POLITUR)', 'Calle del Sol esq. Av. Francia', 'espacio_publico_vigilado', '9:00 AM - 6:00 PM', 19.4510, -70.6910),
(18, 3, 9, 'La Sirena Calle El Sol', 'Calle El Sol esq. San Luis, Centro de Santiago', 'supermercado', '8:30 AM - 7:30 PM', 19.4530, -70.7020),

-- San Cristóbal
(19, 4, 16, 'Plaza San Cristóbal', 'Av. Constitución esq. Padre Ayala', 'plaza_comercial', '9:00 AM - 7:00 PM', 18.4180, -70.1060),

-- La Vega
(20, 5, 21, 'Plaza Jacaranda', 'KM 1 Autopista Duarte, Entrada a La Vega', 'plaza_comercial', '8:00 AM - 8:00 PM', 19.2080, -70.5180),
(21, 5, 23, 'Parque Central de Jarabacoa', 'Calle Duarte esq. Mario Nelson Galán', 'espacio_publico_vigilado', '9:00 AM - 6:00 PM', 19.1210, -70.6410),

-- Puerto Plata
(22, 6, 25, 'Plaza Playa Dorada Mall', 'Complejo Turístico Playa Dorada', 'plaza_comercial', '9:00 AM - 7:00 PM', 19.7680, -70.6420),
(23, 6, 25, 'Malecón de Puerto Plata (Frente a POLITUR)', 'Av. General Gregorio Luperón', 'espacio_publico_vigilado', '9:00 AM - 6:00 PM', 19.8000, -70.6870),

-- San Pedro de Macorís
(24, 7, 30, 'Jumbo San Pedro de Macorís', 'Av. Alberto Caamaño Deñó esq. Av. Independencia', 'supermercado', '8:30 AM - 8:00 PM', 18.4610, -69.3080),

-- Duarte (San Francisco de Macorís)
(25, 8, 33, 'Palmares Mall', 'Av. Antonio Guzmán Fernández, Salida a Santo Domingo', 'plaza_comercial', '9:00 AM - 8:00 PM', 19.2840, -70.2450),

-- La Romana
(26, 9, 37, 'Multiplaza La Romana', 'Av. Padre Abreu esq. Francisco Alberto Caamaño', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.4350, -68.9770),

-- La Altagracia (Higüey y Bávaro - Punta Cana)
(27, 12, 46, 'Multiplaza Higüey', 'Av. Hermanos Trejo esq. Prolongación La Altagracia', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.6180, -68.7180),
(28, 12, 47, 'San Juan Shopping Center Bávaro', 'Cruce de Coco Loco, Av. Barceló, Punta Cana', 'plaza_comercial', '9:00 AM - 8:00 PM', 18.6360, -68.4060),
(29, 12, 47, 'BlueMall Puntacana', 'Boulevard Turístico del Este, Punta Cana', 'plaza_comercial', '10:00 AM - 8:00 PM', 18.5580, -68.3750),

-- Espaillat (Moca)
(30, 11, 43, 'Parque Central Cáceres de Moca', 'Calle Rosario esq. Sánchez', 'espacio_publico_vigilado', '9:00 AM - 6:00 PM', 19.3930, -70.5260),

-- Monseñor Nouel (Bonao)
(31, 16, 57, 'Plaza Jacaranda Bonao / Parada Típica Bonao', 'Autopista Duarte KM 82', 'plaza_comercial', '8:00 AM - 8:00 PM', 18.9410, -70.4120),

-- Peravia (Baní)
(32, 17, 60, 'Sirena Market Baní', 'Carretera Sánchez esq. Av. Fabio F. Herrera', 'supermercado', '8:30 AM - 8:00 PM', 18.2810, -70.3340);

-- -----------------------------------------------------------------------------
-- 4. SEEDS: Categorías de Bienes y Talentos
-- -----------------------------------------------------------------------------
INSERT INTO `categorias` (`id`, `nombre`, `slug`, `descripcion`, `icono`, `tipo_permitido`, `orden`, `activo`) VALUES
(1, 'Celulares y Tecnología', 'celulares-tecnologia', 'Smartphones, laptops, tablets, accesorios y gadgets reutilizables', 'device-mobile', 'bien', 1, 1),
(2, 'Hogar, Muebles y Deco', 'hogar-muebles-deco', 'Mobiliario, electrodomésticos pequeños, iluminación y decoración', 'home', 'bien', 2, 1),
(3, 'Herramientas y Construcción', 'herramientas-construccion', 'Taladros, sierras, escaleras, pintura e insumos para el hogar', 'tool', 'bien', 3, 1),
(4, 'Ropa, Calzado y Moda', 'ropa-calzado-moda', 'Moda circular, prendas vintage, zapatos y carteras en excelente estado', 'shirt', 'bien', 4, 1),
(5, 'Electrodomésticos Grandes', 'electrodomesticos-grandes', 'Neveras, lavadoras, estufas, microondas y aires acondicionados', 'refrigerator', 'bien', 5, 1),
(6, 'Deportes, Bicis y Fitness', 'deportes-bicis-fitness', 'Bicicletas, mancuernas, patines, artículos deportivos y camping', 'bike', 'bien', 6, 1),
(7, 'Libros, Cursos y Juegos', 'libros-cursos-juegos', 'Libros escolares, novelas, cómics, consolas y juegos de mesa', 'book', 'bien', 7, 1),
(8, 'Bebés, Niños y Juguetes', 'bebes-ninos-juguetes', 'Coches, cunas, ropa infantil, juguetes y artículos de maternidad', 'baby-carriage', 'bien', 8, 1),
(9, 'Instrumentos Musicales y Audio', 'instrumentos-audio', 'Guitarras, teclados, bocinas bluetooth, micrófonos y sonido', 'music', 'bien', 9, 1),
(10, 'Oficios y Reparaciones Técnicas', 'oficios-reparaciones', 'Plomería, electricidad, albañilería, cerrajería y mecánica ligera', 'wrench', 'talento', 10, 1),
(11, 'Servicios Digitales y Diseño', 'servicios-digitales-diseno', 'Diseño gráfico, páginas web, edición de video, marketing digital', 'code', 'talento', 11, 1),
(12, 'Clases Particulares e Idiomas', 'clases-idiomas', 'Tutorías escolares, inglés, francés, música y refuerzo académico', 'school', 'talento', 12, 1),
(13, 'Belleza, Estética y Bienestar', 'belleza-estetica-bienestar', 'Peluquería, barbería, masajes, entrenamiento personal y nutrición', 'sparkles', 'talento', 13, 1),
(14, 'Gastronomía y Repostería Casera', 'gastronomia-reposteria', 'Pasteles artesanales, picaderas criollas, catering para eventos', 'cake', 'talento', 14, 1),
(15, 'Transporte y Fletes Locales', 'transporte-fletes', 'Mudanzas ligeras, transporte de paquetes y traslados comunitarios', 'truck', 'talento', 15, 1),
(16, 'Varios y Misceláneos', 'varios-miscelaneos', 'Intercambio libre de otros bienes o habilidades especiales', 'dots-circle-horizontal', 'ambos', 16, 1);

-- -----------------------------------------------------------------------------
-- 5. SEEDS: Usuario Administrador Inicial + Wallet
-- Teléfono: +18095550000 | OTP de prueba: 123456
-- -----------------------------------------------------------------------------
INSERT INTO `usuarios` (
    `id`, `telefono`, `nombre`, `email`, `provincia_id`, `municipio_id`, 
    `direccion_referencia`, `bio`, `kyc_nivel`, `kyc_estado`, `reputacion_puntos`, 
    `calificacion_promedio`, `rol`, `estado`
) VALUES (
    1,
    '+18095550000',
    'Administrador TruequeRD',
    'admin@truequerd.com',
    1,
    1,
    'Sede Central TruequeRD, Santo Domingo',
    'Cuenta oficial de administración y soporte de la comunidad TruequeRD.',
    'nivel_2_identidad',
    'aprobado',
    500,
    5.00,
    'admin',
    'activo'
);

-- Wallet comunitaria para el usuario Administrador
INSERT INTO `wallets` (`id`, `usuario_id`, `saldo_trukes`, `saldo_bloqueado`, `total_ingresado_historico`, `total_gastado_historico`) 
VALUES (1, 1, 1000.00, 0.00, 1000.00, 0.00);

-- Registro en ledger de bienvenida
INSERT INTO `ledger_trukes` (
    `transaccion_hash`, `tipo_movimiento`, `wallet_origen_id`, `wallet_destino_id`, 
    `monto`, `comision_plataforma_5pct`, `descripcion`
) VALUES (
    SHA2('GENESIS_TRUEQUERD_ADMIN_WALLET_2026', 256),
    'bono_registro',
    NULL,
    1,
    1000.00,
    0.00,
    'Emisión Génesis TruequeRD para cuenta administrativa'
);
