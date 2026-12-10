<?php
function validate_livre(array $input, ?array $file): array {
    $errors = [];
    $values = [
        'titre'             => trim($input['titre'] ?? ''),
        'auteur'            => trim($input['auteur'] ?? ''),
        'annee_publication' => filter_var($input['annee_publication'] ?? '', FILTER_VALIDATE_INT),
        'categorie'         => trim($input['categorie'] ?? '')
    ];

    if (empty($values['titre'])) $errors['titre'] = 'Le titre est obligatoire.';
    if (empty($values['auteur'])) $errors['auteur'] = 'L\'auteur est obligatoire.';
    if ($values['annee_publication'] === false || $values['annee_publication'] <= 0) {
        $errors['annee_publication'] = 'Année de publication invalide.';
    }
    if (empty($values['categorie'])) $errors['categorie'] = 'La catégorie est obligatoire.';

    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2 Mo
        
        if (!in_array($file['type'], $allowedTypes)) {
            $errors['image'] = 'Format non autorisé (JPG, PNG, WEBP uniquement).';
        } elseif ($file['size'] > $maxSize) {
            $errors['image'] = 'L\'image ne doit pas dépasser 2 Mo.';
        }
    }

    return [$errors, $values];
}