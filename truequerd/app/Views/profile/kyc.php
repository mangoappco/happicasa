<div class="form-card-container">
    <div class="card card-padded">
        <h1 class="card-title">
            <span class="material-symbols-rounded filled icon-gold">verified</span>
            <span>Verificación de Identidad (Cédula RD - Nivel 2)</span>
        </h1>

        <div class="deal-summary-card mb-20">
            <strong class="product-author-name icon-primary mb-4">
                <span class="material-symbols-rounded filled sm">shield</span>
                <span>Confianza y Seguridad en la Comunidad</span>
            </strong>
            <ul class="form-text mb-0">
                <li>&bull; Obtén la insignia oficial de <strong>Usuario Verificado con Cédula</strong>.</li>
                <li>&bull; Habilita propuestas de trueque de mayor valor referencial.</li>
                <li>&bull; Tus datos se procesan de forma privada y encriptada bajo estándares de protección de identidad.</li>
            </ul>
        </div>

        <?php if ($user['kyc_estado'] === 'aprobado'): ?>
            <div class="alert alert-success mb-20">
                <span class="material-symbols-rounded filled icon-success">verified</span>
                <div>
                    <strong>Identidad Verificada:</strong> Tu cuenta cuenta con Nivel 2 activo y Cédula Dominicana validada.
                </div>
            </div>
        <?php elseif ($user['kyc_estado'] === 'pendiente_revision'): ?>
            <div class="alert alert-info mb-20">
                <span class="material-symbols-rounded filled icon-info">hourglass_top</span>
                <div>
                    <strong>Cédula en revisión:</strong> Has enviado tu documento. El equipo administrativo revisará las fotos en breve.
                </div>
            </div>
        <?php elseif ($user['kyc_estado'] === 'rechazado'): ?>
            <div class="alert alert-error mb-20">
                <span class="material-symbols-rounded filled icon-error">warning</span>
                <div>
                    <strong>Verificación rechazada:</strong> <?= e($user['kyc_motivo_rechazo'] ?? 'Fotos poco legibles o borrosas.') ?>. Por favor vuelve a subir fotos nítidas.
                </div>
            </div>
        <?php endif; ?>

        <?php if ($user['kyc_estado'] !== 'aprobado'): ?>
            <form action="<?= url('perfil/kyc') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="cedula_numero" class="form-label">Número de Cédula de Identidad (*)</label>
                    <input type="text" 
                           id="cedula_numero" 
                           name="cedula_numero" 
                           class="form-control" 
                           value="<?= e($user['cedula_numero'] ?? '') ?>" 
                           placeholder="001-0000000-0" 
                           maxlength="13" 
                           required>
                    <div class="form-text">Ingresa los 11 dígitos de tu cédula física dominicana.</div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="cedula_foto_frontal" class="form-label">Documento Frontal (Foto o PDF) (*)</label>
                        <div class="tr-file-picker" data-file-picker="1">
                            <input type="file"
                                   id="cedula_foto_frontal"
                                   name="cedula_foto_frontal"
                                   class="tr-file-input-hidden"
                                   accept="image/jpeg,image/png,image/webp,application/pdf"
                                   required>
                            <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">
                                <span class="material-symbols-rounded sm">upload_file</span>
                                <span>Seleccionar archivo</span>
                            </button>
                            <span class="tr-file-name">Ningún archivo seleccionado</span>
                        </div>
                        <div class="form-text">Debe verse claramente tu foto, nombres y número.</div>
                    </div>

                    <div class="form-group">
                        <label for="cedula_foto_reverso" class="form-label">Documento Reverso (Foto o PDF) (*)</label>
                        <div class="tr-file-picker" data-file-picker="1">
                            <input type="file"
                                   id="cedula_foto_reverso"
                                   name="cedula_foto_reverso"
                                   class="tr-file-input-hidden"
                                   accept="image/jpeg,image/png,image/webp,application/pdf"
                                   required>
                            <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">
                                <span class="material-symbols-rounded sm">upload_file</span>
                                <span>Seleccionar archivo</span>
                            </button>
                            <span class="tr-file-name">Ningún archivo seleccionado</span>
                        </div>
                        <div class="form-text">Debe mostrarse el código de barras y firma.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="titulo_especialidad" class="form-label">Nombre del Título, Diploma o Especialidad (Opcional)</label>
                    <input type="text" id="titulo_especialidad" name="titulo_especialidad" class="form-control" value="<?= e($user['titulo_especialidad'] ?? '') ?>" placeholder="Ej: Técnico en Refrigeración, Contabilidad, Enfermería...">
                </div>

                <div class="form-group">
                    <label for="credencial_archivo" class="form-label">Título, Diploma o Certificado (Foto o PDF — Opcional)</label>
                    <div class="tr-file-picker" data-file-picker="1">
                        <input type="file"
                               id="credencial_archivo"
                               name="credencial_archivo"
                               class="tr-file-input-hidden"
                               accept="image/jpeg,image/png,image/webp,application/pdf">
                        <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">
                            <span class="material-symbols-rounded sm">upload_file</span>
                            <span>Seleccionar archivo</span>
                        </button>
                        <span class="tr-file-name">Ningún archivo seleccionado</span>
                    </div>
                    <div class="form-text">Se almacena en carpeta privada protegida para revisión administrativa.</div>
                </div>

                <div class="form-action-buttons">
                    <button type="submit" class="btn btn-primary form-action-btn-primary">
                        <span class="material-symbols-rounded sm">upload_file</span>
                        <span>Enviar Cédula para Verificación</span>
                    </button>
                    <a href="<?= url('perfil') ?>" class="btn btn-outline form-action-btn-secondary">
                        <span>Volver</span>
                    </a>
                </div>
            </form>
        <?php else: ?>
            <div class="flex-center mt-20">
                <a href="<?= url('perfil') ?>" class="btn btn-secondary btn-auto">
                    <span class="material-symbols-rounded sm">arrow_back</span>
                    <span>Volver a mi perfil</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
