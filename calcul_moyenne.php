<?php
global $group;
global $game;
if($group == "users"){
    $action = "SELECT note FROM commentaire_users WHERE user_id_for = '$game'";
}elseif($group == "team"){
    $action = "SELECT note FROM commentaire_users WHERE team_id_for = '$game'";
}

$compt = mysqli_query($connexion, $action);
$res1 = 0;
$res2 = 0;
while($resultat = mysqli_fetch_assoc($compt)){
    $res2 = $res2 + $resultat['note'];
    $res1++;
}
$res3 = $res2/$res1;

if($group == "users"){
    $action = "UPDATE users_pro SET moyenne='$res3' WHERE users_id='$game'";
}elseif($group == "team"){
    $action = "UPDATE team SET note='$res3' WHERE id='$game'";
}
mysqli_query($connexion, $action);


?>