# Promenons-nous – Gestion de promenades en PHP

Application web permettant de gérer des promenades (balades, randonnées) :
création, consultation et suppression d'itinéraires, avec une interface
moderne basée sur Bootstrap.

## Fonctionnalités

- Tableau de bord listant toutes les promenades (dashboard.php)
- Détail d'une promenade avec description, lieu et photo (promenade.php)
- Ajout d'une nouvelle promenade via un formulaire complet (nouvelle-promenade.php)
- Suppression de promenades avec confirmation
- Architecture orientée objet (classes `Promenade` et `Connexion`)
- Tests PHPUnit pour la couche d'accès aux données

## Technologies utilisées

- PHP (PDO, programmation orientée objet)
- MySQL
- HTML5, CSS3
- Bootstrap 4
- PHPUnit

## Installation

1. Cloner le dépôt :

   ```bash
   git clone https://github.com/TON-LOGIN/projet-promenade.git
   cd projet-promenade
   ```

2. Créer la base de données MySQL avec le script :

   - Importer `sql/script.sql` dans votre serveur MySQL.
   - Adapter les identifiants dans `classes/connexion.php` si nécessaire.

3. Placer le projet dans votre serveur local (XAMPP, WAMP, etc.) :

   - Exemple avec XAMPP : `C:\xampp\htdocs\projet-promenade`

4. Accéder à l'application :

   - Ouvrir `http://localhost/projet-promenade/dashboard.php` dans le navigateur.

## Pistes d'amélioration

- Ajout de l'édition des promenades (update)
- Ajout d'un système de commentaires par promenade
- Authentification des utilisateurs (login, rôles)
- Migration vers un framework moderne (Laravel, Symfony)

## Auteur

Développeur web basé à Genève, intéressé par les systèmes d'information,
les bases de données et les applications PHP.
