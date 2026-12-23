<?php
declare(strict_types=1);
/** @var array $packages */
/** @var array $provincias */
/** @var array $topProviders */
?>
<section class="care-hero">
    <span class="care-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
        HappiCasaRD · CuidadoresRD · República Dominicana
    </span>
    <h1 class="care-hero__title">Cuidado humano y enfermería confiable en tu hogar</h1>
    <p class="care-hero__subtitle">
        Desde asistencia clínica puntual de 1 hora hasta equipos interdisciplinarios completos, con liquidación transparente sin cargos ocultos.
    </p>
    <div class="care-hero__ctas">
        <a href="<?= e(url('solicitar')) ?>" class="btn btn-primary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">calendar_month</span>
            <span>Solicitar cuidador(a)</span>
        </a>
        <a href="<?= e(url('registro-profesional')) ?>" class="btn btn-secondary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">badge</span>
            <span>Únete al equipo</span>
        </a>
    </div>

</section>

<!-- Niveles 1 al 5 (Nivel 6 Legado y Homenaje visible_on_main = 0 vive en /homenajes-de-vida) -->
<section aria-labelledby="nivelesTitle">
    <div class="catalog-header-bar">
        <h2 id="nivelesTitle" class="care-pkg-card__title">Niveles de Servicio</h2>
        <a href="<?= e(url('proveedores')) ?>" class="catalog-quick-offer">
            <span>Explorar cuidadores verificados</span>
            <span class="material-symbols-rounded sm" aria-hidden="true">arrow_forward</span>
        </a>
    </div>

    <div class="care-packages-grid">
        <?php foreach ($packages as $pkg): ?>
            <?php
            $base = number_format((float)$pkg['tarifa_base_rd'], 0, '.', ',');
            $max = !empty($pkg['tarifa_max_rd']) && (float)$pkg['tarifa_max_rd'] > (float)$pkg['tarifa_base_rd']
                ? ' – ' . number_format((float)$pkg['tarifa_max_rd'], 0, '.', ',')
                : '';
            $opciones = !empty($pkg['opciones_detalle']) ? json_decode((string)$pkg['opciones_detalle'], true) : null;
            ?>
            <article class="care-pkg-card">
                <?php if (!empty($pkg['imagen_portada'])): ?>
                    <div class="care-pkg-card__cover-wrap">
                        <img src="<?= e(uploads_url($pkg['imagen_portada'], 'general')) ?>" alt="<?= e($pkg['nombre']) ?>" class="care-pkg-card__cover" loading="lazy">
                    </div>
                <?php endif; ?>

                <div class="care-pkg-card__top">
                    <span class="care-pkg-level">
                        <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($pkg['icono']) ?></span>
                        Nivel <?= (int)$pkg['nivel'] ?>
                    </span>
                    <?php if (!empty($pkg['requiere_licencia_clinica'])): ?>
                        <span class="care-pkg-badge-gold">
                            <span class="material-symbols-rounded sm" aria-hidden="true">clinical_notes</span>
                            Certificación clínica
                        </span>
                    <?php endif; ?>
                </div>

                <h3 class="care-pkg-card__title"><?= e($pkg['nombre']) ?></h3>
                <div class="care-pkg-card__price">
                    RD$ <?= e($base . $max) ?> / <?= e($pkg['modalidad_tarifa']) ?>
                </div>
                <p class="care-pkg-card__meta"><strong>Horario:</strong> <?= e($pkg['horario_referencia']) ?></p>
                <p><?= e($pkg['servicios_incluidos']) ?>.</p>

                <?php if (is_array($opciones) && !empty($opciones)): ?>
                    <ul class="care-pkg-options-list">
                        <?php foreach ($opciones as $opText): ?>
                            <li>
                                <span class="material-symbols-rounded sm" aria-hidden="true">check_circle</span>
                                <span><?= e($opText) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="care-pkg-card__actions">
                    <a href="<?= e(url('solicitar?paquete=' . (int)$pkg['id'])) ?>" class="btn btn-primary btn-auto btn-sm">
                        <?= !empty($pkg['permite_calendario']) ? 'Reservar por hora' : 'Solicitar nivel' ?>
                    </a>
                    <a href="<?= e(url('proveedores?paquete=' . (int)$pkg['id'])) ?>" class="btn btn-secondary btn-auto btn-sm">
                        Ver profesionales
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Nivel 6: Bloque Separado para Homenajes de Vida con su propia portada -->
    <article class="care-nivel6-card" aria-labelledby="nivel6Title">
        <div class="care-nivel6-card__media">
            <img src="<?= e(uploads_url('paquetes/homenajes_nivel6.webp', 'general')) ?>" alt="Homenajes de Vida · Nivel 6" loading="lazy">
        </div>
        <div class="care-nivel6-card__body">
            <span class="care-nivel6-badge">
                <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
                Nivel 6 · Legado y Homenajes de Vida
            </span>
            <h3 id="nivel6Title" class="care-pkg-card__title">Homenajes de Vida y Acompañamiento en Despedidas</h3>
            <p class="mb-0">
                Directorio especializado de tanatólogos, traslados 24/7, gestores legales, coordinadores de ceremonia, diseño personalizado de despedidas, ataúdes/urnas artesanales y conmemoraciones para familias.
            </p>
            <div class="care-hero__ctas mt-8">
                <a href="<?= e(url('homenajes-de-vida')) ?>" class="btn btn-primary btn-auto btn-sm">
                    <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
                    <span>Explorar Homenajes (Nivel 6)</span>
                </a>
                <a href="<?= e(url('homenajes-de-vida/disenar')) ?>" class="btn btn-secondary btn-auto btn-sm">
                    <span>Diseñar despedida a medida</span>
                </a>
            </div>
        </div>
    </article>

