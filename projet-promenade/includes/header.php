<?php
/**
 * includes/header.php
 * En-tête HTML commun : <head>, navbar, ouverture du conteneur principal.
 *
 * Variables attendues (définies par la page appelante avant l'include) :
 *   $pageTitle (string, optionnel) — titre affiché dans l'onglet du navigateur
 */

require_once __DIR__ . '/config.php';

$pageTitle  = $pageTitle ?? APP_NAME;
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>

    <!-- Polices : Fraunces (titres) + Work Sans (texte courant) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Styles personnalisés -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-trail sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-signpost-split-fill"></i>
            <span><?= e(APP_NAME) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Basculer la navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-compass"></i> Sentiers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-trail btn-sm ms-lg-2 <?= $currentPage === 'ajouter.php' ? 'active' : '' ?>" href="ajouter.php">
                        <i class="bi bi-plus-lg"></i> Ajouter une promenade
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    <div class="container py-4">
        <?php require __DIR__ . '/flash.php'; ?>
