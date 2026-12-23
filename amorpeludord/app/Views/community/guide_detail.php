<?php
declare(strict_types=1);
/** @var array $guide */

$backUrl = url('cuidados');
$backLabel = 'Volver a guías';
require APP_PATH . '/Views/partials/_back_button.php';
?>
<article class="ap-guide-article ap-surface">
    <span class="ap-org-type"><?= e(ucfirst(str_replace('_', ' ', (string)$guide['tema']))) ?></span>
    <h1 class="ap-hero__title"><?= e($guide['titulo']) ?></h1>
    <p class="ap-hero__subtitle">Por <?= e($guide['autor_nombre']) ?> · Especie: <?= e(ucfirst((string)$guide['especie'])) ?></p>

    <hr>

    <div class="ap-guide-body">
        <?= nl2br(e($guide['contenido'])) ?>
    </div>
</article>
