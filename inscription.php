<?php session_start();

include("users-pdo.php");

$_SESSION['message'] = '';

// On vérifie si un utilisateur est connecté

// Si oui, on le redirige vers la page profil
if (isset($_SESSION['user']) && $_SESSION['user']['logged'] === true) {
    $user = User::logged($_SESSION['user']);
    header('Location: profile.php');
    exit();
}

// sinon, on crée une nouvelle instance
else {
    $user = new User();

    // SI ON PRESSE ENTER / OK
    if (isset($_POST["ok"])) {
        // VÉRIFICATION MDP ENTRÉ CORRECTEMENT
        if (htmlspecialchars($_POST['mdp']) === htmlspecialchars($_POST['mdp_confirm'])) {
            // ENREGISTREMENT DE L'UTILISATEUR DANS LA BASE DE DONNÉES
            $user->register(htmlspecialchars($_POST['login']), htmlspecialchars($_POST['mdp']), htmlspecialchars($_POST['prenom']), htmlspecialchars($_POST['nom']));
            // Redirection vers la page de connection
            header('Location: connection.php');
            exit();
        }
        else {
            $_SESSION['message'] = "Veuillez entrer le même mot de passe<br>";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="brandnew.css">
</head>

<body>
    <header>
        <a href="index.php">Accueil</a>
        <a href="inscription.php">Inscription</a>
        <a href="connection.php">Connection</a>
        <a href="profile.php">Mon profile</a>
        <a href="admin.php">Admin</a>
        <a href="deconnection.php">Déconnection</a>

    </header>
    <h1>Inscription</h1>

    <main>
        <div class="container">
            <div class="box">
                <form action="inscription.php" method="post">
                    <fieldset>
                        <legend>Informations requises</legend>

                        <input required type="text" placeholder="Login" name="login">
                        <input required type="text" placeholder="Prénom" name="prenom">
                        <input required type="text" placeholder="Nom" name="nom">
                        <input required type="password" placeholder="mdp" name="mdp">
                        <input required type="password" placeholder="Retapez votre mdp" name="mdp_confirm">
                        <button type="submit" name="ok">Ok</button>
                        <p class="alert"><?=$_SESSION['message']?></p>
                    </fieldset>
                </form>
            </div>
        </div>
    </main>



</body>

</html>