</section>

<!-- Simulador Interactivo de Pago y Liquidación Transparente (9% / 91%) -->
<section class="care-surface" aria-labelledby="simTitle">
    <h2 id="simTitle" class="care-pkg-card__title">Simulador Transparente de Pago y Liquidación (9% / 91%)</h2>
    <p class="care-pkg-card__meta">La familia paga exactamente el valor del paquete o tarifa acordada menos su descuento (sin cargos extra).</p>

    <div class="care-sim-grid">
        <form id="careSimulatorForm" class="care-sim-form">
            <div class="form-group care-sim-full">
                <label for="sim_package_id" class="form-label">Nivel / Paquete</label>
                <select id="sim_package_id" class="form-control">
                    <?php foreach ($packages as $pkg): ?>
                        <option value="<?= (int)$pkg['id'] ?>"
                                data-base-rate="<?= e((string)$pkg['tarifa_base_rd']) ?>"
                                data-allows-calendar="<?= (int)$pkg['permite_calendario'] ?>">
                            Nivel <?= (int)$pkg['nivel'] ?> · <?= e($pkg['nombre']) ?> (RD$ <?= e(number_format((float)$pkg['tarifa_base_rd'], 0, '.', ',')) ?>/<?= e($pkg['modalidad_tarifa']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sim_units" class="form-label">Cantidad (horas / turnos)</label>
                <input type="number" id="sim_units" class="form-control" min="1" max="30" value="2">
            </div>

            <div class="form-group">
                <label for="sim_custom_rate" class="form-label">Tarifa opcional (RD$)</label>
                <input type="number" id="sim_custom_rate" class="form-control" min="0" step="50" placeholder="Tarifa base" data-auto-sync="1">
            </div>

            <div class="form-group care-sim-full">
                <label class="ap-checkbox-inline">
                    <input type="checkbox" id="sim_active_family" value="1">
                    <span>Familia con historial activo (-10% descuento)</span>
                </label>
            </div>
        </form>

        <div class="care-sim-summary">
            <div class="care-sim-row">
                <span>Subtotal servicio</span>
                <strong id="sim_out_subtotal">RD$ 2,000.00</strong>
            </div>
            <div class="care-sim-row">
                <span>Descuento familiar</span>
                <strong id="sim_out_discount">- RD$ 0.00</strong>
            </div>
            <div class="care-sim-row care-sim-row--total">
                <span>Pago total de la familia</span>
                <strong id="sim_out_family_pay">RD$ 2,000.00</strong>
            </div>
            <div class="care-sim-row">
                <span>Retención plataforma (9%)</span>
                <strong id="sim_out_platform_fee">RD$ 180.00</strong>
            </div>
            <div class="care-sim-row">
                <span>Neto para el cuidador (91%)</span>
                <strong id="sim_out_provider_net">RD$ 1,820.00</strong>
            </div>
        </div>
    </div>

</section>

<!-- Cómo funciona (4 pasos) -->
<section aria-labelledby="stepsTitle">
    <h2 id="stepsTitle" class="care-pkg-card__title">Cómo funciona en 4 pasos</h2>
    <div class="care-steps-grid">
        <div class="care-step-box">
            <strong>1. Elige el nivel</strong>
            <p class="care-pkg-card__meta">Selecciona desde asistencia puntual de 1h hasta cuidado clínico interdisciplinario.</p>
        </div>
        <div class="care-step-box">
            <strong>2. Profesional verificado</strong>
            <p class="care-pkg-card__meta">Validamos cédula dominicana y licencia/exequátur médico en niveles clínicos.</p>
        </div>
        <div class="care-step-box">
            <strong>3. Tarifa transparente</strong>
            <p class="care-pkg-card__meta">Sin recargos ocultos: 91% llega directo al profesional y 9% sostiene la plataforma.</p>
        </div>
        <div class="care-step-box">
            <strong>4. Seguimiento continuo</strong>
            <p class="care-pkg-card__meta">Coordinación directa en las 32 provincias de RD y reportes diarios a la familia.</p>
        </div>
    </div>

</section>
