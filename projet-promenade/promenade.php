<?php
/**
 * promenade.php
 * Page de détail d'une promenade.
 */

require_once __DIR__ . '/includes/config.php';

$id = $_GET['id'] ?? '';

if ($id === '' || !ctype_digit((string) $id)) {
    setFlash('error', 'Identifiant de promenade invalide.');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM promenades WHERE id = :id');
$stmt->execute(['id' => $id]);
$promenade = $stmt->fetch();

if (!$promenade) {
    setFlash('error', "Cette promenade n'existe pas ou a déjà été supprimée.");
    header('Location: index.php');
    exit;
}

$slug = difficulteSlug($promenade['difficulte']);

$pageTitle = $promenade['nom'];
require __DIR__ . '/includes/header.php';
?>

<a href="index.php" class="back-link mb-3 d-inline-block">
    <i class="bi bi-arrow-left"></i> Retour à la liste
</a>

<article class="promenade-detail">
    <div class="promenade-detail-img">
        <img src="<?= e(photoOrDefault($promenade['photo_url'])) ?>" alt="<?= e($promenade['nom']) ?>"
             onerror="this.src='<?= e(DEFAULT_PHOTO) ?>'">
        <span class="blaze blaze-lg blaze-<?= $slug ?>" title="Difficulté : <?= e($promenade['difficulte']) ?>">
            <?= e(mb_substr($promenade['difficulte'], 0, 1)) ?>
        </span>
    </div>

    <div class="promenade-detail-body">
        <p class="eyebrow">
            <i class="bi bi-geo-alt"></i> <?= e($promenade['lieu']) ?>
            <span class="dot">·</span>
            <i class="bi bi-calendar3"></i> <?= e((new DateTime($promenade['date_promenade']))->format('d/m/Y')) ?>
        </p>
        <h1><?= e($promenade['nom']) ?></h1>

        <div class="badge-row">
            <span class="badge badge-difficulte badge-<?= $slug ?>"><?= e($promenade['difficulte']) ?></span>
            <?php if (!empty($promenade['type_parcours'])): ?>
                <span class="badge badge-type"><i class="bi bi-signpost-split"></i> <?= e($promenade['type_parcours']) ?></span>
            <?php endif; ?>
        </div>

        <ul class="trail-stats trail-stats-lg">
            <li><i class="bi bi-rulers"></i> <strong><?= e(formatDistance((float) $promenade['distance_km'])) ?></strong><span>Distance</span></li>
            <li><i class="bi bi-clock"></i> <strong><?= e(formatDuree((int) $promenade['duree_minutes'])) ?></strong><span>Durée</span></li>
            <?php if (!empty($promenade['denivele_m'])): ?>
                <li><i class="bi bi-graph-up-arrow"></i> <strong><?= (int) $promenade['denivele_m'] ?> m</strong><span>Dénivelé</span></li>
            <?php endif; ?>
        </ul>

        <h2 class="h5 mt-4">Description</h2>
        <p class="promenade-description"><?= nl2br(e($promenade['description'])) ?></p>

        <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
            <a href="modifier.php?id=<?= (int) $promenade['id'] ?>" class="btn btn-trail">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            <button type="button" class="btn btn-outline-danger btn-delete"
                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-id="<?= (int) $promenade['id'] ?>" data-nom="<?= e($promenade['nom']) ?>">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        </div>
    </div>
</article>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="actions/supprimer.php" id="deleteForm">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger"></i> Supprimer la promenade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p id="deleteModalText">Voulez-vous vraiment supprimer cette promenade ?</p>
                    <p class="text-muted small mb-0">Cette action est irréversible.</p>
                    <input type="hidden" name="id" id="deleteId" value="">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-trail" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
