<?php
function idTeam($a){
    global $connexion;
    $calc = "SELECT name FROM team WHERE id = '$a'";
    $res = mysqli_query($connexion, $calc);
    $res2 =  mysqli_fetch_array($res);
    return $res2['name'];
}

function idUser($a){
    global $connexion;
    $calc = "SELECT pseudo FROM users_pro WHERE users_id = '$a'";
    $res = mysqli_query($connexion, $calc);
    $res2 = mysqli_fetch_array($res);
    return $res2['pseudo'];
}

function idGame($a){
    global $connexion;
    $calc = "SELECT game_name FROM liste_game WHERE id = '$a'";
    $res = mysqli_query($connexion, $calc);
    $res2 = mysqli_fetch_array($res);
    return $res2['game_name'];
}

function searchIdGame($a, $g){
    global $connexion;
    if($g == "users"){
        $calc = "SELECT game_id FROM users_pro WHERE users_id = '$a'";
    }elseif($g == "team"){
        $calc = "SELECT game_id FROM team WHERE id = '$a'";
    }
    $res = mysqli_query($connexion, $calc);
    $res2 = mysqli_fetch_array($res);
    return $res2['game_id'];
}

function idUserBis($a){
    global $connexion;
    $calc = "SELECT pseudo FROM users WHERE id = '$a'";
    $res = mysqli_query($connexion, $calc);
    $res2 = mysqli_fetch_array($res);
    return $res2['pseudo'];
}

?>