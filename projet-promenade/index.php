<?php
/**
 * index.php
 * Liste de toutes les promenades, recherche live (JS) + suppression (modal).
 */

require_once __DIR__ . '/includes/config.php';

$promenades = $pdo->query('SELECT * FROM promenades ORDER BY date_promenade DESC')->fetchAll();

$pageTitle = 'Tous les sentiers';
require __DIR__ . '/includes/header.php';
?>

<section class="hero-trail mb-5">
    <div class="hero-content">
        <p class="eyebrow"><i class="bi bi-compass"></i> <?= count($promenades) ?> sentier<?= count($promenades) > 1 ? 's' : '' ?> référencé<?= count($promenades) > 1 ? 's' : '' ?></p>
        <h1>Trouvez votre prochain sentier</h1>
        <p class="hero-sub">Forêts, crêtes, bords de lac ou cirques de montagne : parcourez la carte de vos randonnées et celles de la communauté.</p>

        <div class="trailhead-search">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" id="liveSearch" class="form-control" placeholder="Chercher par nom ou par lieu...">
            </div>
            <select id="filterDifficulte" class="form-select">
                <option value="">Toutes difficultés</option>
                <?php foreach (DIFFICULTES as $niveau): ?>
                    <option value="<?= e($niveau) ?>"><?= e($niveau) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</section>

<?php if (empty($promenades)): ?>

    <div class="empty-state text-center py-5">
        <i class="bi bi-signpost-2 display-3 mb-3"></i>
        <h2>Aucun sentier pour le moment</h2>
        <p class="text-muted">Commencez par ajouter votre première promenade.</p>
        <a href="ajouter.php" class="btn btn-trail mt-2">
            <i class="bi bi-plus-lg"></i> Ajouter une promenade
        </a>
    </div>

<?php else: ?>

    <div class="row g-4" id="cardsGrid">
        <?php foreach ($promenades as $p): ?>
            <?php $slug = difficulteSlug($p['difficulte']); ?>
            <div class="col-sm-6 col-lg-4 trail-card-col"
                 data-nom="<?= e(mb_strtolower($p['nom'])) ?>"
                 data-lieu="<?= e(mb_strtolower($p['lieu'])) ?>"
                 data-difficulte="<?= e($p['difficulte']) ?>">
                <article class="card trail-card h-100">
                    <div class="trail-card-img">
                        <img src="<?= e(photoOrDefault($p['photo_url'])) ?>" alt="<?= e($p['nom']) ?>" loading="lazy"
                             onerror="this.src='<?= e(DEFAULT_PHOTO) ?>'">
                        <span class="blaze blaze-<?= $slug ?>" title="Difficulté : <?= e($p['difficulte']) ?>">
                            <?= e(mb_substr($p['difficulte'], 0, 1)) ?>
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h3 class="trail-card-title">
                            <a href="promenade.php?id=<?= (int) $p['id'] ?>"><?= e($p['nom']) ?></a>
                        </h3>
                        <p class="trail-card-meta">
                            <i class="bi bi-geo-alt"></i> <?= e($p['lieu']) ?>
                            <span class="dot">·</span>
                            <i class="bi bi-calendar3"></i> <?= e((new DateTime($p['date_promenade']))->format('d/m/Y')) ?>
                        </p>

                        <ul class="trail-stats">
                            <li><i class="bi bi-rulers"></i> <?= e(formatDistance((float) $p['distance_km'])) ?></li>
                            <li><i class="bi bi-clock"></i> <?= e(formatDuree((int) $p['duree_minutes'])) ?></li>
                            <?php if (!empty($p['denivele_m'])): ?>
                                <li><i class="bi bi-graph-up-arrow"></i> <?= (int) $p['denivele_m'] ?> m</li>
                            <?php endif; ?>
                        </ul>

                        <p class="trail-card-desc"><?= e(mb_strimwidth($p['description'], 0, 130, '…')) ?></p>

                        <div class="mt-auto d-flex gap-2 pt-2">
                            <a href="promenade.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-trail flex-grow-1">
                                <i class="bi bi-eye"></i> Voir
                            </a>
                            <a href="modifier.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-trail" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Supprimer"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= (int) $p['id'] ?>" data-nom="<?= e($p['nom']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="emptyState" class="empty-state text-center py-5 d-none">
        <i class="bi bi-binoculars display-3 mb-3"></i>
        <h2>Aucun résultat</h2>
        <p class="text-muted">Aucune promenade ne correspond à votre recherche.</p>
    </div>

<?php endif; ?>

<!-- Modal de confirmation de suppression (partagé par toutes les cartes) -->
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
