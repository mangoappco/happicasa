<?php
declare(strict_types=1);
/** @var array $provider */

$backUrl = url('proveedores');
$backLabel = 'Volver a cuidadores';
require APP_PATH . '/Views/partials/_back_button.php';
?>
<div class="care-sim-grid">
    <div class="care-surface">
        <img src="<?= e(uploads_url($provider['foto_portada'] ?? '', 'general')) ?>" alt="<?= e($provider['titulo_profesional']) ?>" class="care-detail-cover">

        <div class="care-pkg-card__top">
            <span class="care-pkg-level">Cédula Verificada</span>
            <?php if (!empty($provider['licencia_clinica_numero'])): ?>
                <span class="care-pkg-badge-gold">Licencia / Exequátur: <?= e($provider['licencia_clinica_numero']) ?></span>
            <?php endif; ?>
            <?php if (($provider['certificados_estado'] ?? '') === 'aprobado'): ?>
                <span class="care-pkg-level">Certificados Verificados</span>
            <?php endif; ?>
        </div>
        <div class="care-provider-head mt-8">
            <img src="<?= e(avatar_url($provider['usuario_avatar'] ?? '')) ?>" alt="<?= e($provider['usuario_nombre']) ?>" class="avatar avatar-lg">
            <div>
                <h1 class="care-hero__title"><?= e($provider['usuario_nombre']) ?></h1>
                <p class="care-hero__subtitle"><?= e($provider['titulo_profesional']) ?> · <?= e($provider['municipio_nombre']) ?>, <?= e($provider['provincia_nombre']) ?></p>
            </div>
        </div>

        <h2>Perfil profesional</h2>
        <p><?= nl2br(e($provider['biografia'])) ?></p>

        <h2>Niveles de servicio y tarifas</h2>
        <?php foreach (($provider['paquetes'] ?? []) as $pkg): ?>
            <?php
            $rate = !empty($pkg['usa_tarifa_sugerida']) ? (float)$pkg['tarifa_base_rd'] : (float)($pkg['tarifa_personalizada_rd'] ?? $pkg['tarifa_base_rd']);
            $mod = !empty($pkg['usa_tarifa_sugerida']) ? $pkg['modalidad_sugerida'] : $pkg['modalidad_personalizada'];
            ?>
            <div class="care-pkg-option flex-between">
                <div>
                    <strong>Nivel <?= (int)$pkg['nivel'] ?> · <?= e($pkg['nombre']) ?></strong>
                    <div class="care-pkg-card__meta">
                        <?= !empty($pkg['usa_tarifa_sugerida']) ? 'Tarifa sugerida del paquete' : 'Tarifa personalizada del profesional' ?>
                    </div>
                </div>
                <div>
                    <strong>RD$ <?= e(number_format($rate, 0, '.', ',')) ?> / <?= e($mod) ?></strong>
                    <a href="<?= e(url('solicitar?paquete=' . (int)$pkg['package_id'] . '&proveedor=' . (int)$provider['id'])) ?>" class="btn btn-primary btn-auto btn-sm">Solicitar</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <aside class="care-surface">
        <h2>Información de confianza</h2>
        <p><strong>Especialidad:</strong> <?= e($provider['especialidad_clinica']) ?></p>
        <p><strong>Experiencia:</strong> <?= (int)$provider['anos_experiencia'] ?> años</p>
        <p><strong>Disponibilidad:</strong> <?= !empty($provider['disponible_hoy']) ? 'Disponible hoy' : 'Programación previa' ?></p>
        <p><strong>Liquidación transparente:</strong> 91% llega íntegro al profesional (9% plataforma).</p>
        <a href="<?= e(url('solicitar?proveedor=' . (int)$provider['id'])) ?>" class="btn btn-primary btn-block">
            Solicitar con este profesional
        </a>
    </aside>
</div>
