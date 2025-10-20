<?php
session_start();

if(isset($_SESSION['statut_id']) && $_SESSION['statut_id'] != 3){
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche ajout</title>
    <link rel="stylesheet" href="css/fonction_ajout.css">
</head>
<body>
    <form action="add_new.php" method="post">
        <p>Nom / Pseudo</p>
        <input type="text" name="full_name" id="full_name">
        <p>Description</p>
        <input type="text" name="description" id="description">
        <p>Nom du jeu</p>
        <input type="text" name="game_name" id="game_name">
        <p>Team</p>
        <input type="text" name="team" id="team">
        <select class="selectbox" name="filter" id="filter">
            <option value="player">Joueur</option>
            <option value="team">Team</option>
            <option value="game_name">Nom du Jeu</option>
        </select>
        <button type="submit" value="Envoyer">Envoyer</button>
    </form>
    
</body>
</html>