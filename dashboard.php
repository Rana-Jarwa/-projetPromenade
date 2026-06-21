<?php
// dashboard.php

// ======================================================================
// Inclusion de la classe de connexion et récupération des promenades
// ======================================================================

require_once 'classes/connexion.php'; // adapter le chemin si nécessaire

$connexion   = new Connexion();
$promenades = $connexion->getAllPromenades();

// Gestion d'un éventuel message de retour (suppression, etc.)
$message = null;
$type    = null;

if (isset($_GET['deleted'])) {
    // deleted=1 : suppression OK, deleted=0 : échec
    if ($_GET['deleted'] === '1') {
        $message = "La promenade a été supprimée avec succès.";
        $type    = "success";
    } else {
        $message = "Une erreur est survenue lors de la suppression de la promenade.";
        $type    = "danger";
    }
}

if (isset($_GET['created']) && $_GET['created'] === '1') {
    // Utiliser ce paramètre après l'insertion dans process_promenade.php
    $message = "La nouvelle promenade a été ajoutée avec succès.";
    $type    = "success";
}

if (isset($_GET['updated']) && $_GET['updated'] === '1') {
    // Utiliser ce paramètre après la mise à jour dans process_edit_promenade.php
    $message = "La promenade a été mise à jour avec succès.";
    $type    = "success";
}
?>
<!doctype html>
<html lang="fr">
<head>
    <!-- ================================================================== -->
    <!-- Meta et titre de la page                                           -->
    <!-- ================================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord - Promenons-nous</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css"
          integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS"
          crossorigin="anonymous">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet"
          href="https://use.fontawesome.com/releases/v5.7.0/css/all.css"
          integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9Soqd12jhcuA56Ebc1zFSJ"
          crossorigin="anonymous">

    <!-- Feuille de style existante du projet -->
    <link rel="stylesheet" type="text/css" href="styles.css">

    <style>
        /* ===================================================================
           Styles spécifiques au tableau de bord (complément de styles.css)
           =================================================================== */
        body {
            font-family: Arial, sans-serif;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .dashboard-header {
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }

        .card-promenade {
            margin-bottom: 1.5rem;
        }

        .card-promenade img {
            max-height: 180px;
            object-fit: cover;
        }

        .badge-lieu {
            font-size: 0.85rem;
        }

        .footer-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 2rem;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>
<body class="page-background">
<!-- ===================================================================== -->
<!-- Barre de navigation principale                                        -->
<!-- ===================================================================== -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <!-- Titre du site -->
    <a class="navbar-brand" href="dashboard.php">
        <i class="fas fa-hiking"></i> Promenons-nous
    </a>

    <!-- Bouton burger pour mobile -->
    <button class="navbar-toggler" type="button" data-toggle="collapse"
            data-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false"
            aria-label="Afficher la navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens de la barre de navigation -->
    <div class="collapse navbar-collapse" id="navbarMain">
        <ul class="navbar-nav mr-auto">
            <!-- Lien d'accueil -->
            <li class="nav-item active">
                <a class="nav-link" href="dashboard.php">
                    Accueil
                </a>
            </li>
            <!-- Exemple de lien vers une éventuelle page À propos -->
            <li class="nav-item">
                <a class="nav-link" href="about.php">
                    À propos
                </a>
            </li>
        </ul>

        <!-- Bouton pour ajouter une promenade (aligné à droite) -->
        <a href="nouvelle-promenade.php" class="btn btn-success my-2 my-sm-0">
            <i class="fas fa-plus"></i> Nouvelle promenade
        </a>
    </div>
</nav>

<div class="container">
    <!-- =============================================================== -->
    <!-- Titre principal et message flash                               -->
    <!-- =============================================================== -->
    <div class="dashboard-header">
        <h1 class="mt-4 mb-2">Tableau de bord des promenades</h1>
        <p class="text-muted">
            Consultez, ajoutez, modifiez ou supprimez vos promenades en un coup d'œil.
        </p>
    </div>

    <?php if ($message !== null): ?>
        <!-- Message de retour (succès / erreur) -->
        <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- =============================================================== -->
    <!-- Liste des promenades sous forme de cartes                       -->
    <!-- =============================================================== -->
    <?php if (empty($promenades)): ?>
        <!-- Cas où aucune promenade n'est présente dans la base -->
        <div class="alert alert-info mt-4">
            Aucune promenade n'est encore enregistrée.
            Utilisez le bouton <strong>“Nouvelle promenade”</strong> pour en créer une.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($promenades as $promenade): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-promenade shadow-sm">
                        <!-- Image de la promenade si disponible -->
                        <?php if ($promenade->getPhoto()): ?>
                            <img class="card-img-top image-promenade"
                                 src="<?= htmlspecialchars($promenade->getPhoto()) ?>"
                                 alt="Photo de la promenade">
                        <?php else: ?>
                            <!-- Image de remplacement si aucune photo -->
                            <img class="card-img-top image-promenade"
                                 src="https://via.placeholder.com/600x180?text=Promenade"
                                 alt="Photo non disponible">
                        <?php endif; ?>

                        <div class="card-body">
                            <!-- Titre de la promenade -->
                            <h5 class="card-title">
                                <?= htmlspecialchars($promenade->getTitre()) ?>
                            </h5>

                            <!-- Localisation (ville, pays) sous forme de badge -->
                            <p class="badge badge-lieu badge-success">
                                <?= htmlspecialchars($promenade->getVille()) ?>
                                (<?= htmlspecialchars($promenade->getZipCode()) ?>),
                                <?= htmlspecialchars($promenade->getPays()) ?>
                            </p>

                            <!-- Auteur -->
                            <p class="card-text">
                                <small class="text-muted">
                                    Proposé par
                                    <strong><?= htmlspecialchars($promenade->getAuteur()) ?></strong>
                                </small>
                            </p>

                            <!-- Boutons d'action : voir, modifier, supprimer -->
                            <div class="d-flex justify-content-between mt-3">
                                <!-- Détails de la promenade -->
                                <a href="promenade.php?id=<?= (int)$promenade->getId() ?>"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> Voir
                                </a>

                                <!-- Lien vers la future page d'édition -->
                                <a href="edit-promenade.php?id=<?= (int)$promenade->getId() ?>"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>

                                <!-- Formulaire de suppression avec confirmation JS -->
                                <form action="delete_promenade.php" method="post"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette promenade ?');">
                                    <input type="hidden" name="id"
                                           value="<?= (int)$promenade->getId() ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div><!-- /.card-body -->
                    </div><!-- /.card -->
                </div><!-- /.col -->
            <?php endforeach; ?>
        </div><!-- /.row -->
    <?php endif; ?>

    <!-- =============================================================== -->
    <!-- Pied de page léger                                              -->
    <!-- =============================================================== -->
    <div class="footer-text">
        Promenons-nous &copy; <?= date('Y') ?> – Projet d'exemple de gestion de promenades.
    </div>
</div><!-- /.container -->

<!-- ===================================================================== -->
<!-- Scripts JS : jQuery, Popper et Bootstrap                             -->
<!-- ===================================================================== -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
        crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"
        integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJyoi7FRNXMRBu5WHdZYu1hA6ZOblgut"
        crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"
        integrity="sha384-B0UglyRjN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6UmkkaduKaBhlAXv9k"
        crossorigin="anonymous"></script>
</body>
</html>