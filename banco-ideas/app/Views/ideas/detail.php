<?php
declare(strict_types=1);
/** @var array $idea */
/** @var bool $canViewPrivate */
/** @var bool $isOwner */
/** @var bool $isAdmin */
/** @var bool $hasVoted */
/** @var array $attachments */
/** @var array $collaborations */
/** @var array $approvedTeam */
/** @var array $bitacora */
/** @var array $stages */
/** @var array $intentions */
/** @var array $milestoneTypes */
/** @var array $reportReasons */

$isAuth = is_authenticated();
$truequeQuery = !empty($idea['necesidades_trueque']) ? (string)$idea['necesidades_trueque'] : (string)$idea['categoria_nombre'];
$truequeUrl = url('../truequerd/catalogo?q=' . urlencode($truequeQuery));
?>
<?php require APP_PATH . '/Views/partials/_back_button.php'; ?>

<div class="bi-detail-grid">
    <div class="bi-detail-main">
        <article class="bi-surface">
            <div class="bi-card__top">
                <span class="bi-badge bi-badge--cat">
                    <span class="material-symbols-rounded" aria-hidden="true"><?= e($idea['categoria_icono']) ?></span>
                    <span><?= e($idea['categoria_nombre']) ?><?= !empty($idea['subcategoria_nombre']) ? ' · ' . e($idea['subcategoria_nombre']) : '' ?></span>
                </span>
                <span class="bi-badge bi-badge--stage"><?= e($stages[$idea['estado_desarrollo']] ?? $idea['estado_desarrollo']) ?></span>
            </div>

            <h1><?= e($idea['titulo']) ?></h1>

            <?php if (!empty($idea['imagen_portada'])): ?>
                <img src="<?= e(uploads_url($idea['imagen_portada'], 'general')) ?>" alt="<?= e($idea['titulo']) ?>" class="bi-cover-img">
            <?php endif; ?>

            <?php if ($isOwner || $isAdmin): ?>
                <form action="<?= e(url('idea/' . $idea['slug'] . '/imagen')) ?>" method="POST" enctype="multipart/form-data" class="bi-inline-form">
                    <?= csrf_field() ?>
                    <label for="imagen_portada_edit" class="form-label">Imagen de portada:</label>
                    <input type="file" id="imagen_portada_edit" name="imagen_portada" class="form-control bi-file-compact" accept="image/jpeg,image/png,image/webp" required>
                    <button type="submit" class="btn btn-outline btn-sm">Subir / actualizar foto</button>
                </form>
            <?php endif; ?>

            <div class="bi-card__meta">
                <span class="bi-card__meta-item">
                    <span class="material-symbols-rounded" aria-hidden="true">person</span>
                    <a href="<?= e(url('miembro/' . (int)$idea['usuario_id'])) ?>"><?= e($idea['autor_nombre']) ?></a>
                </span>
                <span class="bi-card__meta-item">
                    <span class="material-symbols-rounded" aria-hidden="true">location_on</span>
                    <span><?= e($idea['municipio_nombre']) ?>, <?= e($idea['provincia_nombre']) ?></span>
                </span>
                <span class="bi-card__meta-item">
                    <span class="material-symbols-rounded" aria-hidden="true"><?= $idea['visibility_mode'] === 'resumen_publico' ? 'lock' : 'public' ?></span>
                    <span><?= $idea['visibility_mode'] === 'resumen_publico' ? 'Resumen Público (Solución protegida)' : 'Abierta Completa' ?></span>
                </span>
            </div>

            <h3>Descripción general</h3>
            <p><?= nl2br(e($idea['descripcion_general'])) ?></p>

            <h3>Problema que resuelve</h3>
            <p><?= nl2br(e($idea['problema_resuelve'])) ?></p>

            <h3>Solución propuesta</h3>
            <?php if ($canViewPrivate): ?>
                <p><?= nl2br(e($idea['solucion_propuesta'])) ?></p>
                <?php if (!empty($attachments)): ?>
                    <h3>Documentos adjuntos</h3>
                    <ul class="ap-simple-list">
                        <?php foreach ($attachments as $att): ?>
                            <li>
                                <a href="<?= e(uploads_url($att['archivo_ruta'])) ?>" target="_blank" rel="noopener noreferrer">
                                    <?= e($att['nombre_original']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php else: ?>
                <div class="bi-lock-box">
                    <span class="material-symbols-rounded" aria-hidden="true">lock</span>
                    <div>
                        <strong>Solución y adjuntos protegidos por el creador</strong>
                        <p class="bi-card__desc">El autor eligió el modo <em>Resumen Público</em>. Envía una solicitud de colaboración para acceder al detalle técnico completo cuando apruebe tu participación.</p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bi-hash-box">
                <strong>Sello Técnico de Autoría (SHA-256) · Registrado <?= e($idea['hash_timestamp']) ?></strong>
                <span class="bi-hash-code"><?= e($idea['idea_hash']) ?></span>
                <span>Respaldo técnico de anterioridad en plataforma (no sustituye registro ante ONAPI).</span>
            </div>

            <div class="bi-action-row">
                <?php if ($isAuth): ?>
                    <form action="<?= e(url('idea/' . $idea['slug'] . '/votar')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn <?= $hasVoted ? 'btn-primary' : 'btn-outline' ?> btn-sm">
                            <span class="material-symbols-rounded sm" aria-hidden="true">thumb_up</span>
                            <span><?= $hasVoted ? 'Apoyada' : 'Apoyar idea' ?> (<?= (int)$idea['votos_count'] ?>)</span>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?= e(url('login')) ?>" class="btn btn-outline btn-sm">
                        <span class="material-symbols-rounded sm" aria-hidden="true">thumb_up</span>
                        <span>Ingresa para apoyar (<?= (int)$idea['votos_count'] ?>)</span>
                    </a>
                <?php endif; ?>

                <button type="button" id="btnShareIdea" class="btn btn-outline btn-sm">
                    <span class="material-symbols-rounded sm" aria-hidden="true">share</span>
                    <span>Compartir enlace</span>
                </button>
                <span id="shareIdeaFeedback" class="bi-card__desc d-none" role="status"></span>
            </div>
        </article>

        <!-- Puente Directo con TruequeRD -->
        <section class="bi-trueque-bridge" aria-labelledby="truequeBridgeTitle">
            <div>
                <h2 id="truequeBridgeTitle" class="bi-trueque-bridge__title">¿Necesitas talento o recursos para materializar esta idea?</h2>
                <p class="bi-trueque-bridge__text">
                    Conecta con profesionales, diseño, programación, materiales o logística en <strong>TruequeRD</strong><?= !empty($idea['necesidades_trueque']) ? ' para: ' . e($idea['necesidades_trueque']) : '' ?>.
                </p>
            </div>
            <a href="<?= e($truequeUrl) ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-rounded sm" aria-hidden="true">swap_horiz</span>
                <span>Materializar en TruequeRD</span>
            </a>
        </section>

        <!-- Bitácora de Evolución del Proyecto -->
        <section class="bi-surface" aria-labelledby="bitacoraHeading">
            <h2 id="bitacoraHeading">Bitácora de Evolución</h2>

            <?php if (!empty($approvedTeam)): ?>
                <p class="bi-card__desc">
                    <strong>Equipo colaborador aprobado:</strong>
                    <?php
                        $names = array_map(static fn(array $m): string => $m['colaborador_nombre'], $approvedTeam);
                        echo e(implode(' · ', $names));
                    ?>
                </p>
            <?php endif; ?>

            <?php if (empty($bitacora)): ?>
                <p class="bi-card__desc">Aún no se han publicado hitos de avance en la bitácora.</p>
            <?php else: ?>
                <div class="bi-timeline">
                    <?php foreach ($bitacora as $entry): ?>
                        <div class="bi-timeline-item">
                            <div class="bi-timeline-item__head">
                                <span class="bi-badge bi-badge--cat"><?= e($milestoneTypes[$entry['tipo_hito']] ?? $entry['tipo_hito']) ?></span>
                                <span class="bi-card__desc"><?= e($entry['created_at']) ?></span>
                            </div>
                            <h3 class="bi-timeline-item__title"><?= e($entry['titulo']) ?></h3>
                            <p class="bi-timeline-item__body"><?= nl2br(e($entry['detalle'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($isOwner || $isAdmin): ?>
                <form action="<?= e(url('idea/' . $idea['slug'] . '/etapa')) ?>" method="POST" class="bi-inline-form">
                    <?= csrf_field() ?>
                    <label for="estado_desarrollo_etapa" class="form-label">Actualizar etapa del proyecto:</label>
                    <select id="estado_desarrollo_etapa" name="estado_desarrollo" class="form-control bi-select-compact">
                        <?php foreach ($stages as $stKey => $stLabel): ?>
                            <option value="<?= e($stKey) ?>" <?= ($idea['estado_desarrollo'] === $stKey) ? 'selected' : '' ?>>
                                <?= e($stLabel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Guardar etapa</button>
                </form>

                <form action="<?= e(url('idea/' . $idea['slug'] . '/bitacora')) ?>" method="POST" class="ap-form-stack">
                    <?= csrf_field() ?>
                    <h3>Publicar actualización en bitácora</h3>
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="tipo_hito" class="form-label">Tipo de hito</label>
                            <select id="tipo_hito" name="tipo_hito" class="form-control">
                                <?php foreach ($milestoneTypes as $mKey => $mLabel): ?>
                                    <option value="<?= e($mKey) ?>"><?= e($mLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="titulo_hito" class="form-label">Título del hito</label>
                            <input type="text" id="titulo_hito" name="titulo_hito" class="form-control" maxlength="140" required placeholder="Ej. Prototipo validado con 20 vecinos">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="detalle_hito" class="form-label">Detalle</label>
                        <textarea id="detalle_hito" name="detalle_hito" class="form-control" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm btn-auto">Agregar hito</button>
                </form>
            <?php endif; ?>
        </section>
    </div>

    <aside class="bi-detail-side">
        <!-- Colaboración Estructurada (5 Intenciones Cerradas) -->
        <section class="bi-surface" aria-labelledby="collabHeading">
            <h2 id="collabHeading">Colaboración Estructurada</h2>
            <?php if ($isOwner || $isAdmin): ?>
                <p class="bi-card__desc">Solicitudes recibidas (el contacto del solicitante solo se muestra si apruebas su ingreso):</p>
                <?php if (empty($collaborations)): ?>
                    <p class="bi-card__desc">Todavía no hay solicitudes de colaboración.</p>
                <?php else: ?>
                    <div class="bi-collab-list">
                        <?php foreach ($collaborations as $col): ?>
                            <div class="bi-collab-item">
                                <span class="bi-badge bi-badge--cat"><?= e($intentions[$col['intencion']] ?? $col['intencion']) ?></span>
                                <p><strong><?= e($col['colaborador_nombre']) ?></strong> · Estado: <strong><?= e($col['estado']) ?></strong></p>
                                <p class="bi-card__desc"><?= nl2br(e($col['mensaje'])) ?></p>
                                <?php if ($col['estado'] === 'aprobada'): ?>
                                    <p class="bi-card__desc"><strong>WhatsApp:</strong> <?= e($col['colaborador_telefono']) ?></p>
                                <?php endif; ?>
                                <?php if ($col['estado'] === 'pendiente'): ?>
                                    <div class="bi-collab-actions">
                                        <form action="<?= e(url('idea/' . $idea['slug'] . '/colaborar/' . (int)$col['id'] . '/aprobar')) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-primary btn-sm">Aprobar</button>
                                        </form>
                                        <form action="<?= e(url('idea/' . $idea['slug'] . '/colaborar/' . (int)$col['id'] . '/rechazar')) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline btn-sm">Rechazar</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php elseif ($isAuth): ?>
                <p class="bi-card__desc">Elige cómo deseas aportar. Tus datos de contacto quedan privados hasta que el creador apruebe la solicitud.</p>
                <form action="<?= e(url('idea/' . $idea['slug'] . '/colaborar')) ?>" method="POST" class="ap-form-stack">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="intencion" class="form-label">Intención de aporte *</label>
                        <select id="intencion" name="intencion" class="form-control" required>
                            <?php foreach ($intentions as $iKey => $iLabel): ?>
                                <option value="<?= e($iKey) ?>"><?= e($iLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="mensaje" class="form-label">Mensaje privado al creador *</label>
                        <textarea id="mensaje" name="mensaje" class="form-control" rows="3" required placeholder="Cuenta brevemente tu experiencia o cómo te gustaría colaborar."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Enviar solicitud</button>
                </form>
            <?php else: ?>
                <p class="bi-card__desc">Ingresa con tu número de WhatsApp para enviar una solicitud de colaboración privada al creador.</p>
                <a href="<?= e(url('login')) ?>" class="btn btn-primary btn-full">Ingresar para colaborar</a>
            <?php endif; ?>
        </section>

        <!-- Sistema de Denuncias -->
        <?php if ($isAuth && !$isOwner): ?>
            <section class="bi-surface" aria-labelledby="reportHeading">
                <h2 id="reportHeading">Reportar publicación</h2>
                <form action="<?= e(url('idea/' . $idea['slug'] . '/denunciar')) ?>" method="POST" class="ap-form-stack">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="motivo" class="form-label">Motivo</label>
                        <select id="motivo" name="motivo" class="form-control" required>
                            <?php foreach ($reportReasons as $rKey => $rLabel): ?>
                                <option value="<?= e($rKey) ?>"><?= e($rLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="detalle" class="form-label">Detalle</label>
                        <textarea id="detalle" name="detalle" class="form-control" rows="2" required placeholder="Describe el motivo de tu reporte."></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm">Enviar denuncia</button>
                </form>
            </section>
        <?php endif; ?>
    </aside>
</div>
