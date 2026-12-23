-- =============================================================================
-- AmorPeludoRD - Migración incremental: Animales Desaparecidos + Ubicación
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `alertas_rescate`
    ADD COLUMN `tipo_alerta` ENUM('rescate', 'desaparecido') NOT NULL DEFAULT 'rescate' AFTER `usuario_id`,
    ADD COLUMN `fecha_extravio` DATE NULL AFTER `especie`,
    ADD COLUMN `latitud` DECIMAL(10,7) NULL AFTER `ubicacion_referencia`,
    ADD COLUMN `longitud` DECIMAL(10,7) NULL AFTER `latitud`,
    MODIFY COLUMN `estado` ENUM('activa', 'en_proceso', 'rescatado', 'encontrado') NOT NULL DEFAULT 'activa';
