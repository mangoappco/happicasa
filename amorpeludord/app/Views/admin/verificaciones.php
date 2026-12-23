<?php
declare(strict_types=1);
/** @var array $list */
/** @var string $estadoFiltro */
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded" aria-hidden="true">admin_panel_settings</span>
        Administración · Verificación Escalonada
    </span>
    <h1 class="ap-hero__title">Solicitudes de Proveedores</h1>
    <p class="ap-hero__subtitle">Revisa cédulas de identidad y exequátur veterinario antes de publicar perfiles en el catálogo.</p>
</section>

<div class="ap-category-strip">
    <?php
    $tabs = [
        'pendiente_revision' => 'Pendientes',
        'aprobado'           => 'Aprobados',
        'rechazado'          => 'Rechazados',
        'todos'              => 'Todos',
    ];
    foreach ($tabs as $key => $label):
        $active = ($estadoFiltro === $key) ? 'ap-chip--active' : '';
    ?>
        <a href="<?= e(url('admin/verificaciones?estado=' . urlencode($key))) ?>" class="ap-chip <?= e($active) ?>">
            <?= e($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($list)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">inbox</span>
        <h2>No hay solicitudes en estado "<?= e(str_replace('_', ' ', $estadoFiltro)) ?>"</h2>
        <p>Cuando un proveedor envíe su documentación aparecerá aquí.</p>
    </div>
<?php else: ?>
    <?php foreach ($list as $req): ?>
        <?php $reqId = (int)$req['id']; ?>
        <article class="ap-surface">
            <div class="ap-provider-card__header">
                <div>
                    <h2><?= e($req['usuario_nombre']) ?> · <?= e($req['titulo_profesional']) ?></h2>
                    <p>
                        Tel: <?= e($req['usuario_telefono']) ?> ·
                        <?= e($req['municipio_nombre']) ?>, <?= e($req['provincia_nombre']) ?> ·
                        Cédula: <?= e($req['cedula_numero']) ?> ·
                        Estado: <strong><?= e(ucfirst(str_replace('_', ' ', (string)$req['verificacion_estado']))) ?></strong>
                    </p>
                </div>
            </div>

            <?php if (!empty($req['servicios_nombres'])): ?>
                <p><strong>Servicios:</strong> <?= e($req['servicios_nombres']) ?></p>
            <?php endif; ?>

            <?php if (!empty($req['es_veterinario'])): ?>
                <p><strong>Exequátur Veterinario:</strong> <?= e($req['licencia_vet_numero'] ?? 'No provisto') ?></p>
            <?php endif; ?>
            <?php if (!empty($req['certificados_archivo'])): ?>
                <p>
                    <strong>Certificados / Diplomas:</strong> <?= e(ucfirst((string)($req['certificados_estado'] ?? 'pendiente'))) ?>
                    · <a href="<?= e(uploads_url($req['certificados_archivo'])) ?>" target="_blank" rel="noopener noreferrer">Ver archivo privado</a>
                </p>
            <?php endif; ?>

            <div class="ap-doc-preview-grid">
                <?php if (!empty($req['cedula_foto_frontal'])): ?>
                    <div class="ap-doc-preview">
                        <a href="<?= e(uploads_url($req['cedula_foto_frontal'], 'general')) ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?= e(uploads_url($req['cedula_foto_frontal'], 'general')) ?>" alt="Cédula frontal">
                        </a>
                        <div class="ap-doc-preview__caption">Cédula Frontal</div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($req['cedula_foto_reverso'])): ?>
                    <div class="ap-doc-preview">
                        <a href="<?= e(uploads_url($req['cedula_foto_reverso'], 'general')) ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?= e(uploads_url($req['cedula_foto_reverso'], 'general')) ?>" alt="Cédula reverso">
                        </a>
                        <div class="ap-doc-preview__caption">Cédula Reverso</div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($req['licencia_vet_foto'])): ?>
                    <div class="ap-doc-preview">
                        <a href="<?= e(uploads_url($req['licencia_vet_foto'], 'general')) ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?= e(uploads_url($req['licencia_vet_foto'], 'general')) ?>" alt="Licencia Veterinaria">
                        </a>
                        <div class="ap-doc-preview__caption">Licencia / Exequátur</div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($req['verificacion_motivo_rechazo'])): ?>
                <p><strong>Motivo de rechazo anterior:</strong> <?= e($req['verificacion_motivo_rechazo']) ?></p>
            <?php endif; ?>

            <div class="ap-admin-actions">
                <form action="<?= e(url('admin/verificaciones/aprobar/' . $reqId)) ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary">
                        <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
                        Aprobar proveedor
                    </button>
                </form>

                <button type="button" class="btn btn-secondary" data-toggle-target="rejectBox<?= $reqId ?>">
                    <span class="material-symbols-rounded" aria-hidden="true">cancel</span>
                    Rechazar
                </button>
            </div>

            <form id="rejectBox<?= $reqId ?>" action="<?= e(url('admin/verificaciones/rechazar/' . $reqId)) ?>" method="POST" class="d-none ap-vet-alert">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="motivo_<?= $reqId ?>" class="form-label">Motivo del rechazo *</label>
                    <textarea id="motivo_<?= $reqId ?>" name="motivo_rechazo" class="form-control" rows="2" required placeholder="Ej. La foto de la cédula está borrosa o falta el exequátur legible."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Confirmar rechazo</button>
            </form>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
