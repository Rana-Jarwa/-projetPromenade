<?php
require "classes/connexion.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$connexion = new Connexion();
$promenade = $connexion->getPromenadeById($id);

if (!$promenade) {
    http_response_code(404);
    echo "Promenade introuvable.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($promenade->getTitre()) ?> — Site Promenade</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        h1 { color: #2c5530; }
        .meta { color: #666; }
        .description { white-space: pre-wrap; line-height: 1.5; }
        img { max-width: 100%; border-radius: 8px; }
    </style>
</head>
<body>
    <p><a href="index.php">&larr; Retour à la liste</a></p>

    <h1><?= htmlspecialchars($promenade->getTitre()) ?></h1>
    <p class="meta">
        <?= htmlspecialchars($promenade->getVille()) ?>
        (<?= htmlspecialchars($promenade->getZipCode()) ?>),
        <?= htmlspecialchars($promenade->getPays()) ?>
        — par <?= htmlspecialchars($promenade->getAuteur()) ?>
    </p>

    <?php if ($promenade->getPhoto()): ?>
        <p><img src="<?= htmlspecialchars($promenade->getPhoto()) ?>" alt="Photo de la promenade"></p>
    <?php endif; ?>

    <p><strong>Départ :</strong> <?= htmlspecialchars($promenade->getDepart()) ?></p>
    <p><strong>Arrivée :</strong> <?= htmlspecialchars($promenade->getArrivee()) ?></p>

    <div class="description"><?= htmlspecialchars($promenade->getDescription()) ?></div>
</body>
</html>
