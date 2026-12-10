<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/validations.php';
$pdo = require __DIR__ . '/../app/db.php';
require_auth();
start_session();
$errors = [];
$values = ['titre'=>'', 'contenu'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Validation
    [$errors, $values] = validate_article($_POST, $_FILES['image'] ?? null);
    if (empty($errors)) {
    // 2) Upload (si présent)
        $imgPath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            require_once __DIR__ . '/../app/helpers_upload.php';
            $imgPath = upload_image($_FILES['image']);
        }
        // 3) INSERT préparé (anti-injection SQL)
        $stmt = $pdo->prepare('INSERT INTO articles (titre, contenu, image_path) VALUES (:t, :c, :i)');
        $stmt->execute([':t'=>$values['titre'], ':c'=>$values['contenu'], ':i'=>$imgPath]);
        // 4) Message flash + redirection
        set_flash('ok', 'Article ajouté avec succès.');
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
    <div class="container">
        <h1>Créer un article</h1>
        <?php if (!empty($errors)): ?>
        <div class="alert error">Veuillez corriger les erreurs ci-dessous.</div>
            <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <label>Titre</label>
            <input name="titre" value="<?= e($values['titre']) ?>">
            <?php if(isset($errors['titre'])) echo '<small
            style="color:#b00020">'.e($errors['titre']).'</small>'; ?>
            <label>Contenu</label>
            <textarea name="contenu"><?= e($values['contenu']) ?></textarea>
            <?php if(isset($errors['contenu'])) echo '<small
            style="color:#b00020">'.e($errors['contenu']).'</small>'; ?>
            <label>Image (optionnel)</label>
            <input type="file" name="image" accept="image/*">
            <?php if(isset($errors['image'])) echo '<small
            style="color:#b00020">'.e($errors['image']).'</small>'; ?>
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn secondary" href="index.php">Retour</a>
        </form>
    </div>
</body>
</html>