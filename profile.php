<?php session_start();

include("users-pdo.php");

// Si utilisateur déjà connecté
if (isset($_SESSION['user']) && $_SESSION['user']['logged'] === true) {
    $user = User::logged($_SESSION['user']);
        
    if (isset($_POST['ok'])) {
        // On vérifie que les mdp sont corrects
        if (htmlspecialchars($_POST['mdp']) === htmlspecialchars($_POST['mdp_confirm'])) {
            
            // On met la BDD à jour avec les nouvelles infos
            $user->update(htmlspecialchars($_POST['login']), htmlspecialchars($_POST['mdp']), htmlspecialchars($_POST['prenom']), htmlspecialchars($_POST['nom']));   
        }
        else {
            $_SESSION['message'] = "Veuillez taper le même mdp<br>";
        }
    }

}

// Si aucun utilisateur connecté
else {
    header('Location: connection.php');
    exit();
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
        <a href="connection.php">Connection</a>
        <a href="profile.php">Mon profile</a>
        <a href="admin.php">Admin</a>
        <a href="deconnection.php">Déconnection</a>
    </header>
    <h1>Mon profile</h1>

    <main>
        <div class="container">
            <div class="box">
                <form action="profile.php" method="post">
                    <fieldset>
                        <legend>Mettre à jour mon profil</legend>
                        <input required type="text" value="<?=$user->getLogin();?>" name="login">
                        <input required type="text" value="<?=$user->getFirstname();?>" name="prenom">
                        <input required type="text" value="<?=$user->getLastname();?>" name="nom">
                        <input required type="password" value="" name="ancien_mdp">
                        <input required type="password" value="" name="mdp">
                        <input required type="password" value="" name="mdp_confirm">
                        <button type="submit" name="ok">Ok</button>
                        <p class="alert"><?=$_SESSION['message']?></p>
                    </fieldset>
                </form>
            </div>
        </div>
    </main>



</body>

</html>