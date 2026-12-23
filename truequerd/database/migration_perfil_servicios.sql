-- =============================================================================
-- TruequeRD - Migración Perfil: Credenciales Privadas, Modalidad y Pagos 9%/91%
-- Compatible con MySQL / MariaDB en local y cPanel (sin IF NOT EXISTS en ALTER)
-- =============================================================================
SET NAMES utf8mb4;

ALTER TABLE `usuarios`
    ADD COLUMN `titulo_especialidad` VARCHAR(160) NULL AFTER `kyc_motivo_rechazo`,
    ADD COLUMN `credencial_archivo` VARCHAR(255) NULL AFTER `titulo_especialidad`,
    ADD COLUMN `credencial_estado` ENUM('no_enviado', 'pendiente', 'aprobado', 'rechazado') NOT NULL DEFAULT 'no_enviado' AFTER `credencial_archivo`,
    ADD COLUMN `credencial_motivo_rechazo` VARCHAR(255) NULL AFTER `credencial_estado`,
    ADD COLUMN `modalidad_servicio` ENUM('solo_trueque', 'solo_pago_online', 'ambos') NOT NULL DEFAULT 'solo_trueque' AFTER `credencial_motivo_rechazo`,
    ADD COLUMN `tarifa_tipo` ENUM('por_hora', 'por_servicio') NULL AFTER `modalidad_servicio`,
    ADD COLUMN `tarifa_monto` DECIMAL(10,2) NULL AFTER `tarifa_tipo`,
    ADD COLUMN `tarifa_moneda` ENUM('DOP', 'USD') NOT NULL DEFAULT 'DOP' AFTER `tarifa_monto`;

CREATE TABLE IF NOT EXISTS `service_orders` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `provider_id` INT UNSIGNED NOT NULL,
    `client_id` INT UNSIGNED NOT NULL,
    `tarifa_tipo` ENUM('por_hora', 'por_servicio') NOT NULL,
    `tarifa_moneda` ENUM('DOP', 'USD') NOT NULL DEFAULT 'DOP',
    `cantidad_unidades` DECIMAL(6,2) NOT NULL DEFAULT 1.00,
    `monto_bruto` DECIMAL(10,2) NOT NULL,
    `comision_plataforma_9` DECIMAL(10,2) NOT NULL,
    `pago_neto_proveedor_91` DECIMAL(10,2) NOT NULL,
    `descripcion_solicitud` VARCHAR(500) NOT NULL,
    `estado` ENUM('pendiente_pago', 'pagado_retenido', 'completado_liberado', 'cancelado') NOT NULL DEFAULT 'pagado_retenido',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_so_provider` (`provider_id`, `estado`),
    KEY `idx_so_client` (`client_id`),
    CONSTRAINT `fk_so_provider` FOREIGN KEY (`provider_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_so_client` FOREIGN KEY (`client_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
