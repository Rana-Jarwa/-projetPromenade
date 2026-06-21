-- ============================================================================
-- Fichier   : database.sql
-- Projet    : Site Promenade — gestion de sentiers de randonnée
-- Rôle      : Création de la base de données et de la table promenades
-- ============================================================================
-- À exécuter une seule fois (phpMyAdmin, ligne de commande mysql, etc.)
--   mysql -u root -p < database.sql
-- ============================================================================

CREATE DATABASE IF NOT EXISTS site_promenade
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE site_promenade;

DROP TABLE IF EXISTS promenades;

CREATE TABLE promenades (
    id              INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    nom             VARCHAR(150)        NOT NULL,
    description     TEXT                NOT NULL,
    lieu            VARCHAR(150)        NOT NULL,
    distance_km     DECIMAL(5,2)        NOT NULL,
    difficulte      ENUM('Facile','Modérée','Difficile','Expert')
                                         NOT NULL DEFAULT 'Facile',
    duree_minutes   SMALLINT UNSIGNED   NOT NULL,
    denivele_m      SMALLINT UNSIGNED   NULL,
    type_parcours   ENUM('Boucle','Aller simple','Aller-retour') NULL,
    photo_url       VARCHAR(500)        NULL,
    date_promenade  DATE                NOT NULL,
    created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP
                                         ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_nom (nom),
    INDEX idx_lieu (lieu),
    INDEX idx_difficulte (difficulte),
    INDEX idx_date (date_promenade)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Quelques randonnées de démonstration (facultatif — à supprimer en prod)
-- ----------------------------------------------------------------------------
INSERT INTO promenades
    (nom, description, lieu, distance_km, difficulte, duree_minutes, denivele_m, type_parcours, photo_url, date_promenade)
VALUES
(
    'Sentier des Crêtes du Salève',
    'Une montée régulière à travers la forêt jusqu\'à la table d\'orientation, avec une vue imprenable sur le lac Léman et le Mont-Blanc par temps clair. Idéal pour une demi-journée en famille.',
    'Salève, Haute-Savoie',
    9.50, 'Modérée', 180, 480, 'Boucle',
    'https://images.unsplash.com/photo-1551632811-561732d1e306?w=900&q=80',
    '2026-07-12'
),
(
    'Balade des Bords du Lac',
    'Un parcours plat et ombragé le long de la rive, parfait pour une sortie tranquille en fin de journée, poussette ou vélo bienvenus.',
    'Lausanne, Vaud',
    4.20, 'Facile', 60, 20, 'Aller-retour',
    'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=900&q=80',
    '2026-06-28'
),
(
    'Traversée du Cirque de Gavarnie',
    'Randonnée d\'altitude exigeante menant au pied de la grande cascade, avec passages rocailleux et dénivelé soutenu. Bonnes chaussures et eau en quantité recommandées.',
    'Gavarnie, Hautes-Pyrénées',
    17.80, 'Difficile', 360, 1150, 'Aller simple',
    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900&q=80',
    '2026-08-03'
);
