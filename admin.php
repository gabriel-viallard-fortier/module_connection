<?php session_start();

include ('users-pdo.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['login'] !== 'admin' || $_SESSION['user']['logged'] === false) {
    header('Location: index.php');
    exit();
}

else {
    $user = User::logged($_SESSION['user']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMINISTRATION</title>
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
    <h1><?=$user->login?> : <?=$user->isConnected()?></h1>
    <p><?=$_SESSION['message']?></p>
</body>
</html>
