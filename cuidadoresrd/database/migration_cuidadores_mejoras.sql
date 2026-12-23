-- =============================================================================
-- CuidadoresRD - Migración Mejoras Pre-Migración
-- 1. Certificados privados + Cláusula anti-pagos en proveedores_perfil
-- 2. Pago adjunto + Decisión proveedor + Reportes en solicitudes_servicio
-- 3. Chat bloqueado hasta confirmar pago/pre-pago (solicitud_mensajes)
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `proveedores_perfil`
    ADD COLUMN `certificados_archivo` VARCHAR(255) NULL AFTER `licencia_clinica_foto`,
    ADD COLUMN `certificados_estado` ENUM('no_enviado', 'pendiente', 'aprobado', 'rechazado') NOT NULL DEFAULT 'no_enviado' AFTER `certificados_archivo`,
    ADD COLUMN `certificados_motivo_rechazo` VARCHAR(255) NULL AFTER `certificados_estado`,
    ADD COLUMN `acepta_clausula_antipagos` TINYINT(1) NOT NULL DEFAULT 0 AFTER `certificados_motivo_rechazo`;

ALTER TABLE `solicitudes_servicio`
    ADD COLUMN `estado_pago` ENUM('sin_pago', 'pendiente_validacion', 'prepagado', 'pagado', 'rechazado') NOT NULL DEFAULT 'sin_pago' AFTER `estado`,
    ADD COLUMN `referencia_pago` VARCHAR(100) NULL AFTER `estado_pago`,
    ADD COLUMN `comprobante_pago` VARCHAR(255) NULL AFTER `referencia_pago`,
    ADD COLUMN `decision_proveedor` ENUM('pendiente', 'aprobada', 'rechazada') NOT NULL DEFAULT 'pendiente' AFTER `comprobante_pago`,
    ADD COLUMN `reporte_cuidado` TEXT NULL AFTER `decision_proveedor`,
    ADD COLUMN `recomendaciones_cuidado` TEXT NULL AFTER `reporte_cuidado`,
    ADD COLUMN `reporte_fecha` DATETIME NULL AFTER `recomendaciones_cuidado`;

CREATE TABLE IF NOT EXISTS `solicitud_mensajes` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `solicitud_id` BIGINT UNSIGNED NOT NULL,
    `sender_id` INT UNSIGNED NOT NULL,
    `mensaje` TEXT NOT NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_sm_sol` (`solicitud_id`, `creado_en`),
    CONSTRAINT `fk_sm_sol` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes_servicio` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_sm_sender` FOREIGN KEY (`sender_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
