<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';
require_auth();
start_session();
$id = (int)($_GET['id'] ?? 0);
// Exécuter la suppression uniquement si l’utilisateur confirme (POST)
if($_SERVER['REQUEST_METHOD']==='POST'){
$stmt = $pdo->prepare('DELETE FROM articles WHERE id=:id');
$stmt->execute([':id'=>$id]);
set_flash('ok','Article supprimé');
header('Location: index.php');
exit;
}
?>
<!doctype html>
    <html lang="fr">
        <head>
            <meta charset="utf-8">
                <title>Supprimer</title>
                <link rel="stylesheet" href="assets/style.css">
        </head>
        <body>
            <div class="container">
                <h1>Confirmation suppression</h1>
                <form method="post">
                    <p>Confirmer la suppression de l’article #<?= e($id) ?> ?</p>
                    <button class="btn" type="submit">Oui, supprimer</button>
                    <a class="btn secondary" href="index.php">Annuler</a>
                </form>
            </div>
        </body>
    </html>