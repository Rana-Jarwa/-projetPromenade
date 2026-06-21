<?php

/**
 * ============================================================================
 * Fichier  : actions/supprimer.php
 * Rôle     : Traite la suppression d'une promenade (POST uniquement).
 * ============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Session expirée ou requête invalide. Merci de réessayer.');
    header('Location: ../index.php');
    exit;
}

$id = trim($_POST['id'] ?? '');

if ($id === '' || !ctype_digit($id)) {
    setFlash('error', 'Identifiant de promenade invalide.');
    header('Location: ../index.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM promenades WHERE id = :id');
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() > 0) {
        setFlash('success', 'La promenade a bien été supprimée.');
    } else {
        setFlash('error', "Cette promenade n'existe plus.");
    }
} catch (PDOException $e) {
    setFlash('error', 'Une erreur est survenue lors de la suppression.');
}

header('Location: ../index.php');
exit;
