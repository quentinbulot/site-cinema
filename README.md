# Site cinéma

Site d'un cinéma relié à une base de données MySQL : catalogue des films, réalisateurs, genres, salles et horaires des séances, avec un espace connecté pour gérer les données.

Projet de BUT MMI (1re année), conçu et codé seul.

## Fonctionnalités
- **Affichage** : films, détail d'un film, genres, réalisateurs, salles, horaires des projections.
- **Connexion par session** avec deux rôles : administrateur (insertion et modification) et visiteur (consultation).
- **Insertion / modification** des films, salles et projections, avec requêtes préparées PDO.

## Technologies
PHP 8 (PDO), MySQL, HTML/CSS, JavaScript.

## Lancer en local
1. Créer une base MySQL et y importer `base.sql` (tables `Film`, `Genre`, `Realisateur`, `Salle`, `Projection`, `Utilisateur` + données de démo).
2. Copier `config.exemple.php` en `config.php` et y mettre les identifiants de la base.
3. Servir le dossier avec PHP, par exemple `php -S localhost:8000`, puis ouvrir `http://localhost:8000`.

## Comptes de démo (fictifs)
- Administrateur : `admin_jean` / `motdepasseSécurisé1!`
- Visiteur : `alice_cine` / `azerty123`

## Limites et améliorations
- Les mots de passe des utilisateurs sont stockés en clair : à remplacer par `password_hash()` / `password_verify()`.
- Le rôle administrateur est lié au login `admin_jean` dans le code : à remplacer par une colonne `role` dans `Utilisateur`.
- La suppression d'un film encore programmé échoue (contrainte de clé étrangère avec `Projection`) : à gérer par une suppression en cascade ou un message clair.

Auteur : Quentin Bulot ([portfolio](https://quentinbulot.github.io))
