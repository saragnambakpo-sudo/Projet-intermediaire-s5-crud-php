<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';
start_session();

$flash = get_flash();

// 1. Sélection générale de tous les livres (CRUD Read)
$allLivres = $pdo->query('SELECT * FROM livres ORDER BY id DESC')->fetchAll();

// 2. Sélection des livres publiés après 2000
$after2000 = $pdo->query('SELECT titre, annee_publication FROM livres WHERE annee_publication > 2000')->fetchAll();

// 3. Comptage du nombre total de livres
$totalLivres = $pdo->query('SELECT COUNT(*) FROM livres')->fetchColumn();

// 4. Sélection des 5 premiers livres par ordre alphabétique
$top5Alpha = $pdo->query('SELECT titre FROM livres ORDER BY titre ASC LIMIT 5')->fetchAll();

// 5. Sélection des catégories distinctes
$categories = $pdo->query('SELECT DISTINCT categorie FROM livres WHERE categorie IS NOT NULL AND categorie != ""')->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Gestion de la Bibliothèque</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Bibliothèque — Dashboard & CRUD</h1>

        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <p><a class="btn" href="create.php">+ Ajouter un livre</a></p>

        <!-- Section 1 : Affichage Général des Livres (CRUD) -->
        <h2>Liste complète des livres</h2>
        <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>Couverture</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allLivres as $l): ?>
                <tr>
                    <td>
                        <?php if (!empty($l['image'])): ?>
                            <img src="uploads/<?= e($l['image']) ?>" alt="Couverture" width="50">
                        <?php else: ?>
                            <span>Pas d'image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($l['titre']) ?></td>
                    <td><?= e($l['auteur']) ?></td>
                    <td><?= e($l['annee_publication']) ?></td>
                    <td><?= e($l['categorie']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= e($l['id']) ?>">Modifier</a> — 
                        <a href="delete.php?id=<?= e($l['id']) ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <hr style="margin: 30px 0;">

        <!-- Section 2 : Statistiques et Sélections Spécifiques (Exercices consignes) -->
        <h2>Statistiques & Extractions</h2>

        <p><strong>Nombre total de livres :</strong> <?= e($totalLivres) ?></p>

        <h3>Livres publiés après 2000</h3>
        <ul>
            <?php foreach ($after2000 as $l): ?>
                <li><?= e($l['titre']) ?> (<?= e($l['annee_publication']) ?>)</li>
            <?php endforeach; ?>
        </ul>

        <h3>5 premiers livres par ordre alphabétique</h3>
        <ul>
            <?php foreach ($top5Alpha as $l): ?>
                <li><?= e($l['titre']) ?></li>
            <?php endforeach; ?>
        </ul>

        <h3>Catégories distinctes</h3>
        <ul>
            <?php foreach ($categories as $c): ?>
                <li><?= e($c['categorie']) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
