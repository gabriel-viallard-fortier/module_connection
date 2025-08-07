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
        <h1>Mon profil</h1>

                <form action="profile.php" method="post">
                    <fieldset>
                        <legend>Mettre à jour mon profil</legend>
                        <input required type="text" value="<?=$user->getLogin();?>" name="login">
                        <input required type="text" value="<?=$user->getFirstname();?>" name="prenom">
                        <input required type="text" value="<?=$user->getLastname();?>" name="nom">
                        <input required type="password" value="" name="ancien_mdp">
                        <input required type="password" value="" name="mdp">
                        <input required type="password" value="" name="mdp_confirm">
                        <p class="alert"><?=$_SESSION['message']?></p>
                    </fieldset>
                    <button type="submit" name="ok">Ok</button>
                </form>

    </main>



</body>

</html>