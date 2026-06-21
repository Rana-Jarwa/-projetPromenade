<?php
/**
 * modifier.php
 * Formulaire de modification d'une promenade existante.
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

$pageTitle = 'Modifier : ' . $promenade['nom'];
require __DIR__ . '/includes/header.php';
?>

<div class="page-header mb-4">
    <p class="eyebrow"><i class="bi bi-pencil"></i> Modification</p>
    <h1><?= e($promenade['nom']) ?></h1>
    <p class="text-muted">Mettez à jour les informations de cette promenade.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <?php require __DIR__ . '/includes/form_promenade.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
