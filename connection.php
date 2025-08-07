<?php session_start();

include("users-pdo.php");
$_SESSION['message']= '';
// On vérifie si un utilisateur est connecté
// Si oui, on le redirige vers la page profil
if (isset($_SESSION['user']) && $_SESSION['user']['logged']) {
    $user = User::logged($_SESSION['user']);
    header('Location: index.php');
    exit();
}

// sinon, on crée une nouvelle instance
else {
    $user = new User();
}


if (isset($_POST["ok"])) {

    // on connecte l'utilisateur via la methode de classe et on stocke ses informations dans la SESSION['user']
    $connection = $user->connect(htmlspecialchars($_POST["login"]), htmlspecialchars($_POST['mdp']));

    // Si utilisateur:admin on redirige vers la page admin
    if ($connection['login'] === 'admin') {
        if ($connection['logged'] === true) {
            $_SESSION['user'] = $connection;
            header('Location: admin.php');
            exit();
        }
        else {
            $_SESSION['message'] = "Login / Mot de passe incorrect !<br>";
        }

    // Si utilisateur:lambda on redirige vers la page profile
    } else {
        if ($connection['logged'] === true) {
            $_SESSION['user'] = $connection;
            header('Location: profile.php');
            exit();
        }
        else {
            $_SESSION['message'] = "Login / Mot de passe incorrect !<br>";
        }
    }
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection</title>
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

        <h1>Connection</h1>
        <form method="post" action="connection.php">
            <fieldset>
                <legend>Login</legend>
                <input type="text" name="login" placeholder="login">
                <input type="password" name="mdp" placeholder="mot de passe">
                <p class="alert"><?=$_SESSION['message']?></p>
            </fieldset>
            <button type="submit" name="ok">OK</button>
        </form>
    </main>
    </body>

</html>