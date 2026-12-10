<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';
start_session();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    // Récupérer le nom de l'image pour la supprimer du disque
    $stmt = $pdo->prepare('SELECT image FROM livres WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $livre = $stmt->fetch();

    if ($livre) {
        if (!empty($livre['image'])) {
            $filePath = __DIR__ . '/uploads/' . $livre['image'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Suppression en BDD
        $deleteStmt = $pdo->prepare('DELETE FROM livres WHERE id = :id');
        $deleteStmt->execute([':id' => $id]);
        set_flash('ok', 'Livre supprimé avec succès.');
    }
}

header('Location: index.php');
exit;