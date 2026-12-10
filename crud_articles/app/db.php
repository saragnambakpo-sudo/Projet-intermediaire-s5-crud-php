<?php
// app/db.php
// Objectif : créer UNE connexion PDO réutilisable dans toutes les pages.
$config = require __DIR__ . '/config.php';
$db = $config['db'];
$dsn = "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}";
$options = [
// Affiche les erreurs sous forme d’exceptions (utile en dev)
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
// fetch() renvoie un tableau associatif
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
// Désactive l’émulation pour utiliser les prepares natifs (plus sûr)
PDO::ATTR_EMULATE_PREPARES => false,
];
try {
$pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
} catch (PDOException $e) {
// En production : ne pas afficher $e->getMessage()
die('Erreur connexion DB : ' . $e->getMessage());
}
return $pdo;