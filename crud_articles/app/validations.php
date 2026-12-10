<?php
// app/validations.php
function validate_article($data, $file){
$errors = [];
// Nettoyage : trim() supprime les espaces inutiles
$titre = trim($data['titre'] ?? '');
$contenu = trim($data['contenu'] ?? '');
// Règles vues en cours : présence + longueur
if ($titre === '' || mb_strlen($titre) < 3 || mb_strlen($titre) > 120) {
$errors['titre'] = 'Titre invalide (3 à 120 caractères).';
}
if ($contenu === '' || mb_strlen($contenu) < 10) {
$errors['contenu'] = 'Contenu invalide (min 10 caractères).';
}
// Upload : contrôle taille + type MIME
if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
if ($file['error'] !== UPLOAD_ERR_OK) {
$errors['image'] = 'Erreur lors de l’upload.';
} else {
$max = 2 * 1024 * 1024; // 2MB
if ($file['size'] > $max) $errors['image'] = 'Image trop grande (max 2MB).';
// mime_content_type() donne le type réel du fichier
$allowed = ['image/jpeg','image/png','image/webp'];
$mime = mime_content_type($file['tmp_name']);
if (!in_array($mime, $allowed, true)) $errors['image'] = 'Format image non autorisé.';
}
}
return [$errors, ['titre'=>$titre, 'contenu'=>$contenu]];
}