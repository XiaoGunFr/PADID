<?php
session_start();

function connecte(){
    if(!empty($_SESSION['id'])){
        echo '
            <div class="connecter">
            <button onclick="myFunction()" class="dropbtn">
                <img class="dropbtn" src="img/login.png">
                <span class="dropbtn">'.$_SESSION['pseudo'].'</span>
            </button>
            <div id="myDropdown" class="dropdown-content">
                <a href="profil.php?users='.$_SESSION['pseudo'].'">Profil</a>
                <hr>
                <a href="disconnect.php">Déconnecter</a>
            </div>
        </div>
          ';
    }else{
        echo '<button class="deconnecter"><a href="login_signin.php">Connexion</a></button>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title></title>
    <link rel="stylesheet" href="css/header.css">
</head>
<body>
<header>
    <div class="home">
        <h1><a href="index.php">PADID</a></h1>
    </div>

    <div class="header">
        <div id="myNav" class="overlay">
            <div class="menubtn_2" onclick="closeNav()">
                <div class="menubtn_burger_2"></div>
            </div>
            <div class="overlay-content">

            </div>
        </div>

        <div class="menubtn_1" onclick="openNav()">
            <div class="menubtn_burger_1"></div>
        </div>

        <?php connecte();?>
    </div>
</header>
</body>
</html>
