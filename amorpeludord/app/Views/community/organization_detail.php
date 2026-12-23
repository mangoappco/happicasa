<?php
declare(strict_types=1);
/** @var array $org */

$backUrl = url('organizaciones');
$backLabel = 'Volver a organizaciones';
require APP_PATH . '/Views/partials/_back_button.php';

$waNumber = preg_replace('/\D+/', '', (string)($org['whatsapp_contacto'] ?? ''));
$waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hola ' . $org['nombre_org'] . ', les escribo desde AmorPeludo RD.');
?>

<div class="ap-detail-layout">
    <div class="ap-surface">
        <span class="ap-org-type"><?= e(ucfirst(str_replace('_', ' ', (string)$org['tipo_org']))) ?></span>
        <h1 class="ap-hero__title"><?= e($org['nombre_org']) ?></h1>
        <p class="ap-hero__subtitle"><?= e($org['direccion']) ?> · <?= e($org['municipio_nombre']) ?>, <?= e($org['provincia_nombre']) ?></p>

        <div class="ap-trust-badges">
            <?php if (!empty($org['verificada'])): ?>
                <span class="ap-trust-badge">
                    <span class="material-symbols-rounded sm" aria-hidden="true">verified</span>
                    Organización Verificada
                </span>
            <?php endif; ?>
            <?php if (!empty($org['rnc_registro'])): ?>
                <span class="ap-trust-badge">
                    <span class="material-symbols-rounded sm" aria-hidden="true">badge</span>
                    RNC: <?= e($org['rnc_registro']) ?>
                </span>
            <?php endif; ?>
        </div>

        <h2>Misión y labor comunitaria</h2>
        <p><?= nl2br(e($org['descripcion'])) ?></p>
    </div>

    <aside class="ap-surface">
        <h2>Contacto directo</h2>
        <p><strong>WhatsApp:</strong> <?= e($org['whatsapp_contacto']) ?></p>
        <p><strong>Cobertura:</strong> <?= e($org['municipio_nombre']) ?>, <?= e($org['provincia_nombre']) ?></p>
        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-block">
            <span class="material-symbols-rounded sm" aria-hidden="true">chat</span>
            Escribir por WhatsApp
        </a>
    </aside>
</div>
