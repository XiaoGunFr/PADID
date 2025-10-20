<?php
$display = '<link rel="stylesheet" href="css/sign.css">';
$erreur = '';

if(!empty($_GET["erreur"])){
    if($_GET["erreur"]=="vide"){
        $display = '<link rel="stylesheet" href="css/log.css">';
        $erreur = "<p>Remplissez le champ vide!</p>";
    }elseif($_GET["erreur"]=="mdp"){
        $display = '<link rel="stylesheet" href="css/log.css">';
        $erreur = "<p>Le mot de passe n'est pas les mêmes!</p>";
    }elseif($_GET["erreur"]=="email_not_validate"){
        $display = '<link rel="stylesheet" href="css/log.css">';
        $erreur = "<p>Cette email n'est pas valide!</p>";
    }elseif($_GET["erreur"]=="email_used"){
        $display = '<link rel="stylesheet" href="css/log.css">';
        $erreur = "<p>Cette email est déjà utilisée!</p>";
    }elseif($_GET["erreur"]=="pseudo_used"){
        $display = '<link rel="stylesheet" href="css/log.css">';
        $erreur = "<p>Ce pseudo est déjà utilisé !</p>";
    }elseif($_GET["erreur"]=="email_mdp"){
        $display = '<link rel="stylesheet" href="css/sign.css">';
        $erreur = "<p>Mot de passe ou email incorrecte!</p>";
    }elseif($_GET["erreur"]=="login_vide") {
        $display = '<link rel="stylesheet" href="css/sign.css">';
        $erreur = "<p>Remplissez le champ vide!</p>";
    }
}

function erreur_sign(){
    if(!empty($_GET["erreur"])){
        global $erreur;
        if($_GET["erreur"]=="vide" || $_GET["erreur"]=="mdp" || $_GET["erreur"]=="email_not_validate" || $_GET["erreur"]=="email_used" || $_GET["erreur"]=="pseudo_used"){
            echo $erreur;
        }
    }
}

function erreur_log(){
    if(!empty($_GET['erreur'])){
        global $erreur;
        if($_GET["erreur"]=="email_mdp" || $_GET["erreur"]=="login_vide"){
            echo $erreur;
        }
    }
}



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link rel="stylesheet" href="css/login_signin.css">
    <?php echo $display ?>
</head>
<body>
<div class="form">

    <div class="form1">
        <h1>Connexion</h1>
        <p>Se créer un compte <a href="" id="signup">Inscription</a></p>

        <form method="post" action="verif_bdd.php">
            <label for="lemail">Email</label>
            <input type="text" name="lemail">
            <label for="lmdp">Mot de passe</label>
            <input type="password" name="lmdp">
            <?php erreur_log();?>
            <button type="submit" name="connexion">Connexion</button>
        </form>

    </div>

    <div class="form2">
        <h1>S'inscrire</h1>
        <p>Se connecter à un compte <a href="" id="login">Connexion</a></p>

        <form method="post" action="ajouter_bdd.php">
            <label for="pseudo">Pseudo</label>
            <input type="text" name="pseudo">
            <label for="semail">Email</label>
            <input type="email" name="email">
            <label for="smdp">Mot de passe</label>
            <input type="password" name="mdp">
            <label for="sconfmdp">Confirmer</label>
            <input type="password" name="confmdp">
            <?php erreur_sign();?>
            <button type="submit" name="inscrire">S'inscrire</button>
        </form>

    </div>
</div>
<script src="http://code.jquery.com/jquery-3.3.1.min.js"></script>
<script type="text/javascript" src="js/login_signin.js">

</script>
</body>
</html>
