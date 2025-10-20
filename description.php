<?php
include_once('connect_base.php');
include_once('convertIdName.php');

global $connexion;

if(isset($_GET['player']) && !empty($_GET['player'])){
    $wsearch = "users_pro";
    $game = strip_tags($_GET['player']);
    $tabSearch = "users_id";
    $tabSearchbis = "moyenne";
}elseif(isset($_GET['team']) && !empty($_GET['team'])){
    $wsearch = "team";
    $game = strip_tags($_GET['team']);
    $tabSearch = "id";
    $tabSearchbis = "note";
}

$action = "SELECT * FROM $wsearch WHERE $tabSearch = '$game'";
$res = mysqli_query($connexion, $action);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Descriptif</title>
    <link rel="stylesheet" href="css/pagination.css">
</head>
<body>
<main>
    <div class="description">
    <h1>Descriptif de <?php if($wsearch == "users_pro"){
        echo idUser($game);
    }else{
        echo idTeam($game);
    }  ?></h1>
    <table>
        <thead>
        <th>Nom </th>
        <th>Description</th>
        <th>Note moyenne</th>
        <?php if($wsearch == "users_pro"){
            echo ("<th>Team</th>");
        }
        if($wsearch == "team" || $wsearch == "users_pro"){
            echo ("<th>Jeu affilié</th>");
        } ?>
        </thead>
        <tbody>
        <?php
        while($resultat = mysqli_fetch_assoc($res)){
            ?>
            <tr>
                <td><?php if($wsearch == "users_pro"){
                    echo idUser($game);
                }else{
                    echo idTeam($game);
                }  ?></td>
                <td><?php echo $resultat['description'] ?></td>
                <td><?php echo $resultat[$tabSearchbis]."/5" ?></td>
                <?php if($wsearch == "users_pro"){
                    echo('<td>'.idTeam($resultat['team_id']).'</td>');
                } ?>
                <?php if($wsearch == "team" || $wsearch == "users_pro"){
                    echo ('<td>'.idGame($resultat['game_id']).'</td>');
                } ?>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    </div>
</main>
</body>
</html>