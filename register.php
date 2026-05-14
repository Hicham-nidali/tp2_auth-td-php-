<?php
session_start();
require 'config/db.php';

$erreurs = [];
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom']       ?? '');
    $email = trim($_POST['email']     ?? '');
    $mdp   =      $_POST['mot_passe'] ?? '';
    $mdp2  =      $_POST['mot_passe2']?? '';

    // Validation
    if (strlen($nom) < 2)
        $erreurs[] = 'Le nom doit contenir au moins 2 caractères.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $erreurs[] = 'Adresse email invalide.';

    if (strlen($mdp) < 8)
        $erreurs[] = 'Mot de passe trop court (min. 8 caractères).';

    if ($mdp !== $mdp2)
        $erreurs[] = 'Les mots de passe ne correspondent pas.';

    // Email déjà utilisé ?
    if (empty($erreurs)) {
        $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) $erreurs[] = 'Cet email est déjà utilisé.';
    }

    // Insertion
    if (empty($erreurs)) {
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare(
            'INSERT INTO utilisateurs (nom, email, mot_passe) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nom, $email, $hash]);
        $succes = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>

<h2>Inscription</h2>

<?php if ($succes): ?>
    <p>Inscription réussie ! Vous pouvez vous <a href="login.php">connecter</a>.</p>
<?php else: ?>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post">
        <label>Nom :</label><br>
        <input type="text" name="nom" placeholder="votre Nom"><br><br>

        <label>Email :</label><br>
        <input type="email" name="email" placeholder="votre Email"><br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="mot_passe" placeholder="votre password"><br><br>

        <label>Confirmer le mot de passe :</label><br>
        <input type="password" name="mot_passe2" placeholder="Confirmer votre password"><br><br>

        <button type="submit">S'inscrire</button>
    </form>

<?php endif; ?>

</body>
</html>