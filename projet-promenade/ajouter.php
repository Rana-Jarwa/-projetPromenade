<?php
/**
 * ajouter.php
 * Formulaire d'ajout d'une nouvelle promenade.
 */

require_once __DIR__ . '/includes/config.php';

$promenade = null; // mode création : pas de données existantes

$pageTitle = 'Ajouter une promenade';
require __DIR__ . '/includes/header.php';
?>

<div class="page-header mb-4">
    <p class="eyebrow"><i class="bi bi-plus-lg"></i> Nouvelle entrée</p>
    <h1>Ajouter une promenade</h1>
    <p class="text-muted">Partagez un sentier avec la communauté en quelques détails.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <?php require __DIR__ . '/includes/form_promenade.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
