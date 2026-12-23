-- =============================================================================
-- TruequeRD - Migración incremental: Botón "Necesito" y Catálogo de Necesidades
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `publicaciones`
    ADD COLUMN `intencion` ENUM('ofrecer', 'necesito') NOT NULL DEFAULT 'ofrecer' AFTER `tipo`,
    ADD KEY `idx_pub_intencion` (`intencion`);
