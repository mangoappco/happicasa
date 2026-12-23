<?php
declare(strict_types=1);
/** @var array $verifications */
/** @var string $estadoFiltro */
/** @var array $requests */
/** @var array $evaluations */
/** @var array $designs */
/** @var array $anniversaries */
/** @var array $memorials */
?>
<section class="care-hero">
    <span class="care-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
        Administración · HappiCasaRD · CuidadoresRD
    </span>
    <h1 class="care-hero__title">Panel de Verificaciones, Liquidaciones y Homenajes</h1>
</section>

<section class="care-surface">
    <h2>1. Verificación de Proveedores (<?= count($verifications) ?>)</h2>
    <?php foreach ($verifications as $v): ?>
        <?php $vid = (int)$v['id']; ?>
        <article class="care-pkg-option">
            <div class="flex-between">
                <strong><?= e($v['usuario_nombre']) ?> · <?= e($v['titulo_profesional']) ?></strong>
                <span class="care-pkg-level"><?= e(ucfirst(str_replace('_', ' ', (string)$v['verificacion_estado']))) ?></span>
            </div>
            <p class="care-pkg-card__meta">
                Tel: <?= e($v['usuario_telefono']) ?> · Cédula: <?= e($v['cedula_numero']) ?>
                <?= !empty($v['licencia_clinica_numero']) ? ' · Licencia: ' . e($v['licencia_clinica_numero']) : '' ?>
                · Paquetes: <?= e($v['paquetes_nombres'] ?? 'Ninguno') ?>
                <?php if (!empty($v['certificados_archivo'])): ?>
                    · <strong>Certificados:</strong> <?= e(ucfirst((string)($v['certificados_estado'] ?? 'pendiente'))) ?>
                    (<a href="<?= e(uploads_url($v['certificados_archivo'])) ?>" target="_blank">Ver archivo privado</a>)
                <?php endif; ?>
            </p>
            <div class="care-hero__ctas">
                <form action="<?= e(url('admin/verificaciones/aprobar/' . $vid)) ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-auto btn-sm">Aprobar Perfil</button>
                </form>
                <button type="button" class="btn btn-secondary btn-auto btn-sm" data-toggle-target="rejCare<?= $vid ?>">Rechazar Perfil</button>
                <?php if (!empty($v['certificados_archivo']) && ($v['certificados_estado'] ?? '') !== 'aprobado'): ?>
                    <form action="<?= e(url('admin/certificados/' . $vid . '/aprobar')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary btn-auto btn-sm">Aprobar Certificados</button>
                    </form>
                <?php endif; ?>
            </div>
            <form id="rejCare<?= $vid ?>" action="<?= e(url('admin/verificaciones/rechazar/' . $vid)) ?>" method="POST" class="d-none mt-8">
                <?= csrf_field() ?>
                <input type="text" name="motivo_rechazo" class="form-control" required placeholder="Motivo del rechazo">
                <button type="submit" class="btn btn-primary btn-auto btn-sm mt-8">Confirmar rechazo</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>

<section class="care-surface">
    <h2>2. Solicitudes de Servicio y Auditoría 9% / 91% (<?= count($requests) ?>)</h2>
    <?php foreach ($requests as $r): ?>
        <?php $rid = (int)$r['id']; ?>
        <article class="care-pkg-option">
            <div class="flex-between">
                <strong>#<?= $rid ?> · <?= e($r['nombre_solicitante']) ?> (Nivel <?= (int)$r['package_nivel'] ?> · <?= e($r['package_nombre']) ?>)</strong>
                <span class="care-pkg-level"><?= e(ucfirst(str_replace('_', ' ', (string)$r['estado']))) ?></span>
            </div>
            <p class="care-pkg-card__meta">
                <?= e($r['municipio_nombre']) ?>, <?= e($r['provincia_nombre']) ?> ·
                Pago Familia: <strong>RD$ <?= e(number_format((float)$r['pago_familia_rd'], 2)) ?></strong> ·
                Plataforma (9%): RD$ <?= e(number_format((float)$r['retencion_plataforma_rd'], 2)) ?> ·
                Cuidador (91%): RD$ <?= e(number_format((float)$r['pago_proveedor_rd'], 2)) ?> ·
                Pago: <strong><?= e(ucfirst(str_replace('_', ' ', (string)($r['estado_pago'] ?? 'sin_pago')))) ?></strong>
            </p>
            <?php if (!in_array($r['estado_pago'] ?? 'sin_pago', ['pagado'], true)): ?>
                <form action="<?= e(url('admin/solicitudes/' . $rid . '/confirmar-pago')) ?>" method="POST" class="mb-8">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-auto btn-sm">Confirmar Pago (Desbloquear Chat)</button>
                </form>
            <?php endif; ?>
            <form action="<?= e(url('admin/solicitudes/' . $rid . '/estado')) ?>" method="POST" class="care-hero__ctas">
                <?= csrf_field() ?>
                <button type="submit" name="estado" value="asignada" class="btn btn-secondary btn-auto btn-sm">Marcar asignada</button>
                <button type="submit" name="estado" value="completada" class="btn btn-primary btn-auto btn-sm">Marcar completada</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>

