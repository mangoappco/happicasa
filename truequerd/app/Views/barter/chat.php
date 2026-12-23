<div class="chat-container">

    <!-- Encabezado de la Negociación -->
    <div class="chat-header-bar">
        <a href="<?= url('mis-trueques') ?>" class="chat-back-link">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver a mis trueques</span>
        </a>
        <div class="chat-code-badge">
            Negociación <?= e($proposal['codigo_propuesta']) ?>
        </div>
    </div>

    <!-- TARJETA DEL ACUERDO: Ítem Objetivo vs Ítems Ofrecidos -->
    <div class="deal-summary-card">
        <div class="deal-grid">
            
            <!-- Proponente / Lo que ofrece -->
            <div class="text-left">
                <div class="deal-party-title">
                    <?= e($proposal['proponente_nombre']) ?> ofrece:
                </div>
                <?php if (!empty($proposal['items_ofrecidos'])): ?>
                    <?php foreach ($proposal['items_ofrecidos'] as $oItem): ?>
                        <div class="deal-item-row">
                            <img src="<?= publication_img_url($oItem) ?>" 
                                 alt="<?= e($oItem['titulo']) ?>" 
                                 class="deal-item-thumb"
                                 data-fallback="<?= ($oItem['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                            <div class="deal-item-name">
                                <?= e($oItem['titulo']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="form-text">Propuesta sin ítem físico</div>
                <?php endif; ?>

                <?php if ($proposal['tipo_propuesta'] === 'mixto' && (float)$proposal['monto_diferencia_rd'] > 0): ?>
                    <div class="deal-cash-chip">
                        + RD$ <?= number_format((float)$proposal['monto_diferencia_rd'], 0) ?> (Paga: <?= ucfirst($proposal['quien_paga_diferencia']) ?>)
                    </div>
                <?php endif; ?>

                <?php if (!empty($proposal['monto_trukes']) && (float)$proposal['monto_trukes'] > 0): ?>
                    <div class="deal-cash-chip">
                        <span class="material-symbols-rounded sm">toll</span>
                        <span><?= number_format((float)$proposal['monto_trukes'], 2) ?> Coins en Escrow</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Icono Central de Trueque -->
            <div class="text-center">
                <span class="material-symbols-rounded lg icon-primary">swap_horiz</span>
            </div>

            <!-- Receptor / Ítem Objetivo -->
            <div class="text-right">
                <div class="deal-party-title">
                    <?= e($proposal['receptor_nombre']) ?> entrega:
                </div>
                <div class="deal-item-row justify-end">
                    <div class="deal-item-name">
                        <?= e($proposal['target_titulo']) ?>
                    </div>
                    <img src="<?= uploads_url($proposal['target_imagen'], 'bien') ?>" 
                         alt="<?= e($proposal['target_titulo']) ?>" 
                         class="deal-item-thumb"
                         data-fallback="bien">
                </div>
            </div>

        </div>

        <!-- Estado Actual -->
        <div class="deal-status-bar">
            <div class="flex-center gap-sm">
                <span>Estado:</span>
                <?php if ($proposal['estado'] === 'pendiente'): ?>
                    <strong class="icon-warning flex-center gap-xs">
                        <span class="material-symbols-rounded sm">schedule</span>
                        <span>Pendiente de aceptación</span>
                    </strong>
                <?php elseif ($proposal['estado'] === 'aceptada'): ?>
                    <strong class="icon-success flex-center gap-xs">
                        <span class="material-symbols-rounded filled sm">check_circle</span>
                        <span>Aceptada &bull; En coordinación de entrega</span>
                    </strong>
                <?php elseif ($proposal['estado'] === 'completada'): ?>
                    <strong class="icon-info flex-center gap-xs">
                        <span class="material-symbols-rounded filled sm">emoji_events</span>
                        <span>Trueque Completado y Verificado</span>
                    </strong>
                <?php elseif ($proposal['estado'] === 'rechazada'): ?>
                    <strong class="icon-error flex-center gap-xs">
                        <span class="material-symbols-rounded sm">cancel</span>
                        <span>Propuesta rechazada</span>
                    </strong>
                <?php endif; ?>
            </div>

            <?php if (!empty($proposal['zona_nombre'])): ?>
                <div class="icon-primary flex-center gap-xs font-bold">
                    <span class="material-symbols-rounded sm">location_on</span>
                    <span>Punto acordado: <?= e($proposal['zona_nombre']) ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php if (($proposal['tipo_propuesta'] ?? '') === 'mixto'): ?>
            <div class="tr-split-box mt-12">
                <div class="tr-split-row">
                    <strong>Trueque Mixto · Pago previo (9% HappiCasaRD / 91% propietario):</strong>
                    <span class="badge badge-muted"><?= e(ucfirst(str_replace('_', ' ', (string)($proposal['estado_pago'] ?? 'pendiente_pago')))) ?></span>
                </div>
                <div class="form-text mb-0">
                    Monto: <strong>RD$ <?= number_format((float)($proposal['monto_diferencia_rd'] ?? 0), 2) ?></strong>
                    (9% plataforma: RD$ <?= number_format((float)($proposal['retencion_plataforma_9_rd'] ?? 0), 2) ?> · 91% propietario: RD$ <?= number_format((float)($proposal['pago_neto_91_rd'] ?? 0), 2) ?>)
                    <?php if (!empty($proposal['referencia_pago'])): ?> · Ref: <code><?= e($proposal['referencia_pago']) ?></code><?php endif; ?>
                    <?php if (!empty($proposal['comprobante_pago'])): ?> · <a href="<?= uploads_url($proposal['comprobante_pago']) ?>" target="_blank">Ver comprobante adjunto</a><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ========================================================================= -->
    <!-- PANEL DE CONTROL DE ACCIONES SEGÚN EL ESTADO DEL TRUEQUE -->
    <!-- ========================================================================= -->

    <!-- CASO 1: PENDIENTE O EN NEGOCIACIÓN -->
    <?php if (in_array($proposal['estado'], ['pendiente', 'en_negociacion'], true)): ?>
        <?php if ($isReceiver): ?>
            <div class="card card-padded alert-warning mb-18">
                <h3 class="card-title mb-8">
                    ¿Aceptas esta propuesta de trueque?
                </h3>
                <p class="form-text mb-14">
                    Al aceptar, podrán seleccionar un punto de encuentro seguro en RD y se generará el PIN de entrega.
                </p>
                <div class="flex-center gap-md">
                    <form action="<?= url('trueque/aceptar/' . $proposal['id']) ?>" method="POST" class="flex-1">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary">
                            <span class="material-symbols-rounded sm">check_circle</span>
                            <span>Aceptar Propuesta</span>
                        </button>
                    </form>
                    <form action="<?= url('trueque/rechazar/' . $proposal['id']) ?>" method="POST" class="flex-1" data-confirm="¿Estás seguro de rechazar esta propuesta de trueque?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger">
                            <span class="material-symbols-rounded sm">cancel</span>
                            <span>Rechazar</span>
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-18">
                <span class="material-symbols-rounded filled sm icon-info">schedule</span>
                <div>
                    Tu propuesta fue enviada. Puedes escribirle al propietario en el chat mientras revisa la oferta.
                </div>
            </div>
        <?php endif; ?>

    <!-- CASO 2: ACEPTADA -> PASO 1: ENTREGA (ZONA SEGURA O ENVÍO M4) -> PASO 2: CIERRE CON PIN -->
    <?php elseif ($proposal['estado'] === 'aceptada'): ?>
        <div class="delivery-panel">
            <!-- PASO 1: COORDINAR MODALIDAD DE ENTREGA -->
            <div class="flex-between flex-wrap gap-sm mb-14">
                <h3 class="card-title mb-0 icon-primary">
                    <span class="material-symbols-rounded">handshake</span>
                    <span>Paso 1: Coordinar Entrega</span>
                </h3>
                <span class="badge badge-green">Trueque Aceptado</span>
            </div>

            <!-- Opción A: Encuentro Presencial en Zona Segura RD (Nodo 7) -->
            <form action="<?= url('trueque/zona/' . $proposal['id']) ?>" method="POST" class="mb-18">
                <?= csrf_field() ?>
                <label for="zona_segura_id" class="form-label icon-primary">
                    Opción A — Encuentro Presencial (Punto Seguro en RD):
                </label>
                <div class="chat-input-form">
                    <select name="zona_segura_id" id="zona_segura_id" class="form-control" required>
                        <option value="">-- Elige una plaza comercial o estación vigilada --</option>
                        <?php foreach ($zonasSeguras as $zs): ?>
                            <option value="<?= $zs['id'] ?>" <?= ((int)($proposal['zona_segura_id'] ?? 0) === (int)$zs['id']) ? 'selected' : '' ?>>
                                <?= e($zs['nombre']) ?> - <?= e($zs['direccion']) ?> (<?= e($zs['tipo']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-auto">
                        Acordar
                    </button>
                </div>
                <div class="form-text">
                    Plazas comerciales, estaciones del Metro de Santo Domingo o puntos con vigilancia pública preseleccionados.
                </div>
            </form>

            <!-- Opción B: Logística y Envío Interprovincial (M4) -->
            <div class="shipment-section">
                <div class="flex-between flex-wrap gap-sm mb-12">
                    <h4 class="card-title mb-0 icon-primary">
                        <span class="material-symbols-rounded sm">local_shipping</span>
                        <span>Opción B — Envío Interprovincial (M4)</span>
                    </h4>
                    <span class="badge badge-muted">Caribe Tours &bull; Metro Pac &bull; Vimenpaq</span>
                </div>

                <?php if (!empty($shipments)): ?>
                    <?php
                        $stepKeys = ['guia_registrada', 'en_transito', 'disponible_sucursal', 'recibido_y_verificado'];
                    ?>
                    <?php foreach ($shipments as $sh): ?>
                        <?php
                            $currentIdx = array_search($sh['estado_envio'], $stepKeys, true);
                            if ($currentIdx === false) $currentIdx = 0;
                            $isSender = ((int)$sh['remitente_id'] === $userId);
                            $isReceiver = ((int)$sh['destinatario_id'] === $userId);
                        ?>
                        <div class="shipment-card">
                            <div class="flex-between flex-wrap gap-sm">
                                <div>
                                    <span class="badge badge-green">
                                        <?= e(\App\Models\ShipmentModel::getEmpresaLabel($sh['empresa_transporte'])) ?>
                                    </span>
                                    <strong class="ml-4">Guía #<?= e($sh['numero_guia']) ?></strong>
                                </div>
                                <span class="badge badge-gold">
                                    <?= e(\App\Models\ShipmentModel::getEstadoLabel($sh['estado_envio'])) ?>
                                </span>
                            </div>

                            <div class="shipment-route-row">
                                <span class="material-symbols-rounded sm icon-primary">trip_origin</span>
                                <span><?= e($sh['sucursal_origen']) ?></span>
                                <span class="material-symbols-rounded sm">arrow_forward</span>
                                <span class="material-symbols-rounded sm icon-accent">location_on</span>
                                <span><?= e($sh['sucursal_destino']) ?></span>
                            </div>

                            <div class="profile-location-text mb-8">
                                <span>Enviado por: <strong><?= e($sh['remitente_nombre']) ?></strong></span> &bull;
                                <span>Recibe: <strong><?= e($sh['destinatario_nombre']) ?></strong></span>
                                <?php if (!empty($sh['costo_envio_rd'])): ?>
                                    &bull; <span>Envío: RD$ <?= number_format((float)$sh['costo_envio_rd'], 0) ?> (Paga: <?= e(str_replace('_', ' ', $sh['quien_paga_envio'])) ?>)</span>
                                <?php endif; ?>
                            </div>

                            <!-- Tracking Visual de 4 Pasos -->
                            <div class="shipment-stepper">
                                <div class="shipment-step <?= $currentIdx >= 0 ? 'done' : '' ?>">
                                    <span class="material-symbols-rounded sm">receipt_long</span>
                                    <span>Guía Registrada</span>
                                </div>
                                <div class="shipment-step <?= $currentIdx >= 1 ? 'done' : '' ?>">
                                    <span class="material-symbols-rounded sm">local_shipping</span>
                                    <span>En Tránsito</span>
                                </div>
                                <div class="shipment-step <?= $currentIdx >= 2 ? 'done' : '' ?>">
                                    <span class="material-symbols-rounded sm">store</span>
                                    <span>En Sucursal</span>
                                </div>
                                <div class="shipment-step <?= $currentIdx >= 3 ? 'done' : '' ?>">
                                    <span class="material-symbols-rounded filled sm">verified</span>
                                    <span>Recibido</span>
                                </div>
                            </div>

                            <div class="flex-between flex-wrap gap-sm">
                                <?php if (!empty($sh['foto_comprobante_guia'])): ?>
                                    <a href="<?= uploads_url($sh['foto_comprobante_guia'], 'general') ?>" target="_blank" class="detail-back-link">
                                        <span class="material-symbols-rounded sm">image</span>
                                        <span>Ver foto del recibo/guía</span>
                                    </a>
                                <?php else: ?>
                                    <span></span>
                                <?php endif; ?>

                                <div class="flex-center gap-sm flex-wrap">
                                    <?php if ($isSender && $sh['estado_envio'] === 'guia_registrada'): ?>
                                        <form action="<?= url('trueque/envio-estado/' . $sh['id']) ?>" method="POST" class="inline-flex">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="estado_envio" value="en_transito">
                                            <button type="submit" class="btn btn-secondary btn-auto btn-sm">
                                                <span class="material-symbols-rounded sm">local_shipping</span>
                                                <span>Marcar En Tránsito</span>
                                            </button>
                                        </form>
                                    <?php elseif ($isSender && $sh['estado_envio'] === 'en_transito'): ?>
                                        <form action="<?= url('trueque/envio-estado/' . $sh['id']) ?>" method="POST" class="inline-flex">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="estado_envio" value="disponible_sucursal">
                                            <button type="submit" class="btn btn-secondary btn-auto btn-sm">
                                                <span class="material-symbols-rounded sm">store</span>
                                                <span>Disponible en Terminal</span>
                                            </button>
                                        </form>
                                    <?php elseif ($isSender && $sh['estado_envio'] === 'disponible_sucursal'): ?>
                                        <span class="badge badge-muted">
                                            <span class="material-symbols-rounded sm">hourglass_top</span>
                                            <span>Esperando confirmación de <?= e($sh['destinatario_nombre']) ?></span>
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($isReceiver && $sh['estado_envio'] !== 'recibido_y_verificado'): ?>
                                        <form action="<?= url('trueque/envio-estado/' . $sh['id']) ?>" method="POST" class="inline-flex" data-confirm="¿Confirmas que recibiste el paquete y verificaste su contenido en buen estado?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="estado_envio" value="recibido_y_verificado">
                                            <button type="submit" class="btn btn-primary btn-auto btn-sm">
                                                <span class="material-symbols-rounded sm">check_circle</span>
                                                <span>Confirmar Paquete Recibido</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <details class="shipment-details-toggle">
                    <summary class="shipment-details-summary">
                        <span class="material-symbols-rounded sm">add_circle</span>
                        <span>¿Están en provincias distintas? Registrar guía de envío interprovincial</span>
                    </summary>

                    <form action="<?= url('trueque/envio/' . $proposal['id']) ?>" method="POST" enctype="multipart/form-data" class="shipment-form-box">
                        <?= csrf_field() ?>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="empresa_transporte" class="form-label">Empresa de Transporte RD</label>
                                <select name="empresa_transporte" id="empresa_transporte" class="form-control" required>
                                    <?php foreach ($empresasTransporte as $key => $label): ?>
                                        <option value="<?= e($key) ?>"><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="numero_guia" class="form-label">Número de Guía / Tracking</label>
                                <input type="text" name="numero_guia" id="numero_guia" class="form-control" required placeholder="Ej: CT-2026-88412">
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="sucursal_origen" class="form-label">Sucursal / Terminal Origen</label>
                                <input type="text" name="sucursal_origen" id="sucursal_origen" class="form-control" required placeholder="Ej: Santo Domingo (27 de Febrero)">
                            </div>

                            <div class="form-group">
                                <label for="sucursal_destino" class="form-label">Sucursal / Terminal Destino</label>
                                <input type="text" name="sucursal_destino" id="sucursal_destino" class="form-control" required placeholder="Ej: Santiago (Las Colinas)">
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="costo_envio_rd" class="form-label">Costo de Envío RD$ (Opcional)</label>
                                <input type="number" step="0.01" min="0" name="costo_envio_rd" id="costo_envio_rd" class="form-control" placeholder="Ej: 350">
                            </div>

                            <div class="form-group">
                                <label for="quien_paga_envio" class="form-label">¿Quién cubre el envío?</label>
                                <select name="quien_paga_envio" id="quien_paga_envio" class="form-control">
                                    <option value="destinatario">Paga el destinatario al retirar</option>
                                    <option value="remitente">Pagado por el remitente</option>
                                    <option value="mitad_y_mitad">Mitad y mitad (50/50)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="foto_comprobante_guia" class="form-label">Foto del Recibo / Guía (Opcional)</label>
                            <input type="file" name="foto_comprobante_guia" id="foto_comprobante_guia" class="form-control" accept="image/jpeg,image/png,image/webp">
                        </div>

                        <button type="submit" class="btn btn-primary btn-auto">
                            <span class="material-symbols-rounded sm">local_shipping</span>
                            <span>Registrar Guía y Notificar en el Chat</span>
                        </button>
                    </form>
                </details>
            </div>

            <!-- ===================================================================== -->
            <!-- PASO 2 (FINAL): CIERRE SEGURO Y VALIDACIÓN CON PIN DE ENTREGA         -->
            <!-- ===================================================================== -->
            <?php
                $hasPendingShipment = false;
                foreach (($shipments ?? []) as $s) {
                    if ($s['estado_envio'] !== 'recibido_y_verificado') {
                        $hasPendingShipment = true;
                        break;
                    }
                }
                $pinConfirmMsg = $hasPendingShipment
                    ? 'ATENCIÓN: Hay un envío interprovincial en curso que aún no ha sido marcado como Recibido y Verificado. ¿Estás completamente seguro de cerrar el trueque con el PIN ahora?'
                    : '¿Estás seguro de validar el PIN y cerrar definitivamente este trueque? Esta acción sellará el acuerdo y no se puede deshacer.';
            ?>
            <div class="shipment-section text-center">
                <div class="flex-between flex-wrap gap-sm mb-14">
                    <h4 class="card-title mb-0 icon-primary">
                        <span class="material-symbols-rounded sm">lock</span>
                        <span>Paso 2 (Final): Cierre Seguro con PIN</span>
                    </h4>
                    <span class="badge badge-terracotta">Solo al finalizar la entrega</span>
                </div>

                <div class="pin-display-badge">
                    <?= e($proposal['pin_cierre']) ?>
                </div>
                <div class="empty-state-desc mt-8 mb-14">
                    Una vez acordado el punto seguro o confirmado el envío interprovincial, ingresa este PIN para sellar definitivamente el trueque y sumar puntos de reputación.
                </div>

                <!-- Formulario para ingresar el PIN y concluir -->
                <form action="<?= url('trueque/validar-pin/' . $proposal['id']) ?>" method="POST" class="chat-input-form max-w-420 mx-auto" data-confirm="<?= e($pinConfirmMsg) ?>">
                    <?= csrf_field() ?>
                    <input type="text" 
                           name="pin_cierre" 
                           class="form-control otp-digit-input" 
                           placeholder="PIN" 
                           maxlength="6" 
                           pattern="[0-9]{6}" 
                           required>
                    <button type="submit" class="btn btn-accent btn-auto">
                        Validar y Cerrar
                    </button>
                </form>
            </div>
        </div>

    <!-- CASO 3: COMPLETADA -> CALIFICACIÓN Y REPUTACIÓN (Nodo 9) -->
    <?php elseif ($proposal['estado'] === 'completada'): ?>
        <div class="card card-padded text-center mb-18">
            <div class="mb-8">
                <span class="material-symbols-rounded filled auth-icon icon-primary">emoji_events</span>
            </div>
            <h3 class="card-title mb-4 justify-center icon-primary">
                ¡Trueque Completado con Éxito!
            </h3>
            <p class="form-text mb-16">
                La entrega física fue validada. Ambos miembros sumaron +15 Puntos de Confianza comunitaria.
            </p>

            <?php if (!$hasReviewed): ?>
                <div class="deal-summary-card text-left max-w-520 mx-auto">
                    <h4 class="card-title mb-12">
                        <span class="material-symbols-rounded filled sm icon-gold">star</span>
                        <span>Califica a tu compañero de trueque:</span>
                    </h4>
                    <form action="<?= url('trueque/calificar/' . $proposal['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-group">
                            <label class="form-label">Puntuación General (1 a 5 Estrellas)</label>
                            <select name="puntuacion" class="form-control">
                                <option value="5">5 Estrellas (Excelente)</option>
                                <option value="4">4 Estrellas (Muy Bueno)</option>
                                <option value="3">3 Estrellas (Bueno)</option>
                                <option value="2">2 Estrellas (Regular)</option>
                                <option value="1">1 Estrella (Deficiente)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="comentario" class="form-label">Comentario de retroalimentación</label>
                            <textarea name="comentario" id="comentario" class="form-control" rows="2" placeholder="Puntual, artículo en excelente condición, 100% recomendado..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Enviar Calificación y Sumar Puntos
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="badge badge-kyc-2">
                    <span class="material-symbols-rounded filled sm">verified</span>
                    <span>Ya has calificado esta transacción</span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- ========================================================================= -->
    <!-- ÁREA DEL CHAT DE NEGOCIACIÓN EN TIEMPO REAL (Polling Inteligente 4s) -->
    <!-- ========================================================================= -->
    <div class="chat-window">
        
        <!-- Header del Chat -->
        <div class="card-header">
            <div class="flex-center gap-sm">
                <span class="material-symbols-rounded icon-primary">chat</span>
                <div>
                    <div class="product-title mb-0">
                        Chat con <?= e($isProposer ? $proposal['receptor_nombre'] : $proposal['proponente_nombre']) ?>
                    </div>
                    <div class="profile-location-text icon-success font-bold">
                        &bull; Negociación activa en línea
                    </div>
                </div>
            </div>
        </div>

        <!-- Mensajes del Chat con Scroll (Bloqueado si trueque mixto sin pre-pago) -->
        <?php if (empty($chatUnlocked)): ?>
            <div class="card-padded">
                <div class="alert alert-error mb-0">
                    <span class="material-symbols-rounded sm">lock</span>
                    <div>
                        <strong>Chat bloqueado hasta registrar pago previo:</strong> En los trueques mixtos es obligatorio adjuntar un monto pre-pagado sujeto a confirmación por el dueño antes de poder comunicarse entre sí.
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div id="chatMessages" class="chat-messages-box" data-proposal-id="<?= (int)$proposal['id'] ?>" data-user-id="<?= (int)$userId ?>">
                <?php foreach ($messages as $msg): ?>
                    <?php 
                        $esMio = ((int)$msg['emisor_id'] === $userId);
                        $esSistema = ($msg['tipo_mensaje'] === 'sistema' || $msg['tipo_mensaje'] === 'proposicion_zona_segura');
                    ?>
                    <?php if ($esSistema): ?>
                        <div class="msg-item msg-system" data-id="<?= $msg['id'] ?>">
                            <?= e($msg['mensaje']) ?>
                        </div>
                    <?php else: ?>
                        <div class="msg-item <?= $esMio ? 'msg-mine' : 'msg-other' ?>" data-id="<?= $msg['id'] ?>">
                            <div class="msg-text">
                                <?= e($msg['mensaje']) ?>
                            </div>
                            <div class="msg-time">
                                <?= date('h:i A', strtotime($msg['creado_en'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Formulario para Enviar Mensaje -->
            <div class="chat-input-bar">
                <form id="sendMessageForm" class="chat-input-form">
                    <input type="text" 
                           id="chatInputMessage" 
                           class="form-control chat-input-field" 
                           placeholder="Escribe un mensaje para acordar la entrega..." 
                           autocomplete="off" 
                           required>
                    <button type="submit" class="btn btn-primary chat-send-btn" title="Enviar mensaje" aria-label="Enviar mensaje">
                        <span class="material-symbols-rounded sm">send</span>
                    </button>
                </form>
            </div>
        <?php endif; ?>

    </div>

</div>
