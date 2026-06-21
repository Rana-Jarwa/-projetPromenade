<?php

/**
 * ============================================================================
 * Fichier  : actions/enregistrer.php
 * Rôle     : Traite la soumission du formulaire d'ajout ET de modification
 *            (POST uniquement). Valide côté serveur, puis INSERT ou UPDATE.
 * ============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

// -----------------------------------------------------------------------------
// 1) Méthode HTTP attendue
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// -----------------------------------------------------------------------------
// 2) Protection CSRF
// -----------------------------------------------------------------------------
if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', "Session expirée ou requête invalide. Merci de réessayer.");
    header('Location: ../index.php');
    exit;
}

// -----------------------------------------------------------------------------
// 3) Lecture des champs (valeurs brutes, trim sur les chaînes)
// -----------------------------------------------------------------------------
$id            = trim($_POST['id'] ?? '');
$isEdition     = $id !== '';

$nom           = trim($_POST['nom'] ?? '');
$lieu          = trim($_POST['lieu'] ?? '');
$description   = trim($_POST['description'] ?? '');
$distanceRaw   = trim($_POST['distance_km'] ?? '');
$dureeRaw      = trim($_POST['duree_minutes'] ?? '');
$deniveleRaw   = trim($_POST['denivele_m'] ?? '');
$datePromenade = trim($_POST['date_promenade'] ?? '');
$difficulte    = trim($_POST['difficulte'] ?? '');
$typeParcours  = trim($_POST['type_parcours'] ?? '');
$photoUrl      = trim($_POST['photo_url'] ?? '');

$errors = [];

// -----------------------------------------------------------------------------
// 4) Validation serveur
// -----------------------------------------------------------------------------

// Nom
if ($nom === '' || mb_strlen($nom) < 3 || mb_strlen($nom) > 150) {
    $errors['nom'] = 'Le nom doit contenir entre 3 et 150 caractères.';
}

// Lieu
if ($lieu === '' || mb_strlen($lieu) < 2 || mb_strlen($lieu) > 150) {
    $errors['lieu'] = 'Le lieu doit contenir entre 2 et 150 caractères.';
}

// Description
if ($description === '' || mb_strlen($description) < 10 || mb_strlen($description) > 2000) {
    $errors['description'] = 'La description doit contenir entre 10 et 2000 caractères.';
}

// Distance
$distanceKm = null;
if ($distanceRaw === '' || !is_numeric($distanceRaw)) {
    $errors['distance_km'] = 'Veuillez indiquer une distance valide.';
} else {
    $distanceKm = (float) $distanceRaw;
    if ($distanceKm <= 0 || $distanceKm > 999.9) {
        $errors['distance_km'] = 'La distance doit être comprise entre 0,1 et 999,9 km.';
    }
}

// Durée
$dureeMinutes = null;
if ($dureeRaw === '' || !ctype_digit($dureeRaw)) {
    $errors['duree_minutes'] = 'Veuillez indiquer une durée valide (en minutes).';
} else {
    $dureeMinutes = (int) $dureeRaw;
    if ($dureeMinutes < 1 || $dureeMinutes > 2000) {
        $errors['duree_minutes'] = 'La durée doit être comprise entre 1 et 2000 minutes.';
    }
}

// Dénivelé (optionnel)
$deniveleM = null;
if ($deniveleRaw !== '') {
    if (!ctype_digit($deniveleRaw)) {
        $errors['denivele_m'] = 'Le dénivelé doit être un nombre entier positif.';
    } else {
        $deniveleM = (int) $deniveleRaw;
        if ($deniveleM > 9000) {
            $errors['denivele_m'] = 'Le dénivelé semble trop élevé (max. 9000 m).';
        }
    }
}

// Date
$dateObj = DateTime::createFromFormat('Y-m-d', $datePromenade);
if ($datePromenade === '' || !$dateObj || $dateObj->format('Y-m-d') !== $datePromenade) {
    $errors['date_promenade'] = 'Veuillez indiquer une date valide.';
}

// Difficulté
if (!in_array($difficulte, DIFFICULTES, true)) {
    $errors['difficulte'] = 'Veuillez choisir un niveau de difficulté valide.';
}

// Type de parcours (optionnel)
if ($typeParcours !== '' && !in_array($typeParcours, TYPES_PARCOURS, true)) {
    $errors['type_parcours'] = 'Type de parcours invalide.';
}

// Photo (optionnelle, mais doit être une URL valide si fournie)
if ($photoUrl !== '') {
    if (mb_strlen($photoUrl) > 500 || !filter_var($photoUrl, FILTER_VALIDATE_URL)) {
        $errors['photo_url'] = "L'URL de la photo n'est pas valide.";
    }
}

// Si on est en modification, l'ID doit être un entier valide
if ($isEdition && !ctype_digit($id)) {
    $errors['id'] = 'Identifiant invalide.';
}

// -----------------------------------------------------------------------------
// 5) En cas d'erreur : on repart vers le formulaire avec les valeurs saisies
// -----------------------------------------------------------------------------
if (!empty($errors)) {
    $_SESSION['old_input']   = $_POST;
    $_SESSION['form_errors'] = $errors;
    setFlash('error', 'Veuillez corriger les erreurs indiquées ci-dessous.');

    $redirect = $isEdition ? '../modifier.php?id=' . urlencode($id) : '../ajouter.php';
    header('Location: ' . $redirect);
    exit;
}

// -----------------------------------------------------------------------------
// 6) Enregistrement en base (INSERT ou UPDATE)
// -----------------------------------------------------------------------------
try {
    if ($isEdition) {
        $sql = '
            UPDATE promenades SET
                nom            = :nom,
                description    = :description,
                lieu           = :lieu,
                distance_km    = :distance_km,
                difficulte     = :difficulte,
                duree_minutes  = :duree_minutes,
                denivele_m     = :denivele_m,
                type_parcours  = :type_parcours,
                photo_url      = :photo_url,
                date_promenade = :date_promenade
            WHERE id = :id
        ';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom'            => $nom,
            'description'    => $description,
            'lieu'           => $lieu,
            'distance_km'    => $distanceKm,
            'difficulte'     => $difficulte,
            'duree_minutes'  => $dureeMinutes,
            'denivele_m'     => $deniveleM,
            'type_parcours'  => $typeParcours !== '' ? $typeParcours : null,
            'photo_url'      => $photoUrl !== '' ? $photoUrl : null,
            'date_promenade' => $datePromenade,
            'id'             => $id,
        ]);

        $newId = $id;
        $message = 'La promenade « ' . $nom . ' » a bien été modifiée.';
    } else {
        $sql = '
            INSERT INTO promenades
                (nom, description, lieu, distance_km, difficulte, duree_minutes, denivele_m, type_parcours, photo_url, date_promenade)
            VALUES
                (:nom, :description, :lieu, :distance_km, :difficulte, :duree_minutes, :denivele_m, :type_parcours, :photo_url, :date_promenade)
        ';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom'            => $nom,
            'description'    => $description,
            'lieu'           => $lieu,
            'distance_km'    => $distanceKm,
            'difficulte'     => $difficulte,
            'duree_minutes'  => $dureeMinutes,
            'denivele_m'     => $deniveleM,
            'type_parcours'  => $typeParcours !== '' ? $typeParcours : null,
            'photo_url'      => $photoUrl !== '' ? $photoUrl : null,
            'date_promenade' => $datePromenade,
        ]);

        $newId = $pdo->lastInsertId();
        $message = 'La promenade « ' . $nom . ' » a bien été ajoutée.';
    }

    setFlash('success', $message);
    header('Location: ../promenade.php?id=' . urlencode((string) $newId));
    exit;

} catch (PDOException $e) {
    setFlash('error', "Une erreur est survenue lors de l'enregistrement. Merci de réessayer.");
    $redirect = $isEdition ? '../modifier.php?id=' . urlencode($id) : '../ajouter.php';
    header('Location: ' . $redirect);
    exit;
}
