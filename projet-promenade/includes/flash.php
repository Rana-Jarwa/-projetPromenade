<?php
/**
 * includes/flash.php
 * Affiche les messages flash stockés en session (succès / erreur / info)
 * puis les efface pour qu'ils ne réapparaissent pas au prochain chargement.
 */

$__flashes = pullSession('flash');
?>
<?php if (!empty($__flashes)): ?>
    <div class="flash-stack mb-4">
        <?php foreach ($__flashes as $__flash): ?>
            <?php
            $__class = match ($__flash['type']) {
                'success' => 'alert-success',
                'error'   => 'alert-danger',
                default   => 'alert-info',
            };
            $__icon = match ($__flash['type']) {
                'success' => 'bi-check-circle-fill',
                'error'   => 'bi-exclamation-triangle-fill',
                default   => 'bi-info-circle-fill',
            };
            ?>
            <div class="alert <?= $__class ?> d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                <i class="bi <?= $__icon ?>"></i>
                <span><?= e($__flash['message']) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
