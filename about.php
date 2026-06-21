<?php
// about.php

// ======================================================================
// Page simple "À propos" pour présenter le projet et le développeur
// ======================================================================
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>À propos - Promenons-nous</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css"
          integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS"
          crossorigin="anonymous">

    <!-- Styles du projet -->
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body class="page-background">

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="dashboard.php">
        <i class="fas fa-hiking"></i> Promenons-nous
    </a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">Accueil</a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="about.php">À propos</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <h1 class="mb-4">À propos du projet</h1>

    <p>
        Ce site web est une application de démonstration permettant de gérer des promenades
        (balades, randonnées) : création, consultation, et suppression d'itinéraires.
    </p>

    <p>
        L'objectif du projet est de montrer des compétences en développement PHP avec PDO,
        en intégration HTML/CSS/Bootstrap, ainsi qu'en conception de base de données MySQL.
    </p>

    <h2 class="mt-4 mb-3">À propos du développeur</h2>
    <p>
        Développeur web basé à Genève, intéressé par les applications PHP,
        les systèmes d'information et les bases de données. Ce projet fait partie
        d'un portfolio technique destiné au marché suisse.
    </p>

    <p class="mt-4 text-muted">
        N'hésitez pas à me contacter pour toute opportunité ou collaboration.
    </p>
</div>

<!-- JS Bootstrap (optionnel si déjà inclus ailleurs) -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
</body>
</html>