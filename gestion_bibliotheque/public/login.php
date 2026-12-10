<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';
start_session();

// Si déjà connecté, rediriger vers l'accueil
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        // Recherche de l'utilisateur en BDD
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Régénération d'identifiant de session (sécurité anti-fixation)
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];

            set_flash('ok', 'Connexion réussie !');
            header('Location: index.php');
            exit;
        } else {
            $error = 'Identifiants incorrects.';
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion — Bibliothèque</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 50px;">
        <h1>Connexion</h1>

        <?php if ($error): ?>
            <div class="alert error" style="color: red; margin-bottom: 15px;"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div>
                <label>Adresse Email</label><br>
                <input type="email" name="email" value="<?= e($email) ?>" required style="width: 100%;">
            </div>
            <br>
            <div>
                <label>Mot de passe</label><br>
                <input type="password" name="password" required style="width: 100%;">
            </div>
            <br>
            <button type="submit" class="btn">Se connecter</button>
            <a href="index.php">Retour</a>
        </form>
    </div>
</body>
</html>