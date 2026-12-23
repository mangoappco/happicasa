<div class="proposal-container">

    <!-- Stepper de Progreso Superior -->
    <div class="stepper-header">
        <div class="stepper-progress-track">
            <div id="step-progress-fill" class="stepper-progress-fill"></div>
        </div>
        <div id="step-pill-1" class="step-indicator active">
            <span class="material-symbols-rounded sm">inventory_2</span>
            <span>1. Tu Oferta</span>
        </div>
        <div id="step-pill-2" class="step-indicator">
            <span class="material-symbols-rounded sm">location_on</span>
            <span>2. Ubicación RD</span>
        </div>
        <div id="step-pill-3" class="step-indicator">
            <span class="material-symbols-rounded sm">swap_horiz</span>
            <span>3. Qué Buscas</span>
        </div>
    </div>

<?php $activeIntencion = ($intencion ?? 'ofrecer') === 'necesito' ? 'necesito' : 'ofrecer'; ?>
    <div class="card card-padded">
        <form action="<?= url('publicar') ?>" method="POST" enctype="multipart/form-data" id="publishForm">
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label">Tipo de publicación *</label>
                <div class="trd-intencion-row">
                    <label class="trd-intencion-opt">
                        <input type="radio" name="intencion" value="ofrecer" <?= $activeIntencion === 'ofrecer' ? 'checked' : '' ?>>
                        <span>Ofrecer (tengo algo para dar o intercambiar)</span>
                    </label>
                    <label class="trd-intencion-opt">
                        <input type="radio" name="intencion" value="necesito" <?= $activeIntencion === 'necesito' ? 'checked' : '' ?>>
                        <span>Necesito (busco un bien, servicio o ayuda)</span>
                    </label>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- PASO 1: QUÉ OFRECES O NECESITAS Y FOTOS -->
            <!-- ============================================================= -->
            <div id="step-1" class="step-content">
                <div class="form-group">
                    <h2 class="card-title">
                        <?= $activeIntencion === 'necesito' ? 'Paso 1: ¿Qué necesitas en tu hogar o comunidad?' : 'Paso 1: ¿Qué deseas ofrecer en trueque?' ?>
                    </h2>
                    <p class="empty-state-desc">
                        <?= $activeIntencion === 'necesito' ? 'Elige si necesitas un objeto físico, un servicio u oficio, o apoyo comunitario.' : 'Elige si ofreces un objeto físico reutilizable o tus horas de talento / oficio.' ?>
                    </p>
                </div>

                <!-- Selector de Tipo: Bien, Talento, Donación, Voluntariado -->
                <div class="form-group">
                    <div class="proposal-modes-grid">
                        <label class="proposal-mode-card active" id="label_tipo_bien">
                            <input type="radio" name="tipo" value="bien" checked id="tipo_bien">
                            <div>
                                <div class="proposal-mode-title">
                                    <span class="material-symbols-rounded sm">inventory_2</span>
                                    <span>Bien Físico</span>
                                </div>
                                <div class="proposal-mode-desc">Objeto, herramienta o artículo</div>
                            </div>
                        </label>

                        <label class="proposal-mode-card" id="label_tipo_talento">
                            <input type="radio" name="tipo" value="talento" id="tipo_talento">
                            <div>
                                <div class="proposal-mode-title">
                                    <span class="material-symbols-rounded sm">handyman</span>
                                    <span>Talento u Oficio</span>
                                </div>
                                <div class="proposal-mode-desc">Servicio, clases o reparación</div>
                            </div>
                        </label>

                        <label class="proposal-mode-card" id="label_tipo_donacion">
                            <input type="radio" name="tipo" value="donacion" id="tipo_donacion">
                            <div>
                                <div class="proposal-mode-title">
                                    <span class="material-symbols-rounded sm">volunteer_activism</span>
                                    <span>Donación</span>
                                </div>
                                <div class="proposal-mode-desc">Entrega gratuita sin retorno</div>
                            </div>
                        </label>

                        <label class="proposal-mode-card" id="label_tipo_voluntariado">
                            <input type="radio" name="tipo" value="voluntariado" id="tipo_voluntariado">
                            <div>
                                <div class="proposal-mode-title">
                                    <span class="material-symbols-rounded sm">diversity_1</span>
                                    <span>Voluntariado</span>
                                </div>
                                <div class="proposal-mode-desc">Tiempo o ayuda comunitaria gratis</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Título y Categoría -->
                <div class="form-group">
                    <label for="titulo" class="form-label">Título de la publicación (*)</label>
                    <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Ej: Bicicleta Montañera Rin 26 / Clases de Guitarra" required>
                </div>

                <div class="form-group">
                    <label for="categoria_id" class="form-label">Categoría (*)</label>
                    <select id="categoria_id" name="categoria_id" class="form-control" required>
                        <option value="">-- Selecciona una categoría --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>">
                                <?= e($cat['nombre']) ?> (<?= ucfirst($cat['tipo_permitido']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Fotos -->
                <div class="form-group">
                    <label for="imagen_principal" class="form-label">Foto Principal (*) (Portada nítida)</label>
                    <input type="file" id="imagen_principal" name="imagen_principal" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    <div id="preview_main"></div>
                </div>

                <div class="form-group">
                    <label for="galeria" class="form-label">Fotos adicionales (Opcional, hasta 4 fotos)</label>
                    <input type="file" id="galeria" name="galeria[]" multiple class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <!-- Condición para Bien Físico -->
                <div id="campos_bien" class="form-group">
                    <label for="estado_bien" class="form-label">Condición del Bien</label>
                    <select id="estado_bien" name="estado_bien" class="form-control">
                        <option value="buen_estado" selected>Buen estado (Totalmente funcional)</option>
                        <option value="como_nuevo">Como nuevo (Poco uso)</option>
                        <option value="nuevo">Nuevo / Sellado</option>
                        <option value="detalles_leves">Detalles estéticos leves</option>
                        <option value="para_reparar_piezas">Para reparar o piezas</option>
                    </select>
                </div>

                <!-- Descripción -->
                <div class="form-group">
                    <label for="descripcion" class="form-label">Descripción detallada (*)</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="3" placeholder="Describe especificaciones, tiempo de uso o detalles importantes..." required></textarea>
                </div>

                <div class="profile-logout-bar">
                    <button type="button" class="btn btn-primary btn-auto" data-step-to="2">
                        <span>Siguiente: Ubicación</span>
                        <span class="material-symbols-rounded sm">arrow_forward</span>
                    </button>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- PASO 2: UBICACIÓN Y VALORACIÓN -->
            <!-- ============================================================= -->
            <div id="step-2" class="step-content">
                <div class="form-group">
                    <h2 class="card-title">
                        Paso 2: ¿Dónde se encuentra en República Dominicana?
                    </h2>
                    <p class="empty-state-desc">
                        Facilita que vecinos de tu provincia o municipio hagan trueque sin complicaciones logísticas.
                    </p>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="provincia_id" class="form-label">Provincia (*)</label>
                        <select id="provincia_id" name="provincia_id" class="form-control" data-geo-provincia="municipio_id" required>
                            <?php foreach ($provincias as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= ((int)$p['id'] === (int)$user['provincia_id']) ? 'selected' : '' ?>>
                                    <?= e($p['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="municipio_id" class="form-label">Municipio (*)</label>
                        <select id="municipio_id" name="municipio_id" class="form-control" data-geo-municipio="municipio_id" required>
                            <?php foreach ($municipios as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= ((int)$m['id'] === (int)$user['municipio_id']) ? 'selected' : '' ?>>
                                    <?= e($m['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div id="campo_valor_rd" class="form-group">
                        <label for="valor_estimado_rd" class="form-label">Valor Estimado de Referencia (RD$)</label>
                        <input type="number" step="50" min="0" id="valor_estimado_rd" name="valor_estimado_rd" class="form-control" placeholder="Ej: 2000">
                        <div class="form-text">Solo para orientar la equivalencia del intercambio.</div>
                    </div>

                    <div class="form-group">
                        <label for="peso_estimado_kg" class="form-label">Peso estimado (kg)</label>
                        <input type="number" step="0.1" min="0.1" id="peso_estimado_kg" name="peso_estimado_kg" class="form-control" value="1.0">
                        <div class="form-text">Suma al contador comunitario de economía circular.</div>
                    </div>
                </div>

                <div class="flex-between">
                    <button type="button" class="btn btn-secondary btn-auto" data-step-to="1">
                        <span class="material-symbols-rounded sm">arrow_back</span>
                        <span>Volver</span>
                    </button>
                    <button type="button" class="btn btn-primary btn-auto" data-step-to="3">
                        <span>Siguiente: Qué buscas</span>
                        <span class="material-symbols-rounded sm">arrow_forward</span>
                    </button>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- PASO 3: QUÉ BUSCAS Y PUBLICACIÓN -->
            <!-- ============================================================= -->
            <div id="step-3" class="step-content">
                <div class="form-group">
                    <h2 class="card-title">
                        Paso 3: ¿Qué buscas a cambio?
                    </h2>
                    <p class="empty-state-desc">
                        Indica qué te interesa recibir para que otros miembros puedan proponerte trueque.
                    </p>
                </div>

                <!-- AVISO PARA DONACIÓN / VOLUNTARIADO -->
                <div id="aviso_aporte_gratuito" class="b2b-status-banner approved d-none">
                    <span class="material-symbols-rounded icon-primary">volunteer_activism</span>
                    <div>
                        <strong>Aporte Comunitario Gratuito</strong>
                        <div class="form-text mb-0">Al publicar como Donación o Voluntariado, no necesitas pedir nada a cambio. La comunidad podrá contactarte directamente para coordinar la entrega.</div>
                    </div>
                </div>

                <!-- QUÉ BUSCO A CAMBIO -->
                <div id="campo_que_busco" class="form-group detail-seeking-box">
                    <label for="que_busco_a_cambio" class="form-label detail-seeking-label">
                        <span class="material-symbols-rounded sm">swap_horiz</span>
                        <span>¿Qué buscas a cambio? (*)</span>
                    </label>
                    <input type="text" 
                           id="que_busco_a_cambio" 
                           name="que_busco_a_cambio" 
                           class="form-control" 
                           placeholder="Ej: Busco taladro, herramientas de carpintería o laptop básica..." 
                           required>
                    <div class="form-text">
                        Sé específico y directo para facilitar coincidencias rápidas.
                    </div>
                </div>

                <div id="campo_modalidad_mixto" class="form-group">
                    <label for="permite_trueque_mixto" class="form-label">Modalidad de Intercambio</label>
                    <select id="permite_trueque_mixto" name="permite_trueque_mixto" class="form-control">
                        <option value="1" selected>Acepto trueque mixto (Ítem + pequeña diferencia en RD$ si aplica)</option>
                        <option value="0">Solo 100% Trueque directo (Sin dinero)</option>
                    </select>
                </div>

                <!-- Impulsor Disponible Hoy -->
                <div class="deal-summary-card flex-between">
                    <div>
                        <div class="product-author-name">
                            <span class="material-symbols-rounded filled sm icon-accent">bolt</span>
                            <span>Activar insignia "Disponible Hoy"</span>
                        </div>
                        <div class="form-text">
                            Indica que tienes disponibilidad inmediata para cerrar el trueque hoy mismo.
                        </div>
                    </div>
                    <div>
                        <input type="checkbox" name="disponible_hoy" value="1">
                    </div>
                </div>

                <div class="flex-between">
                    <button type="button" class="btn btn-secondary btn-auto" data-step-to="2">
                        <span class="material-symbols-rounded sm">arrow_back</span>
                        <span>Volver</span>
                    </button>
                    <button type="submit" class="btn btn-accent btn-auto btn-lg">
                        <span class="material-symbols-rounded sm">publish</span>
                        <span>Publicar Oferta de Trueque</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
