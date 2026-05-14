<?php
session_start();
require 'config/db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']     ?? '');
    $mdp   =      $_POST['mot_passe'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, nom, mot_passe FROM utilisateurs WHERE email = ?'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($mdp, $user['mot_passe'])) {
        session_regenerate_id(true); // Protection fixation de session
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = 'Email ou mot de passe incorrect.'; // Message volontairement vague
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

<h2>Connexion</h2>

<?php if ($erreur): ?>
    <p><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <label>Email :</label><br>
    <input type="email" name="email"><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="mot_passe"><br><br>

    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>

</body>
</html>