<div class="card card-padded form-card-container">
    <div class="flex-between gap-md mb-20">
        <h1 class="card-title mb-0">
            <span class="material-symbols-rounded filled icon-accent">bolt</span>
            <span>Impulsar con "Disponible Hoy"</span>
        </h1>
        <a href="<?= url('mis-publicaciones') ?>" class="btn btn-secondary btn-auto btn-sm">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver</span>
        </a>
    </div>

    <!-- Resumen de la Publicación a Destacar -->
    <div class="deal-item-row deal-summary-card mb-24">
        <img src="<?= publication_img_url($publication) ?>" 
             alt="<?= e($publication['titulo']) ?>" 
             class="deal-item-thumb"
             data-fallback="<?= ($publication['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
        <div class="flex-1 min-w-0">
            <h3 class="product-title"><?= e($publication['titulo']) ?></h3>
            <span class="badge badge-green">
                <?= ($publication['tipo'] === 'talento') ? 'Talento / Oficio' : 'Artículo Reutilizable' ?>
            </span>
            <span class="profile-location-text">
                <?= e($publication['provincia_nombre'] ?? '') ?>
            </span>
        </div>
    </div>

    <form action="<?= url('publicacion/destacar/' . $publication['id']) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- Selector de Paquete de Duración -->
        <label class="form-label">Selecciona la Duración del Impulso:</label>
        <div class="proposal-modes-grid mb-24">
            <label class="proposal-mode-card">
                <input type="radio" name="dias_duracion" value="3" checked>
                <div class="flex-1">
                    <strong class="proposal-mode-title">3 Días</strong>
                    <span class="proposal-mode-desc">Fin de semana activo</span>
                    <div class="detail-price-rd">RD$ 150</div>
                </div>
            </label>

            <label class="proposal-mode-card active">
                <input type="radio" name="dias_duracion" value="7">
                <div class="flex-1">
                    <span class="badge badge-accent mb-4">MÁS POPULAR</span>
                    <strong class="proposal-mode-title">7 Días</strong>
                    <span class="proposal-mode-desc">1 Semana completa</span>
                    <div class="detail-price-rd">RD$ 300</div>
                </div>
            </label>

            <label class="proposal-mode-card">
                <input type="radio" name="dias_duracion" value="15">
                <div class="flex-1">
                    <strong class="proposal-mode-title">15 Días</strong>
                    <span class="proposal-mode-desc">Máxima visibilidad</span>
                    <div class="detail-price-rd">RD$ 550</div>
                </div>
            </label>
        </div>

        <!-- Método de Pago -->
        <label class="form-label">Método de Pago:</label>
        <div class="proposal-modes-grid mb-20">
            <label class="proposal-mode-card">
                <input type="radio" name="metodo_pago" value="tarjeta" checked id="radio-tarjeta">
                <span class="material-symbols-rounded icon-primary">credit_card</span>
                <div>
                    <strong>Tarjeta de Crédito o Débito</strong>
                    <div class="form-text">Pago online seguro para destacar perfil o publicación</div>
                </div>
            </label>

            <label class="proposal-mode-card">
                <input type="radio" name="metodo_pago" value="transferencia_bancaria" id="radio-transf">
                <span class="material-symbols-rounded icon-primary">account_balance</span>
                <div>
                    <strong>Transferencia Bancaria RD</strong>
                    <div class="form-text">Popular, Banreservas, BHD</div>
                </div>
            </label>
        </div>

        <!-- Datos para Transferencia Bancaria -->
        <div id="seccion-banco" class="deal-summary-card mb-24">
            <h4 class="card-title">
                <span class="material-symbols-rounded sm icon-primary">info</span>
                <span>Cuentas Bancarias Oficiales TruequeRD</span>
            </h4>

            <div class="detail-desc-text mb-16">
                <div>&bull; <strong>Banco Popular Dominicano:</strong> Cta Corriente # 800-123456-7 (TruequeRD SRL)</div>
                <div>&bull; <strong>Banreservas:</strong> Cta Ahorros # 960-987654-3 (TruequeRD SRL)</div>
                <div>&bull; <strong>Banco BHD:</strong> Cta Corriente # 012-345678-9 (TruequeRD SRL)</div>
            </div>

            <div class="form-group mb-14">
                <label class="form-label">Número de Referencia o Confirmación del Banco</label>
                <input type="text" name="referencia_pago" class="form-control" placeholder="Ej: REF-9842145">
            </div>

            <div class="form-group mb-0">
                <label class="form-label">Comprobante de Pago (Captura o Foto)</label>
                <div class="tr-file-picker" data-file-picker="1">
                    <input type="file" name="comprobante" class="tr-file-input-hidden" accept="image/*">
                    <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">
                        <span class="material-symbols-rounded sm">upload_file</span>
                        <span>Seleccionar archivo</span>
                    </button>
                    <span class="tr-file-name">Ningún archivo seleccionado</span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-accent btn-lg">
            <span class="material-symbols-rounded filled">bolt</span>
            <span>Enviar Solicitud de Impulso</span>
        </button>
    </form>
</div>
