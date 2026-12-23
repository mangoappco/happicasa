-- =============================================================================
-- TruequeRD - Migración: Pago previo obligatorio en trueques mixtos y bloqueo de chat
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `propuestas_trueque`
    ADD COLUMN `estado_pago` ENUM('no_aplica', 'pendiente_pago', 'prepagado_pendiente_confirmacion', 'confirmado', 'rechazado') NOT NULL DEFAULT 'no_aplica' AFTER `quien_paga_diferencia`,
    ADD COLUMN `referencia_pago` VARCHAR(100) NULL AFTER `estado_pago`,
    ADD COLUMN `comprobante_pago` VARCHAR(255) NULL AFTER `referencia_pago`,
    ADD COLUMN `retencion_plataforma_9_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER `comprobante_pago`,
    ADD COLUMN `pago_neto_91_rd` DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER `retencion_plataforma_9_rd`;
