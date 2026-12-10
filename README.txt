# Applications CRUD Complètes — PHP 8 & MySQL

**Auteur :** Sara Gnambakpo  
**Programme :** D-CLIC (OIF) — Développement Web Niveau Intermédiaire (Semaine 5)

Ce dépôt regroupe deux applications web dynamiques développées en **PHP 8** et **MySQL** sous **Ubuntu / XAMPP**, mettant en œuvre les opérations **CRUD** (Create, Read, Update, Delete), la validation des données, l'upload de fichiers et l'authentification.

## Structure du projet

1. **`crud_articles/`** : Application de gestion d'articles
   * **`app/`** : Configuration (`config.php`), connexion PDO (`db.php`), helpers de sécurité et d'upload (`helpers.php`, `helpers_upload.php`), et règles de validation (`validations.php`).
   * **`public/`** : Pages accessibles (`index.php`, `create.php`, `edit.php`, `delete.php`) et ressources (`assets/`).
   * **`sql/`** : Scripts `schema.sql` et `donnees.sql`.

2. **`gestion_bibliotheque/`** : Application complète de gestion de bibliothèque
   * **`app/`** : Logique métier, gestion de session et authentification (`auth.php`), connexion BDD (`db.php`) et validation.
   * **`public/`** : Système de connexion (`login.php`, `logout.php`), gestion des ouvrages (`index.php`, `create.php`, `edit.php`, `delete.php`) et dossier de téléversement (`uploads/`).
   * **`sql/`** : Script de base de données `bibliotheque.sql`.

## Installation et test en local (Ubuntu / XAMPP)

1. **Démarrer Apache et MySQL** :
   ```bash
   sudo /opt/lampp/lampp start
   ```

2. **Importer les bases de données** via `http://localhost/phpmyadmin/` :
   * Pour les articles : importer `crud_articles/sql/schema.sql` puis `crud_articles/sql/donnees.sql`.
   * Pour la bibliothèque : importer `gestion_bibliotheque/sql/bibliotheque.sql`.

3. **Copier le projet dans `htdocs` et tester** :
   * Placer les dossiers dans `/opt/lampp/htdocs/`.
   * Accéder à `http://localhost/crud_articles/public/` et `http://localhost/gestion_bibliotheque/public/`.
