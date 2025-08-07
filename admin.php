<?php session_start();

include('users-pdo.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['login'] !== 'admin' || $_SESSION['user']['logged'] === false) {
    header('Location: index.php');
    exit();
} else {
    $user = User::logged($_SESSION['user']);
    $displayPanel = $user->admin();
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
        <div class="contain">

            <h1>Utilsateurs en BDD</h1>
            <table>
                <thead>
                    <tr>
                        <?php foreach ($displayPanel as $user):
                    foreach ($user as $key => $field): ?>
                        <th><?=$key?></th>
                        <?php endforeach;?>
                        
                    <?php break;
                endforeach; ?>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($displayPanel as $user): ?>
                    <tr>
                            <?php foreach ($user as $value): ?>
                                <td><?=$value?></td>
                                <?php endforeach;?>
                            </tr>
                            <?php endforeach;?>
                            
                        </tbody>
                    </table>
                </div>
    </main>
</body>

</html>