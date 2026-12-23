<div class="profile-container">

    <!-- 1. Encabezado de Identidad y KYC (Fluido, móvil nativo, sin apriete ni badges sueltos) -->
    <div class="profile-identity-header">
        <!-- Avatar 100% Circular Inquebrantable -->
        <?php if (!empty($user['avatar'])): ?>
            <img src="<?= avatar_url($user['avatar']) ?>" alt="<?= e($user['nombre']) ?>" class="avatar avatar-lg" data-fallback="avatar">
        <?php else: ?>
            <div class="avatar avatar-lg avatar-initials">
                <?= strtoupper(substr($user['nombre'] ?? 'U', 0, 1)) ?>
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Columna de Información (Fluye sin límites de ancho y sin desborde) -->
        <div class="profile-info-col">
            <h1 class="profile-user-name">
                <?= e($user['nombre']) ?>
            </h1>

            <!-- Insignia KYC Orgánica Dominicana (Integrada con el Nombre) -->
            <div class="profile-kyc-row">
                <?php if ($user['kyc_nivel'] === 'nivel_2_identidad' && $user['kyc_estado'] === 'aprobado'): ?>
                    <span class="badge badge-gold badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">verified</span>
                        <span>Cédula Verificada (Nivel 2)</span>
                    </span>
                <?php elseif ($user['kyc_estado'] === 'pendiente_revision'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">hourglass_top</span>
                        <span>Cédula en Revisión</span>
                    </span>
                <?php else: ?>
                    <span class="badge badge-phone-verified">
                        <span class="material-symbols-rounded filled sm icon-primary">verified</span>
                        <span>Teléfono Verificado (Nivel 1)</span>
                    </span>
                <?php endif; ?>
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Ubicación Dominicana -->
            <div class="profile-location-text">
                <span class="material-symbols-rounded sm icon-primary">location_on</span>
                <span class="text-break">
                    <?= e($user['municipio_nombre'] ?? 'Municipio no definido') ?>, <?= e($user['provincia_nombre'] ?? 'República Dominicana') ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Biografía Directa (Tipografía limpia sobre el lienzo, sin cajas grises) -->
    <?php if (!empty($user['bio'])): ?>
        <p class="profile-bio-text">
            <?= nl2br(e($user['bio'])) ?>
        </p>
    <?php endif; ?>

    <!-- 2. Métricas Comunitarias en Línea Horizontal (Divididas por líneas sutiles, fluidas y sin apriete) -->
    <div class="metrics-strip">
        <div class="metric-col">
            <div class="metric-val icon-primary">
                <?= count($reviews ?? []) ?>
            </div>
            <div class="metric-lbl">
                Reseñas
            </div>
        </div>

        <div class="metric-sep"></div>

        <div class="metric-col">
            <div class="metric-val icon-accent">
                <?= (int)$user['total_trueques_completados'] ?>
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
            <div class="metric-lbl">
                Trueques
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="metric-sep"></div>

        <div class="metric-col">
            <div class="metric-val icon-primary">
                <?= (int)$user['impacto_articulos_reutilizados'] ?>
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
            <div class="metric-lbl">
                Reutilizados
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="metric-sep"></div>

        <div class="metric-col">
            <div class="metric-val icon-success">
                <?= number_format((float)$user['impacto_kg_reutilizados'], 1) ?> kg
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
            <div class="metric-lbl">
                Ecológicos
                <?php if (($user['credencial_estado'] ?? 'no_enviado') === 'aprobado'): ?>
                    <span class="badge badge-green badge-kyc-chip">
                        <span class="material-symbols-rounded filled sm">workspace_premium</span>
                        <span>Credencial Verificada<?= !empty($user['titulo_especialidad']) ? ': ' . e($user['titulo_especialidad']) : '' ?></span>
                    </span>
                <?php elseif (($user['credencial_estado'] ?? 'no_enviado') === 'pendiente'): ?>
                    <span class="badge badge-terracotta badge-kyc-chip">
                        <span class="material-symbols-rounded sm">hourglass_top</span>
                        <span>Credencial en Revisión</span>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 3. ACCIÓN PRINCIPAL (CTA PRIMARIO DESTACADO EN TERRACOTA) -->
    <div class="mb-14">
        <a href="<?= url('publicar') ?>" class="btn btn-accent btn-lg">
            <span class="material-symbols-rounded">add_circle</span>
            <span>Publicar Bien o Talento</span>
        </a>
    </div>

    <!-- 4. Cuadrícula Simétrica de Acciones Secundarias (Fluida en pantallas pequeñas) -->
    <div class="profile-actions-grid">
        <a href="<?= url('mis-publicaciones') ?>" class="btn btn-secondary btn-sm">
            <span class="material-symbols-rounded sm">inventory_2</span>
            <span>Mis Publicaciones</span>
        </a>

        <a href="<?= url('perfil/editar') ?>" class="btn btn-secondary btn-sm">
            <span class="material-symbols-rounded sm">edit</span>
            <span>Editar Perfil</span>
        </a>

        <?php if ($user['kyc_nivel'] !== 'nivel_2_identidad' || $user['kyc_estado'] !== 'aprobado'): ?>
            <a href="<?= url('perfil/kyc') ?>" class="btn btn-secondary btn-sm">
                <span class="material-symbols-rounded filled sm icon-gold">verified</span>
                <span>Subir Cédula (Nivel 2)</span>
            </a>
        <?php endif; ?>

        <a href="<?= url('perfil/comercio') ?>" class="btn btn-secondary btn-sm">
            <span class="material-symbols-rounded sm icon-primary">storefront</span>
            <span><?= !empty($user['es_comercio_b2b']) ? 'Mi Comercio B2B' : 'Registrar Comercio' ?></span>
        </a>

        <?php if (!empty($user['es_comercio_b2b']) && !empty($user['b2b_slug'])): ?>
            <a href="<?= url('comercio/' . $user['b2b_slug']) ?>" class="btn btn-secondary btn-sm">
                <span class="material-symbols-rounded sm">open_in_new</span>
                <span>Ver Vitrina</span>
            </a>
        <?php endif; ?>
    </div>

    <!-- 4.0 Modalidad de Servicio y Tarifa -->
    <?php
        $mod = $user['modalidad_servicio'] ?? 'solo_trueque';
        $modLabel = match ($mod) {
            'solo_pago_online' => 'Solo Pago Online',
            'ambos' => 'Trueque y Pago Online',
            default => 'Solo Trueque',
        };
        $curSymbol = (($user['tarifa_moneda'] ?? 'DOP') === 'USD') ? 'US$' : 'RD$';
        $tarifaLabel = ($user['tarifa_tipo'] ?? '') === 'por_hora' ? 'por hora' : 'por servicio';
        $isPaidAvailable = in_array($mod, ['solo_pago_online', 'ambos'], true) && (float)($user['tarifa_monto'] ?? 0) > 0;
    ?>
    <div class="deal-summary-card mb-20">
        <div class="flex-between flex-wrap gap-sm mb-8">
            <strong class="product-author-name icon-primary mb-0">
                <span class="material-symbols-rounded sm">payments</span>
                <span>Modalidad: <?= e($modLabel) ?></span>
            </strong>
            <?php if (!empty($user['titulo_especialidad'])): ?>
                <span class="badge badge-muted"><?= e($user['titulo_especialidad']) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($isPaidAvailable): ?>
            <p class="form-text mb-8">
                Tarifa de servicio digital: <strong><?= e($curSymbol) ?> <?= number_format((float)$user['tarifa_monto'], 2) ?></strong> <?= e($tarifaLabel) ?>
                (9% HappiCasaRD · 91% proveedor).
            </p>
            <?php if (empty($isOwnProfile) && is_authenticated()): ?>
                <form action="<?= url('servicio/contratar/' . (int)$user['id']) ?>" method="POST" data-service-hire-form="1" data-unit-price="<?= e((string)$user['tarifa_monto']) ?>" data-currency="<?= e((string)($user['tarifa_moneda'] ?? 'DOP')) ?>">
                    <?= csrf_field() ?>
                    <div class="grid-2 mb-8">
                        <div class="form-group mb-0">
                            <label for="cantidad_unidades" class="form-label"><?= ($user['tarifa_tipo'] ?? '') === 'por_hora' ? 'Horas estimadas' : 'Cantidad de servicios' ?></label>
                            <input type="number" id="cantidad_unidades" name="cantidad_unidades" class="form-control" min="1" max="40" value="1" required>
                        </div>
                        <div class="form-group mb-0">
                            <label for="descripcion_solicitud" class="form-label">Descripción breve</label>
                            <input type="text" id="descripcion_solicitud" name="descripcion_solicitud" class="form-control" placeholder="Ej: Revisión o trabajo solicitado..." required>
                        </div>
                    </div>
                    <div class="tr-split-box mb-12">
                        <div class="tr-split-row"><span>Total pago digital:</span><strong data-split="bruto"></strong></div>
                        <div class="tr-split-row"><span>Comisión plataforma (9%):</span><strong data-split="fee9"></strong></div>
                        <div class="tr-split-row"><span>Pago neto al proveedor (91%):</span><strong data-split="net91"></strong></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm btn-auto">
                        <span class="material-symbols-rounded sm">credit_score</span>
                        <span>Pagar Servicio Online</span>
                    </button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <p class="form-text mb-0">Disponible para trueque directo de bienes o servicios entre usuarios (sin comisión).</p>
        <?php endif; ?>
    </div>

    <?php if (!empty($isOwnProfile) && !empty($serviceOrders)): ?>
        <div class="deal-summary-card mb-20">
            <strong class="product-author-name icon-primary mb-8">
                <span class="material-symbols-rounded sm">receipt_long</span>
                <span>Servicios Digitales (Regla 9% / 91%)</span>
            </strong>
            <?php foreach ($serviceOrders as $ord): ?>
                <?php $ordCur = ($ord['tarifa_moneda'] === 'USD') ? 'US$' : 'RD$'; ?>
                <div class="tr-split-box mb-8">
                    <div class="tr-split-row">
                        <strong><?= e($ord['descripcion_solicitud']) ?></strong>
                        <span class="badge badge-muted"><?= e(str_replace('_', ' ', $ord['estado'])) ?></span>
                    </div>
                    <div class="form-text mb-0">
                        Total: <?= e($ordCur) ?> <?= number_format((float)$ord['monto_bruto'], 2) ?>
                        · HappiCasaRD (9%): <?= e($ordCur) ?> <?= number_format((float)$ord['comision_plataforma_9'], 2) ?>
                        · Proveedor (91%): <?= e($ordCur) ?> <?= number_format((float)$ord['pago_neto_proveedor_91'], 2) ?>
                    </div>
                    <?php if ((int)$ord['client_id'] === (int)$user['id'] && $ord['estado'] === 'pagado_retenido'): ?>
                        <form action="<?= url('servicio/completar/' . (int)$ord['id']) ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-secondary btn-sm btn-auto">Confirmar y Liberar 91%</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- 4.1 Opiniones y Reseñas Recibidas -->
    <?php require __DIR__ . '/../partials/_reviews_list.php'; ?>

    <!-- 6. Pie de Página de Sesión -->
    <div class="profile-logout-bar">
        <a href="<?= url('logout') ?>" class="profile-logout-link">
            <span class="material-symbols-rounded sm">logout</span>
            <span>Cerrar Sesión</span>
        </a>
    </div>

</div>
