<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/validations.php';
$pdo = require __DIR__ . '/../app/db.php';
require_auth();
start_session();
$id = (int)($_GET['id'] ?? 0);
// 1) Charger l’article (GET)
$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = :id');
$stmt->execute([':id'=>$id]);
$article = $stmt->fetch();
if(!$article){
set_flash('error','Article introuvable');
header('Location: index.php');
exit;
}
$errors = [];
$values = ['titre'=>$article['titre'], 'contenu'=>$article['contenu']];
// 2) Traiter la mise à jour (POST)
if($_SERVER['REQUEST_METHOD']==='POST'){
[$errors,$values] = validate_article($_POST, $_FILES['image'] ?? null);
if(empty($errors)){
$stmt = $pdo->prepare('UPDATE articles SET titre=:t, contenu=:c, updated_at=NOW() WHERE id=:id');
$stmt->execute([':t'=>$values['titre'], ':c'=>$values['contenu'], ':id'=>$id]);
set_flash('ok','Article mis à jour');
header('Location: index.php');
exit;
}
}
?>
<!-- HTML : similaire à create.php, mais avec $values pré-remplies -->