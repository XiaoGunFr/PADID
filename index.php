<?php
require_once('connect_base.php');
require_once('convertIdName.php');

function affichetab($connexion,$liste,$i){
    $res = mysqli_query($connexion, $liste);
    echo "<table>
            <thead><td>De</td><td>Pour</td><td>Note</td><td>Commentaire</td><td>Date</td></thead>
            <tbody>";
    while($resultat = mysqli_fetch_assoc($res)){
        if($i == 4){
        echo "
            <tr>
                <td>".idUserBis($resultat['user_id_by'])."</td>
                <td>".idTeam($resultat['team_id_for'])."</td>
                <td>".$resultat['note']."/5</td>
                <td>".$resultat['commentaire']."</td>
                <td>".$resultat['date']."</td>
            </tr>
            ";
        }else{
            echo "
            <tr>
                <td>".idUserBis($resultat['user_id_by'])."</td>
                <td>".idUser($resultat['user_id_for'])."</td>
                <td>".$resultat['note']."/5</td>
                <td>".$resultat['commentaire']."</td>
                <td>".$resultat['date']."</td>
            </tr>
            ";
        }
    }

    echo "</tbody>
                </table>";
}

function lol_team(){
    global $connexion;
    $liste_base = "SELECT * FROM commentaire_users WHERE game_id='1' AND statut_id='4' ORDER BY date DESC LIMIT 0, 10";
    affichetab($connexion,$liste_base,4);
}
function lol_player(){
    global $connexion;
    $liste_base = "SELECT * FROM commentaire_users WHERE game_id='1' AND statut_id='1'  ORDER BY date DESC LIMIT 0, 10";
    affichetab($connexion,$liste_base,1);
}
function valo_team(){
    global $connexion;
    $liste_base = "SELECT * FROM commentaire_users WHERE game_id='2' AND statut_id='4' ORDER BY date DESC LIMIT 0, 10";
    affichetab($connexion,$liste_base,4);
}
function valo_player(){
    global $connexion;
    $liste_base = "SELECT * FROM commentaire_users WHERE game_id='2' AND statut_id='1' ORDER BY date DESC LIMIT 0, 10";
    affichetab($connexion,$liste_base,1);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

<?php include('header.php'); ?>

<div class="contents">

    <form class="search" action="recherche.php" method="get">
        <input class="searchBar" autocomplete="off" type="search" id="site-search" name="s" placehodler="Rechercher sur le site..." require>
        <select class="selectbox" name="type" id="filter">
            <option value="player">Joueur</option>
            <option value="team">Team</option>
        </select>
        <button class="searchBtn" type="submit" value="envoyer">
            <img src="img/search.png">
        </button>
    </form>

    <div class="lol">
        <div class="titre"><h1>League of Legends</h1></div>
        <div class="Team">
            <div class="team">
                <h2>Commentaire Team</h2>
                <?php lol_team(); ?>
            </div>
            <div class="joueurs">
                <h2>Commentaire Joueurs</h2>
                <?php lol_player(); ?>

            </div>
        </div>
    </div>

    <div class="val">
        <div class="titre"><h1>Valorant</h1></div>
        <div class="Team">
            <div class="team">
                <h2>Commentaire Team</h2>
                <?php valo_team(); ?>
            </div>
            <div class="player">
                <h2>Commentaire Joueurs</h2>
                <?php valo_player(); ?>
            </div>
        </div>
    </div>
    <div class="lien">
        <a href="fonction_ajout.php"> Only admin, ajout donnée !</a>
    </div>
</div>

<?php include('footer.php'); ?>

<script src="js/header.js"></script>

</body>
</html>