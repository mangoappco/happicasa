<?php
declare(strict_types=1);
/** @var string|null $backUrl */
/** @var string|null $backLabel */

$backUrl = $backUrl ?? url('viajes');
$backLabel = $backLabel ?? 'Volver a Rutas';
?>
<div class="care-back-bar">
    <a href="<?= e($backUrl) ?>" class="btn btn-secondary btn-auto btn-sm">
        <span class="material-symbols-rounded sm" aria-hidden="true">arrow_back</span>
        <span><?= e($backLabel) ?></span>
    </a>
</div>
