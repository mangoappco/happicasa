<?php
/**
 * Partial Reutilizable: Lista de Reseñas y Opiniones Recibidas
 * Espera $reviews (array)
 */
?>
<section class="reviews-section">
    <div class="flex-between mb-14">
        <h3 class="section-heading mb-0">
            <span class="material-symbols-rounded filled sm icon-gold">star</span>
            <span>Opiniones y Reseñas (<?= count($reviews ?? []) ?>)</span>
        </h3>
    </div>

    <?php if (empty($reviews)): ?>
        <div class="form-text mb-0">
            Aún no hay reseñas escritas registradas. Las opiniones aparecerán aquí cuando se completen y califiquen trueques.
        </div>
    <?php else: ?>
        <div class="reviews-list">
            <?php foreach ($reviews as $rev): ?>
                <article class="review-row">
                    <div class="flex-between flex-wrap gap-sm mb-6">
                        <div class="flex-center gap-sm">
                            <img src="<?= avatar_url($rev['calificador_avatar']) ?>"
                                 alt="<?= e($rev['calificador_nombre']) ?>"
                                 class="avatar avatar-xs"
                                 data-fallback="avatar">
                            <strong class="product-author-name"><?= e($rev['calificador_nombre']) ?></strong>
                        </div>
                        <div class="flex-center gap-xs">
                            <span class="badge badge-gold">
                                <span class="material-symbols-rounded filled sm">star</span>
                                <span><?= (int)$rev['puntuacion'] ?>/5</span>
                            </span>
                            <span class="form-text mb-0">
                                <?= date('d/m/Y', strtotime($rev['creado_en'])) ?>
                            </span>
                        </div>
                    </div>

                    <?php if (!empty($rev['comentario'])): ?>
                        <p class="review-comment-text"><?= e($rev['comentario']) ?></p>
                    <?php else: ?>
                        <p class="form-text mb-0">Calificación registrada sin comentario adicional.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
