<div class="proposal-container">
    
    <div class="mb-16">
        <a href="<?= url('publicacion/' . $target['slug']) ?>" class="detail-back-link">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver a la publicación</span>
        </a>
    </div>

    <!-- Resumen del Ítem que deseas obtener -->
    <div class="card proposal-target-card">
        <div class="proposal-target-label">
            Artículo o Talento que deseas obtener:
        </div>
        <div class="proposal-target-content">
            <img src="<?= publication_img_url($target) ?>" 
                 alt="<?= e($target['titulo']) ?>" 
                 class="proposal-target-img"
                 data-fallback="<?= ($target['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
            <div>
                <h2 class="card-title mb-4">
                    <?= e($target['titulo']) ?>
                </h2>
                <div class="product-seeking mb-4">
                    <span class="material-symbols-rounded sm">swap_horiz</span>
                    <span>Busca: <?= e($target['que_busco_a_cambio']) ?></span>
                </div>
                <div class="profile-location-text">
                    <span class="material-symbols-rounded sm">location_on</span>
                    <span><?= e($target['municipio_nombre']) ?>, <?= e($target['provincia_nombre']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario de Propuesta de Trueque o Solicitud Gratuita -->
    <?php $esAporteGratuito = in_array($target['tipo'] ?? 'bien', ['donacion', 'voluntariado'], true); ?>
    <div class="card card-padded">
        <h1 class="card-title">
            <span class="material-symbols-rounded icon-primary"><?= $esAporteGratuito ? 'volunteer_activism' : 'handshake' ?></span>
            <span><?= $esAporteGratuito ? 'Solicitar ' . (($target['tipo'] === 'donacion') ? 'Donación' : 'Voluntariado') : 'Configura tu Propuesta de Trueque' ?></span>
        </h1>

        <form action="<?= url('trueque/proponer/' . $target['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <?php if ($esAporteGratuito): ?>
                <input type="hidden" name="tipo_propuesta" value="100_trueque">
                <div class="b2b-status-banner approved mb-18">
                    <span class="material-symbols-rounded icon-primary">volunteer_activism</span>
                    <div>
                        <strong>Aporte Comunitario Sin Retribución</strong>
                        <div class="form-text mb-0">No necesitas ofrecer ningún artículo a cambio. Escribe un mensaje para coordinar la entrega en Zona Segura o envío interprovincial.</div>
                    </div>
                </div>
            <?php else: ?>
            <!-- Modalidad de Trueque (Directo vs Mixto) -->
            <div class="form-group">
                <label class="form-label">Modalidad de Intercambio (*)</label>
                <div class="proposal-modes-grid">
                    <label class="proposal-mode-card active" id="label_100_trueque">
                        <input type="radio" name="tipo_propuesta" value="100_trueque" checked>
                        <div>
                            <div class="proposal-mode-title">100% Trueque Directo</div>
                            <div class="proposal-mode-desc">Solo intercambio de bienes o talentos</div>
                        </div>
                    </label>

                    <label class="proposal-mode-card" id="label_mixto">
                        <input type="radio" name="tipo_propuesta" value="mixto">
                        <div>
                            <div class="proposal-mode-title">Trueque Mixto (+RD$)</div>
                            <div class="proposal-mode-desc">Ítem + diferencia monetaria acordada</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Campos para Trueque Mixto (Ocultos inicialmente) -->
            <div id="seccion_mixto" class="proposal-mixed-panel d-none">
                <div class="grid-2 mb-12">
                    <div class="form-group mb-0">
                        <label for="monto_diferencia_rd" class="form-label">Monto en RD$ (*)</label>
                        <input type="number" step="50" min="50" id="monto_diferencia_rd" name="monto_diferencia_rd" class="form-control" placeholder="Ej: 500">
                    </div>
                    <div class="form-group mb-0">
                        <label for="quien_paga_diferencia" class="form-label">¿Quién paga el monto?</label>
                        <select id="quien_paga_diferencia" name="quien_paga_diferencia" class="form-control">
                            <option value="proponente" selected>Yo pago la diferencia (Proponente)</option>
                            <option value="receptor">El receptor paga la diferencia</option>
                        </select>
                    </div>
                </div>

                <div class="tr-split-box mb-12">
                    <div id="mixtoSplitPreview" class="form-text mb-0">Ingresa el monto en RD$ para calcular el 9% / 91% del pago previo.</div>
                </div>

                <div class="grid-2">
                    <div class="form-group mb-0">
                        <label for="referencia_pago" class="form-label">Referencia de Pago Previo</label>
                        <input type="text" id="referencia_pago" name="referencia_pago" class="form-control" maxlength="100" placeholder="Ej: REF-TRQ-2026-441">
                    </div>
                    <div class="form-group mb-0">
                        <label for="comprobante_pago" class="form-label">Comprobante de Pago (Foto o PDF)</label>
                        <div class="tr-file-picker" data-file-picker="1">
                            <input type="file" id="comprobante_pago" name="comprobante_pago" class="tr-file-input-hidden" accept="image/jpeg,image/png,image/webp,application/pdf">
                            <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">Seleccionar archivo</button>
                            <span class="tr-file-name">Ningún archivo seleccionado</span>
                        </div>
                    </div>
                </div>
                <div class="form-text mt-8 mb-0">
                    Obligatorio adjuntar el pago previo en trueques mixtos. El chat se desbloquea únicamente cuando exista monto pre-pagado sujeto a confirmación por el dueño.
                </div>
            </div>

            <!-- Campos para Trueque con Coins (M5) -->
            <div id="seccion_trukes" class="proposal-mixed-panel d-none">
                <div class="form-group mb-0">
                    <label for="monto_trukes" class="form-label">
                        Monto en Coins a retener en garantía (Escrow)
                    </label>
                    <input type="number"
                           step="1"
                           min="1"
                           max="<?= (float)($wallet['saldo_trukes'] ?? 0) ?>"
                           id="monto_trukes"
                           name="monto_trukes"
                           class="form-control"
                           placeholder="Ej: 25">
                    <div class="form-text mb-0">
                        Disponible: <strong><?= number_format((float)($wallet['saldo_trukes'] ?? 0), 2) ?> Coins</strong>. Los Coins se retienen de forma segura y solo se transfieren al cerrar con el PIN.
                    </div>
                </div>
            </div>

            <!-- Selección de Ítems propios para ofrecer -->
            <div class="form-group">
                <label class="form-label">Selecciona qué ofreces a cambio (*)</label>
                <?php if (empty($myItems)): ?>
                    <div class="alert alert-info">
                        <span class="material-symbols-rounded filled sm icon-info">info</span>
                        <div>
                            No tienes publicaciones activas para ofrecer.<br>
                            <a href="<?= url('publicar') ?>" class="detail-back-link icon-primary">+ Publicar un bien o talento primero</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="proposal-items-select-list">
                        <?php foreach ($myItems as $myItem): ?>
                            <label class="proposal-item-checkbox-row">
                                <input type="checkbox" name="items_ofrecidos[]" value="<?= $myItem['id'] ?>">
                                <img src="<?= publication_img_url($myItem) ?>" 
                                     alt="<?= e($myItem['titulo']) ?>" 
                                     class="proposal-item-checkbox-img"
                                     data-fallback="<?= ($myItem['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                                <div class="flex-1">
                                    <div class="product-title mb-4">
                                        <?= e($myItem['titulo']) ?>
                                    </div>
                                    <div class="profile-location-text">
                                        <span class="material-symbols-rounded sm"><?= ($myItem['tipo'] === 'bien') ? 'inventory_2' : 'handyman' ?></span>
                                        <span><?= ($myItem['tipo'] === 'bien') ? 'Bien' : 'Talento' ?></span>
                                        <?php if (!empty($myItem['valor_estimado_rd'])): ?>
                                            <span>&bull; Ref: RD$ <?= number_format((float)$myItem['valor_estimado_rd'], 0) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Mensaje Inicial para el Chat -->
            <div class="form-group">
                <label for="mensaje_inicial" class="form-label">Mensaje para el propietario (*)</label>
                <textarea id="mensaje_inicial" name="mensaje_inicial" class="form-control" rows="3" placeholder="Hola, me interesa tu publicación. Te ofrezco mi artículo y estoy disponible para encontrarnos..." required></textarea>
            </div>

            <button type="submit" class="btn btn-accent btn-lg mt-10">
                <span class="material-symbols-rounded sm">send</span>
                <span>Enviar Propuesta y Abrir Negociación</span>
            </button>
        </form>
    </div>
</div>
