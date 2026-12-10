<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/validations.php';
$pdo = require __DIR__ . '/../app/db.php';

require_auth();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Récupération du livre à modifier
$stmt = $pdo->prepare('SELECT * FROM livres WHERE id = :id');
$stmt->execute([':id' => $id]);
$livre = $stmt->fetch();

if (!$livre) {
    set_flash('error', 'Livre introuvable.');
    header('Location: index.php');
    exit;
}

$errors = [];
$values = [
    'titre'             => $livre['titre'],
    'auteur'            => $livre['auteur'],
    'annee_publication' => $livre['annee_publication'],
    'categorie'         => $livre['categorie']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values] = validate_livre($_POST, $_FILES['image'] ?? null);

    if (empty($errors)) {
        $imgPath = $livre['image']; // Conserver l'ancienne image par défaut

        // Si une nouvelle image est envoyée
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            require_once __DIR__ . '/../app/helpers_upload.php';
            $newImg = upload_image($_FILES['image']);

            if ($newImg) {
                // Supprimer l'ancienne image du disque si elle existe
                if (!empty($livre['image'])) {
                    $oldPath = __DIR__ . '/uploads/' . $livre['image'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $imgPath = $newImg;
            }
        }

        // Mise à jour en BDD
        $updateStmt = $pdo->prepare('
            UPDATE livres 
            SET titre = :t, auteur = :a, annee_publication = :an, categorie = :c, image = :img 
            WHERE id = :id
        ');
        $updateStmt->execute([
            ':t'   => $values['titre'],
            ':a'   => $values['auteur'],
            ':an'  => $values['annee_publication'],
            ':c'   => $values['categorie'],
            ':img' => $imgPath,
            ':id'  => $id
        ]);

        set_flash('ok', 'Livre mis à jour avec succès.');
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifier un Livre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier le livre : <?= e($livre['titre']) ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="alert error" style="color: red;">Veuillez corriger les erreurs ci-dessous.</div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div>
                <label>Titre *</label><br>
                <input type="text" name="titre" value="<?= e($values['titre']) ?>" required>
                <?php if (isset($errors['titre'])) echo '<small style="color:red">'.e($errors['titre']).'</small>'; ?>
            </div>

            <div>
                <label>Auteur *</label><br>
                <input type="text" name="auteur" value="<?= e($values['auteur']) ?>" required>
                <?php if (isset($errors['auteur'])) echo '<small style="color:red">'.e($errors['auteur']).'</small>'; ?>
            </div>

            <div>
                <label>Année de publication *</label><br>
                <input type="number" name="annee_publication" value="<?= e($values['annee_publication']) ?>" required>
                <?php if (isset($errors['annee_publication'])) echo '<small style="color:red">'.e($errors['annee_publication']).'</small>'; ?>
            </div>

            <div>
                <label>Catégorie *</label><br>
                <input type="text" name="categorie" value="<?= e($values['categorie']) ?>" required>
                <?php if (isset($errors['categorie'])) echo '<small style="color:red">'.e($errors['categorie']).'</small>'; ?>
            </div>

            <div>
                <label>Image actuelle</label><br>
                <?php if (!empty($livre['image'])): ?>
                    <img src="uploads/<?= e($livre['image']) ?>" alt="Couverture" width="80"><br>
                <?php else: ?>
                    <p>Aucune image enregistrée</p>
                <?php endif; ?>

                <label>Remplacer l'image (optionnel)</label><br>
                <input type="file" name="image" accept="image/*">
                <?php if (isset($errors['image'])) echo '<small style="color:red">'.e($errors['image']).'</small>'; ?>
            </div>

            <br>
            <button type="submit" class="btn">Mettre à jour</button>
            <a href="index.php">Annuler</a>
        </form>
    </div>
</body>
</html>