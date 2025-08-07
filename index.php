<?php session_start();

include("users-pdo.php");
$_SESSION['message'] = '';

// On vérifie si un utilisateur est connecté
if (isset($_SESSION['user']) && $_SESSION['user']['logged']) {
    $user = User::logged($_SESSION['user']);
}

// sinon, on crée une nouvelle instance
else {
    $user = new User();
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="brandnew.css">
</head>

<body>
    <header>
        <a href="index.php">Accueil</a>
        <a href="inscription.php">Inscription</a>
        <?php if (!isset($_SESSION['user']) || $_SESSION['user']['logged'] === false): ?>
            <a href="connection.php">Connection</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['logged'] === true):
            if ($_SESSION['user']['login'] === 'admin') : ?>
                <a href="admin.php">Admin panel</a>
            <?php endif; ?>
            <a href="profile.php">Mon profil <?= $user->login ?></a>
            <a href="deconnection.php">Déconnection</a>
        <?php endif; ?>

    </header>
    <main>

        <h1>Bienvenue sur la page d'accueil</h1>
        <p><?= $_SESSION['message'] ?></p>
    </main>
</body>

</html>