<section class="care-surface">
    <h2>3. Homenajes de Vida · Despedidas a Medida (<?= count($designs) ?>)</h2>
    <?php if (empty($designs)): ?>
        <p class="care-pkg-card__meta">No hay solicitudes de despedida a medida registradas.</p>
    <?php else: ?>
        <?php foreach ($designs as $ds): ?>
            <?php
            $dsId = (int)$ds['id'];
            $servList = json_decode((string)$ds['servicios_requeridos'], true) ?: [];
            ?>
            <article class="care-pkg-option">
                <div class="flex-between">
                    <strong>
                        <?= e($ds['nombre_solicitante']) ?> · <?= e(str_replace('_', ' ', (string)$ds['estilo_despedida'])) ?>
                        <?php if (($ds['urgencia'] ?? '') === 'inmediata_24_7'): ?>
                            <span class="care-badge-247">Urgencia 24/7</span>
                        <?php endif; ?>
                    </strong>
                    <span class="care-pkg-level"><?= e(ucfirst(str_replace('_', ' ', (string)$ds['estado']))) ?></span>
                </div>
                <p class="care-pkg-card__meta">
                    <?= e($ds['municipio_nombre']) ?>, <?= e($ds['provincia_nombre']) ?> · Tel: <?= e($ds['telefono_contacto']) ?> ·
                    Pieza: <?= e($ds['insumo_titulo'] ?? 'Solo coordinación') ?> ·
                    Estimado: <strong>RD$ <?= e(number_format((float)$ds['total_estimado_rd'], 2)) ?></strong>
                </p>
                <p class="care-pkg-card__meta">
                    Equipo requerido: <?= e(implode(', ', $servList)) ?>
                    <?= !empty($ds['personalizacion_ataud']) ? ' · Arte: ' . e($ds['personalizacion_ataud']) : '' ?>
                </p>
                <form action="<?= e(url('admin/homenajes/disenos/' . $dsId . '/estado')) ?>" method="POST" class="care-hero__ctas">
                    <?= csrf_field() ?>
                    <button type="submit" name="estado" value="coordinado" class="btn btn-secondary btn-auto btn-sm">Marcar coordinado</button>
                    <button type="submit" name="estado" value="completado" class="btn btn-primary btn-auto btn-sm">Marcar completado</button>
                </form>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="care-surface">
    <h2>4. Homenajes de Vida · Conmemoraciones (<?= count($anniversaries) ?>)</h2>
    <?php if (empty($anniversaries)): ?>
        <p class="care-pkg-card__meta">No hay solicitudes de conmemoración pendientes.</p>
    <?php else: ?>
        <?php foreach ($anniversaries as $an): ?>
            <?php
            $anId = (int)$an['id'];
            $anServs = json_decode((string)$an['servicios_aniversario'], true) ?: [];
            ?>
            <article class="care-pkg-option">
                <div class="flex-between">
                    <strong><?= e($an['nombre_homenajeado']) ?> (<?= e($an['fecha_aniversario']) ?>) · Solicitante: <?= e($an['nombre_solicitante']) ?></strong>
                    <span class="care-pkg-level"><?= e(ucfirst(str_replace('_', ' ', (string)$an['estado']))) ?></span>
                </div>
                <p class="care-pkg-card__meta">
                    <?= e($an['municipio_nombre']) ?>, <?= e($an['provincia_nombre']) ?> ·
                    Lugar: <?= e(str_replace('_', ' ', (string)$an['lugar_encuentro'])) ?> ·
                    Tono: <?= e($an['tono_ceremonia']) ?> ·
                    Servicios: <?= e(implode(', ', $anServs)) ?>
                </p>
                <form action="<?= e(url('admin/homenajes/aniversarios/' . $anId . '/estado')) ?>" method="POST" class="care-hero__ctas">
                    <?= csrf_field() ?>
                    <button type="submit" name="estado" value="coordinado" class="btn btn-secondary btn-auto btn-sm">Marcar coordinado</button>
                    <button type="submit" name="estado" value="completado" class="btn btn-primary btn-auto btn-sm">Marcar completado</button>
                </form>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="care-surface">
    <h2>5. Evaluaciones Previas Anteriores (<?= count($evaluations) ?>)</h2>
    <?php if (empty($evaluations)): ?>
        <p class="care-pkg-card__meta">No hay evaluaciones pendientes.</p>
    <?php else: ?>
        <?php foreach ($evaluations as $ev): ?>
            <?php $evId = (int)$ev['id']; ?>
            <article class="care-pkg-option">
                <div class="flex-between">
                    <strong><?= e($ev['nombre_solicitante']) ?> · <?= e(str_replace('_', ' ', (string)$ev['tipo_acompanamiento'])) ?></strong>
                    <span class="care-pkg-level"><?= e(ucfirst(str_replace('_', ' ', (string)$ev['estado']))) ?></span>
                </div>
                <p class="care-pkg-card__meta">
                    <?= e($ev['municipio_nombre']) ?>, <?= e($ev['provincia_nombre']) ?> ·
                    Estimado: RD$ <?= e(number_format((float)$ev['total_estimado_rd'], 2)) ?>
                    (Descuento: RD$ <?= e(number_format((float)$ev['descuento_preferencial_rd'], 2)) ?>)
                </p>
                <form action="<?= e(url('admin/evaluaciones/' . $evId . '/estado')) ?>" method="POST" class="care-hero__ctas">
                    <?= csrf_field() ?>
                    <button type="submit" name="estado" value="aprobado_preferencial" class="btn btn-primary btn-auto btn-sm">Aprobar con tarifa preferencial</button>
                </form>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
