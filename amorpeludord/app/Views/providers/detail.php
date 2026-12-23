<?php
declare(strict_types=1);
/** @var array $provider */

$coverUrl = uploads_url($provider['foto_portada'] ?? '', 'general');
$avatarUrl = avatar_url($provider['usuario_avatar'] ?? '');
$rate = number_format((float)($provider['tarifa_desde_rd'] ?? 0), 0, '.', ',');
$modalidadLabel = str_replace('_', ' ', (string)($provider['modalidad_tarifa'] ?? 'por visita'));
$waNumber = preg_replace('/\D+/', '', (string)($provider['usuario_telefono'] ?? ''));
$waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hola ' . ($provider['usuario_nombre'] ?? '') . ', vi tu perfil en AmorPeludo y me interesa consultar tus servicios.');

$especies = [];
if (!empty($provider['acepta_perros'])) $especies[] = 'Perros';
if (!empty($provider['acepta_gatos'])) $especies[] = 'Gatos';
if (!empty($provider['acepta_otros'])) $especies[] = 'Otros / Exóticos';
$especiesTexto = !empty($especies) ? implode(', ', $especies) : 'Consultar';
?>

<?php
$backUrl = url('catalogo');
$backLabel = 'Volver al catálogo';
require APP_PATH . '/Views/partials/_back_button.php';
?>

<div class="ap-detail-layout">
    <div>
        <div class="ap-surface">
            <img src="<?= e($coverUrl) ?>" alt="<?= e($provider['titulo_profesional']) ?>" class="ap-detail-cover">

            <div class="ap-provider-card__header">
                <img src="<?= e($avatarUrl) ?>" alt="<?= e($provider['usuario_nombre']) ?>" class="avatar avatar-lg">
                <div>
                    <h1 class="ap-hero__title"><?= e($provider['usuario_nombre']) ?></h1>
                    <p class="ap-hero__subtitle"><?= e($provider['titulo_profesional']) ?></p>
                </div>
            </div>

            <div class="ap-trust-badges">
                <span class="ap-trust-badge">
                    <span class="material-symbols-rounded" aria-hidden="true">badge</span>
                    Cédula Verificada
                </span>
                <?php if (!empty($provider['es_veterinario']) && !empty($provider['licencia_vet_numero'])): ?>
                    <span class="ap-trust-badge">
                        <span class="material-symbols-rounded" aria-hidden="true">medical_services</span>
                        Exequátur Veterinario: <?= e($provider['licencia_vet_numero']) ?>
                    </span>
                <?php endif; ?>
                <?php if (($provider['certificados_estado'] ?? '') === 'aprobado'): ?>
                    <span class="ap-trust-badge">
                        <span class="material-symbols-rounded" aria-hidden="true">workspace_premium</span>
                        Certificados Verificados
                    </span>
                <?php endif; ?>
                <span class="ap-trust-badge">
                    <span class="material-symbols-rounded" aria-hidden="true">location_on</span>
                    <?= e($provider['municipio_nombre']) ?>, <?= e($provider['provincia_nombre']) ?>
                </span>
                <span class="ap-trust-badge">
                    <span class="material-symbols-rounded" aria-hidden="true">work_history</span>
                    <?= (int)($provider['anos_experiencia'] ?? 0) ?> años de experiencia
                </span>
            </div>

            <h2>Sobre el servicio</h2>
            <p><?= nl2br(e($provider['descripcion_servicio'] ?? '')) ?></p>
        </div>

        <div class="ap-surface">
            <h2>Servicios ofrecidos</h2>
            <div class="ap-service-list">
                <?php foreach (($provider['servicios'] ?? []) as $srv): ?>
                    <div class="ap-service-item">
                        <span class="material-symbols-rounded" aria-hidden="true"><?= e($srv['icono']) ?></span>
                        <div>
                            <strong><?= e($srv['nombre']) ?></strong>
                            <p><?= e($srv['descripcion']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <aside class="ap-surface">
        <h2>Tarifa y contacto</h2>
        <p class="ap-provider-card__price">Desde RD$ <?= e($rate) ?> / <?= e($modalidadLabel) ?></p>
        <p><strong>Especies aceptadas:</strong> <?= e($especiesTexto) ?></p>
        <?php if (!empty($provider['direccion_referencia'])): ?>
            <p><strong>Zona:</strong> <?= e($provider['direccion_referencia']) ?></p>
        <?php endif; ?>
        <p><strong>Estado:</strong> <?= !empty($provider['disponible_hoy']) ? 'Disponible hoy' : 'Consultar disponibilidad' ?></p>

        <a href="<?= e(url('solicitar-servicio/' . $provider['slug'])) ?>" class="btn btn-primary btn-block mb-8">
            <span class="material-symbols-rounded" aria-hidden="true">payments</span>
            Solicitar Cita y Pagar Servicio
        </a>

        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-block">
            <span class="material-symbols-rounded" aria-hidden="true">chat</span>
            Contactar por WhatsApp
        </a>
    </aside>
</div>
