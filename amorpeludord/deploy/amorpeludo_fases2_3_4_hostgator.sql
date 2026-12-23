-- =============================================================================
-- AmorPeludo - Migración Incremental Segura (Fase 1 -> Fases 2, 3 y 4)
-- Ejecutar en phpMyAdmin sobre la BD existente: mangoapp_amorpeludo
-- NO borra ni altera usuarios, proveedores ni documentos creados en Fase 1.
-- =============================================================================
SET NAMES utf8mb4;

-- Asegurar usuarios demo referenciados por seeds de Fases 2 y 3 (sin sobrescribir existentes)
INSERT IGNORE INTO `usuarios` (`id`, `telefono`, `nombre`, `email`, `provincia_id`, `municipio_id`, `direccion_referencia`, `bio`, `avatar`, `rol`, `estado`) VALUES
(2, '+18095551100', 'Dra. Camila Méndez', 'camila.vet@amorpeludo.do', 1, 1, 'Piantini, Distrito Nacional', 'Médico Veterinario egresada de la UNPHU con 7 años de experiencia en medicina preventiva.', 'avatars/camila_avatar.webp', 'proveedor', 'activo'),
(3, '+18295552200', 'Luis Alberto Marte', 'luis.paseos@amorpeludo.do', 3, 9, 'Los Jardines Metropolitanos, Santiago', 'Paseador certificado y cuidador canino con experiencia en razas medianas y grandes.', 'avatars/luis_avatar.webp', 'proveedor', 'activo'),
(4, '+18095553300', 'Sofía Almonte', 'sofia.cuido@amorpeludo.do', 2, 2, 'Alma Rosa I, Santo Domingo Este', 'Cuidadora a domicilio para perros y gatos, con seguimiento por fotos y administración de medicación oral.', 'avatars/sofia_avatar.webp', 'proveedor', 'activo');

-- FASE 2: Publicaciones iniciales de Adopción (INSERT IGNORE para no duplicar)
INSERT IGNORE INTO `adopciones_publicaciones` (`id`, `usuario_id`, `nombre_peludo`, `slug`, `especie`, `raza`, `tamano`, `sexo`, `edad_aprox`, `provincia_id`, `municipio_id`, `descripcion`, `vacunado`, `desparasitado`, `esterilizado`, `foto_principal`, `estado`) VALUES
(1, 2, 'Toby', 'toby-cachorro-mestizo', 'perro', 'Mestizo', 'mediano', 'macho', '5 meses', 1, 1, 'Cachorro alegre, sociable con niños y otros perros. Rescatado en Piantini, ya cuenta con su esquema inicial de vacunas y desparasitación al día.', 1, 1, 0, 'mascotas/toby_cachorro.webp', 'disponible'),
(2, 3, 'Milo', 'milo-gato-naranja-criollo', 'gato', 'Criollo Naranja', 'pequeno', 'macho', '1 año', 3, 9, 'Gato tranquilo y cariñoso, acostumbrado a interiores y caja de arena. Esterilizado, vacunado y desparasitado en Santiago.', 1, 1, 1, 'mascotas/milo_gato.webp', 'disponible'),
(3, 4, 'Nala', 'nala-mestiza-santo-domingo-este', 'perro', 'Mestiza Labrador', 'grande', 'hembra', '2 años', 2, 2, 'Perra noble, protectora y muy obediente en paseos con correa. Ideal para hogar con patio o caminatas diarias en Santo Domingo Este.', 1, 1, 1, 'mascotas/nala_perra.webp', 'disponible');

-- FASE 3: Organizaciones, Brigada Vial, Alertas de Rescate y Guías Educativas
INSERT IGNORE INTO `organizaciones` (`id`, `usuario_id`, `nombre_org`, `slug`, `tipo_org`, `rnc_registro`, `provincia_id`, `municipio_id`, `direccion`, `whatsapp_contacto`, `descripcion`, `logo`, `verificada`, `estado`) VALUES
(1, 2, 'Fundación Huellas del Caribe RD', 'fundacion-huellas-del-caribe-rd', 'fundacion', '430-19284-2', 1, 1, 'Ensanche Naco, Distrito Nacional', '+18095557100', 'Rescate, rehabilitación veterinaria y jornadas de esterilización comunitaria en el Gran Santo Domingo.', NULL, 1, 'activa'),
(2, 3, 'Refugio Esperanza Cibao', 'refugio-esperanza-cibao', 'refugio', '430-88412-9', 3, 9, 'Gurabo, Santiago de los Caballeros', '+18295557200', 'Albergue temporal libre de jaulas para perros rescatados de la calle y coordinación de adopciones responsables en el Cibao.', NULL, 1, 'activa'),
(3, 4, 'Brigada Rescate Oriental', 'brigada-rescate-oriental', 'rescatista_independiente', NULL, 2, 2, 'Alma Rosa II, Santo Domingo Este', '+18495557300', 'Red ciudadana de respuesta rápida para rescates viales, hogares temporales y traslados de emergencia.', NULL, 0, 'activa');

