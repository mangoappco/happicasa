-- =============================================================================
-- Migración incremental: 4 Centros Regionales + Donaciones a Organizaciones (MySQL)
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `organizaciones`
    ADD COLUMN `recaudado_rd` DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `verificada`,
    ADD COLUMN `insumos_recibidos` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `recaudado_rd`;

ALTER TABLE `centros_veterinarios_metas`
    ADD COLUMN `region` ENUM('norte', 'sur', 'este', 'oeste') NOT NULL DEFAULT 'norte' AFTER `id`,
    ADD COLUMN `cobertura_regional` VARCHAR(160) NOT NULL DEFAULT '' AFTER `region`,
    ADD COLUMN `es_piloto` TINYINT(1) NOT NULL DEFAULT 0 AFTER `cobertura_regional`;

ALTER TABLE `donaciones_centros`
    ADD COLUMN `destino_tipo` ENUM('centro', 'organizacion') NOT NULL DEFAULT 'centro' AFTER `id`,
    MODIFY COLUMN `centro_id` INT UNSIGNED NULL,
    ADD COLUMN `organizacion_id` INT UNSIGNED NULL AFTER `centro_id`,
    ADD CONSTRAINT `fk_dc_org` FOREIGN KEY (`organizacion_id`) REFERENCES `organizaciones` (`id`) ON DELETE CASCADE;

SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM `donaciones_centros`;
DELETE FROM `centros_veterinarios_metas`;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `centros_veterinarios_metas` (`id`, `region`, `cobertura_regional`, `es_piloto`, `provincia_id`, `municipio_id`, `nombre_centro`, `meta_rd`, `recaudado_rd`, `insumos_meta`, `insumos_recibidos`, `estado`) VALUES
(1, 'norte', 'Puerto Plata / Santiago · Costa Norte y Cibao', 1, 6, 25, '1. Centro Norte — Costa Norte y Cibao (Piloto)', 1500000.00, 385000.00, 500, 165, 'recaudando'),
(2, 'sur', 'Azua / Barahona · Región Sur', 0, 15, 55, '2. Centro Sur — Región Sur', 1200000.00, 120000.00, 400, 45, 'recaudando'),
(3, 'este', 'La Romana / San Pedro · Región Este', 0, 9, 37, '3. Centro Este — Región Este', 1350000.00, 195000.00, 450, 70, 'recaudando'),
(4, 'oeste', 'San Juan / Elías Piña · Región fronteriza y suroeste', 0, 10, 40, '4. Centro Oeste — Región Fronteriza y Suroeste', 1100000.00, 95000.00, 350, 30, 'recaudando');
