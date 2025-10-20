<?php
require_once('connect_base.php');
global $connexion;

function gameNameToId($a){
    global $connexion;
    $action = "SELECT id FROM liste_game WHERE game_name = '$a'";
    $res = mysqli_query($connexion, $action);
    $res2 = mysqli_fetch_assoc($res);
    $varT = $res2['id'];
    return $varT;
}

function teamNameToId($a){
    global $connexion;
    $action = "SELECT id FROM team WHERE name = '$a'";
    $res = mysqli_query($connexion, $action);
    $res2 = mysqli_fetch_assoc($res);
    $varT = $res2['id'];
    return $varT;
}

function addPro($a){
    global $connexion;
    $action = "INSERT INTO users (id, pseudo, email, password, statut_id) VALUES ('', '$a', NULL, NULL, 2)";
    mysqli_query($connexion, $action);
    $action = "SELECT id FROM users WHERE pseudo = '$a'";
    $res = mysqli_query($connexion, $action);
    $res2 = mysqli_fetch_assoc($res);
    $varT = $res2['id'];
    return $varT;
}

$var1 = htmlspecialchars($_POST['full_name']);
$var2 = htmlspecialchars($_POST['game_name']);
$var3 = htmlspecialchars($_POST['description']);
$var4 = htmlspecialchars($_POST['team']);
$var = htmlspecialchars($_POST['filter']);

if($var == "game_name"){
    $action = "INSERT INTO liste_game VALUES ('','$var2')";
    mysqli_query($connexion, $action);
}elseif($var == "team"){
    $varT = gameNameToId($var2);
    $action = "INSERT INTO team VALUES ('','$var4','$var3','$varT','')";
    mysqli_query($connexion, $action);
}elseif($var == "player"){
    $varT = addPro($var1);
    $varT2 = gameNameToId($var2);
    $varT3 = teamNameToId($var4);
    $action = "INSERT INTO users_pro VALUES ('','$varT2','$varT','','$varT3','$var1','$var3')";
    mysqli_query($connexion, $action);
}

header('Location: index.php');

exit();

?>