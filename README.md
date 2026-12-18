# Technologie Web – L3 GL

Les supports du cours de Mme Ndacke GUEYE : présentations, guides et code des travaux pratiques.

## Récupérer les fichiers

- Pour tout télécharger : bouton vert **Code**, puis **Download ZIP**.
- Pour un seul fichier : cliquer dessus, puis sur le bouton de téléchargement en haut à droite.

## Le projet du semestre

[Présentation du projet MiniCampus (PDF)](projet/MINICAMPUS_description_du_projet.pdf) : les objectifs, les règles de gestion, les tables, les fonctionnalités et les étapes.

## La base de données

Le fichier [base_de_donnees/minicampus.sql](base_de_donnees/minicampus.sql) crée la base `minicampus` et la table `etudiant` (`idEtudiant`, `prenomEtudiant`, `nomEtudiant`, `emailEtudiant`, `matricule`, `classe`) avec 4 étudiants. Dans phpMyAdmin, onglet **SQL** : coller son contenu, puis **Exécuter**.

## Bootstrap

Le dossier [bootstrap](bootstrap) contient Bootstrap 5.3.3, utilisable sans Internet. Le copier à côté de `index.php`, puis :

- dans `<head>` : `<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">`
- avant `</body>` : `<script src="bootstrap/js/bootstrap.bundle.min.js"></script>`

## Les séances

| Séance | Contenu | Fichiers |
|---|---|---|
| 1 | Le backend, PHP, la POO, les API REST, les installations | [Présentation](seance-01/SEANCE_01_notions_php_poo_backend_installations.pdf) · [exemples](seance-01/exemples) |
| 2 | MiniCampus : modélisation, CRUD en PHP, premiers pas avec Laravel | [Présentation](seance-02/SEANCE_02_minicampus_php_laravel.pdf) · [TP](seance-02/TP_SEANCE_02_minicampus_php_laravel.pdf) · [code, version simple](seance-02/minicampus1) |
| 3 | MiniCampus avec des classes : MVC et PDO | [Guide](seance-03/GUIDE_L3_GL_minicampus3.pdf) · [kit de départ](seance-03/kit_depart) · [code](seance-03/minicampus3) |
| 4 | Laravel : installation, premier projet et MiniCampus | [Présentation](seance-04/SEANCE_04_laravel_installation_premier_projet.pdf) |

## MiniCampus avec Laravel

Le dossier [minicampus](minicampus) contient le projet Laravel des séances 4 et 5 : la liste, l’ajout (matricule généré automatiquement), la modification et la suppression des étudiants, avec des vues PHP et Bootstrap.

1. Copier le dossier `minicampus` dans `C:\xampp\htdocs\`.
2. Dans un terminal ouvert dans ce dossier : `composer install`
3. Copier `.env.example` en `.env`, puis : `php artisan key:generate`
4. Dans `.env`, remplacer `DB_CONNECTION=sqlite` par les lignes `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=minicampus`, `DB_USERNAME=root`, `DB_PASSWORD=`
5. Créer la base avec [base_de_donnees/minicampus.sql](base_de_donnees/minicampus.sql).
6. Lancer `php artisan serve`, puis ouvrir `http://127.0.0.1:8000/etudiants`.

## Lancer MiniCampus

1. Copier le dossier du projet (par exemple `minicampus3`) dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL dans XAMPP.
3. Dans phpMyAdmin, onglet **SQL** : exécuter le contenu de `minicampus.sql`.
4. Ouvrir `http://localhost/minicampus3/`.