INSERT IGNORE INTO `brigada_vial_reportes` (`id`, `usuario_id`, `provincia_id`, `municipio_id`, `ubicacion_vial`, `especie`, `descripcion_situacion`, `foto_reporte`, `estado`, `atendido_por_org_id`) VALUES
(1, 3, 1, 1, 'Av. 27 de Febrero esq. Ortega y Gasset, Distrito Nacional', 'perro', 'Perro mediano desorientado en el lateral derecho; no presenta heridas visibles pero corre riesgo por el tráfico.', NULL, 'en_camino', 1),
(2, 4, 2, 2, 'Autopista Las Américas km 14, Santo Domingo Este', 'gato', 'Gatito atrapado cerca de la baranda central, requiere jaula trampa para levantamiento seguro.', NULL, 'reportado', NULL);

INSERT IGNORE INTO `alertas_rescate` (`id`, `usuario_id`, `provincia_id`, `municipio_id`, `titulo`, `urgencia`, `especie`, `descripcion`, `ubicacion_referencia`, `telefono_contacto`, `foto_alerta`, `estado`) VALUES
(1, 2, 1, 1, 'Cachorra herida requiere hogar temporal urgente', 'alta', 'perro', 'Rescatada tras lluvia intensa, ya estabilizada en consulta veterinaria. Necesita hogar de paso por 15 días mientras completa antibióticos.', 'Gazcue, Distrito Nacional', '+18095551100', NULL, 'activa'),
(2, 3, 3, 9, 'Camada de 3 gatitos lactantes busca nodriza', 'media', 'gato', 'Encontrados en caja cerrada en Los Jardines. Buscamos voluntario con experiencia en biberón o gata lactante en Santiago.', 'Los Jardines Metropolitanos, Santiago', '+18295552200', NULL, 'activa');

INSERT IGNORE INTO `guias_cuidados` (`id`, `autor_id`, `especie`, `tema`, `titulo`, `slug`, `resumen`, `contenido`, `publicado`) VALUES
(1, 2, 'general', 'primeros_auxilios', 'Qué hacer ante un golpe de calor en el clima tropical de RD', 'golpe-de-calor-clima-tropical-rd', 'Señales tempranas de alerta y pasos seguros para estabilizar a tu perro o gato antes de llegar al veterinario.', 'En el clima cálido de República Dominicana, nunca dejes a tu mascota dentro de un vehículo estacionado ni la pasees sobre asfalto caliente entre las 11:00 a. m. y las 4:00 p. m.\n\nSeñales de alerta: jadeo excesivo, encías muy rojas, debilidad o salivación espesa.\n\nPrimeros auxilios: traslada al animal a la sombra, humedece sus patas, cuello y abdomen con agua fresca (nunca hielo directo) y ofrece pequeños sorbos de agua mientras contactas a un veterinario.', 1),
(2, 2, 'perro', 'vacunacion', 'Esquema esencial de vacunación y desparasitación canina', 'esquema-vacunacion-desparasitacion-canina', 'Calendario recomendado desde las 6 semanas hasta el refuerzo anual para prevenir parvovirus, moquillo y leptospirosis.', 'La prevención salva vidas y reduce costos médicos de emergencia.\n\n1. A las 6-8 semanas: primera desparasitación y vacuna múltiple inicial.\n2. Cada 21 días hasta las 16 semanas: refuerzos indicados por tu veterinario colegiado.\n3. Desde los 3 meses: vacuna antirrábica obligatoria y control mensual contra gusano del corazón (dirofilaria), muy frecuente en zonas costeras y húmedas de RD.', 1),
(3, 2, 'gato', 'nutricion', 'Hidratación y nutrición segura para gatos de interior', 'hidratacion-nutricion-gatos-interior', 'Cómo prevenir problemas renales y qué alimentos humanos están prohibidos para felinos.', 'Los gatos domésticos suelen beber poca agua de forma natural. Ubica bebederos amplios lejos de la caja de arena y combina alimento seco de calidad con alimento húmedo.\n\nAlimentos prohibidos: cebolla, ajo, uvas, chocolate, cafeína, huesos cocidos y lácteos con lactosa.', 1);

-- FASE 4: Centros Veterinarios Metas (INSERT IGNORE por si ya existen de Fase 1)
INSERT IGNORE INTO `centros_veterinarios_metas` (`id`, `provincia_id`, `municipio_id`, `nombre_centro`, `meta_rd`, `recaudado_rd`, `insumos_meta`, `insumos_recibidos`, `estado`) VALUES
(1, 1, 1, 'Centro Veterinario Comunitario Distrito Nacional', 1500000.00, 320000.00, 500, 140, 'recaudando'),
(2, 3, 9, 'Centro Veterinario Comunitario Santiago', 1200000.00, 185000.00, 400, 85, 'recaudando');