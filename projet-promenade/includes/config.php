<?php

/**
 * ============================================================================
 * Fichier  : includes/config.php
 * Projet   : Site Promenade
 * Rôle     : Configuration globale, connexion PDO et fonctions utilitaires
 *            partagées par toutes les pages du site.
 * ============================================================================
 */

// -----------------------------------------------------------------------------
// Paramètres de connexion à la base de données
// -----------------------------------------------------------------------------
// ⚠️ Adaptez ces valeurs à votre environnement (WAMP/MAMP/serveur de prod).

define('DB_HOST', 'localhost');
define('DB_NAME', 'SitePromenade');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// -----------------------------------------------------------------------------
// Paramètres généraux de l'application
// -----------------------------------------------------------------------------

define('APP_NAME', 'Sentiers & Co.');

// Image utilisée quand aucune photo (ou une URL invalide) n'est fournie
define('DEFAULT_PHOTO', 'https://images.unsplash.com/photo-1551632811-561732d1e306?w=900&q=80');

// Valeurs autorisées pour les listes déroulantes (et la validation serveur)
const DIFFICULTES = ['Facile', 'Modérée', 'Difficile', 'Expert'];
const TYPES_PARCOURS = ['Boucle', 'Aller simple', 'Aller-retour'];

// -----------------------------------------------------------------------------
// Session (nécessaire pour les messages flash et le repeuplement des formulaires)
// -----------------------------------------------------------------------------

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -----------------------------------------------------------------------------
// Connexion PDO
// -----------------------------------------------------------------------------

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

// =============================================================================
// Fonctions utilitaires
// =============================================================================

/**
 * Échappe une chaîne pour un affichage HTML sûr (raccourci de htmlspecialchars).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Enregistre un message flash en session, affiché une seule fois
 * (voir includes/flash.php) puis effacé automatiquement.
 *
 * @param string $type    'success' | 'error' | 'info'
 * @param string $message Texte du message
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Convertit une durée en minutes vers un format lisible "2 h 30".
 */
function formatDuree(int $minutes): string
{
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;

    if ($h === 0) {
        return $m . ' min';
    }
    if ($m === 0) {
        return $h . ' h';
    }
    return $h . ' h ' . str_pad((string) $m, 2, '0', STR_PAD_LEFT);
}

/**
 * Formate une distance en kilomètres avec virgule décimale (notation française).
 */
function formatDistance(float $km): string
{
    return number_format($km, 1, ',', ' ') . ' km';
}

/**
 * Transforme un libellé de difficulté ("Modérée") en slug ASCII utilisable
 * comme classe CSS ("moderee"), pour éviter les accents dans les sélecteurs.
 */
function difficulteSlug(string $difficulte): string
{
    $map = [
        'Facile'    => 'facile',
        'Modérée'   => 'moderee',
        'Difficile' => 'difficile',
        'Expert'    => 'expert',
    ];

    return $map[$difficulte] ?? 'facile';
}

/**
 * Retourne l'URL de photo à afficher : celle fournie si elle est valide,
 * sinon une image de remplacement par défaut.
 */
function photoOrDefault(?string $url): string
{
    if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL)) {
        return $url;
    }

    return DEFAULT_PHOTO;
}

/**
 * Récupère puis vide une valeur de session (utilisé pour old_input / form_errors
 * après une redirection suite à une erreur de validation).
 */
function pullSession(string $key)
{
    $value = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);

    return $value;
}

/**
 * Génère (si besoin) puis retourne le jeton CSRF de la session courante.
 * À inclure dans un champ caché de chaque formulaire POST.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Vérifie qu'un jeton soumis correspond au jeton CSRF de la session.
 */
function verifyCsrf(?string $token): bool
{
    return !empty($_SESSION['csrf_token']) && !empty($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}
