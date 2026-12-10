<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';
start_session();
$flash = get_flash();
$rows = $pdo->query('SELECT id, titre, created_at FROM articles ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Articles</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Articles</h1>
        <?php if($flash): ?>
        <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <p><a class="btn" href="create.php">+ Nouvel article</a></p>
        <ul>
            <?php foreach($rows as $r): ?>
            <li>
                <?= e($r['titre']) ?>
                — <a href="edit.php?id=<?= e($r['id']) ?>">Modifier</a>
                — <a href="delete.php?id=<?= e($r['id']) ?>">Supprimer</a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>