-- =============================================================================
-- AmorPeludoRD - Migración Mejoras Pre-Migración
-- 1. Campo de certificados/diplomas privados en proveedores_perfil
-- 2. Solicitudes de servicio con pago adjunto (9% / 91%), decisión y reportes vet
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `proveedores_perfil`
    ADD COLUMN `certificados_archivo` VARCHAR(255) NULL AFTER `licencia_vet_foto`,
    ADD COLUMN `certificados_estado` ENUM('no_enviado', 'pendiente', 'aprobado', 'rechazado') NOT NULL DEFAULT 'no_enviado' AFTER `certificados_archivo`,
    ADD COLUMN `certificados_motivo_rechazo` VARCHAR(255) NULL AFTER `certificados_estado`;

CREATE TABLE IF NOT EXISTS `solicitudes_servicios` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT UNSIGNED NOT NULL,
    `proveedor_id` INT UNSIGNED NOT NULL,
    `nombre_mascota` VARCHAR(100) NOT NULL,
    `especie_mascota` VARCHAR(50) NOT NULL DEFAULT 'Perro',
    `servicio_solicitado` VARCHAR(140) NOT NULL,
    `fecha_cita` DATE NULL,
    `detalles_caso` TEXT NOT NULL,
    `monto_bruto_rd` DECIMAL(10,2) NOT NULL,
    `retencion_plataforma_9_rd` DECIMAL(10,2) NOT NULL,
    `pago_proveedor_91_rd` DECIMAL(10,2) NOT NULL,
    `estado_pago` ENUM('pendiente_validacion', 'prepagado', 'pagado', 'rechazado') NOT NULL DEFAULT 'prepagado',
    `referencia_pago` VARCHAR(100) NULL,
    `comprobante_pago` VARCHAR(255) NULL,
    `decision_proveedor` ENUM('pendiente', 'aprobada', 'rechazada') NOT NULL DEFAULT 'pendiente',
    `estado` ENUM('pendiente', 'asignada', 'completada', 'cancelada') NOT NULL DEFAULT 'pendiente',
    `reporte_veterinario` TEXT NULL,
    `recomendaciones_veterinario` TEXT NULL,
    `reporte_fecha` DATETIME NULL,
    `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY `idx_ap_ss_user` (`usuario_id`, `creado_en`),
    KEY `idx_ap_ss_prov` (`proveedor_id`, `decision_proveedor`),
    CONSTRAINT `fk_ap_ss_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ap_ss_prov` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores_perfil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
