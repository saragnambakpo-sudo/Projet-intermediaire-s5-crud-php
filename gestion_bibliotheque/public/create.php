<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/validations.php';
$pdo = require __DIR__ . '/../app/db.php';
start_session();

$errors = [];
$values = ['titre' => '', 'auteur' => '', 'annee_publication' => '', 'categorie' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values] = validate_livre($_POST, $_FILES['image'] ?? null);

    if (empty($errors)) {
        $imgPath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            require_once __DIR__ . '/../app/helpers_upload.php';
            $imgPath = upload_image($_FILES['image']);
        }

        $stmt = $pdo->prepare('INSERT INTO livres (titre, auteur, annee_publication, categorie, image) VALUES (:t, :a, :an, :c, :img)');
        $stmt->execute([
            ':t'   => $values['titre'],
            ':a'   => $values['auteur'],
            ':an'  => $values['annee_publication'],
            ':c'   => $values['categorie'],
            ':img' => $imgPath
        ]);

        set_flash('ok', 'Livre ajouté avec succès.');
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter un Livre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Ajouter un livre</h1>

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
                <label>Image de couverture (optionnel)</label><br>
                <input type="file" name="image" accept="image/*">
                <?php if (isset($errors['image'])) echo '<small style="color:red">'.e($errors['image']).'</small>'; ?>
            </div>

            <br>
            <button type="submit" class="btn">Enregistrer</button>
            <a href="index.php">Annuler</a>
        </form>
    </div>
</body>
</html>