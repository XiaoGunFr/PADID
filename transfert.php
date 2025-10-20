<?php
session_start();
require_once('connect_base.php');
require_once('convertIdName.php');

$back = $_SESSION['page_back'];

if(!isset($_SESSION['id'])){    
    header('Location: login_signin.php');
}

if(isset($_POST['player']) && !empty($_POST['player'])){
    $group = "users";
    $game = strip_tags($_POST['player']);
}elseif(isset($_POST['team']) && !empty($_POST['team'])){
    $group = "team";
    $game = strip_tags($_POST['team']);
}
$wsearch = 'commentaire_users';

$valeur = htmlspecialchars($_POST['commentaire']);
$note = strip_tags($_POST['note']);
$date = date("Y-m-d");
$ident = $_SESSION['id'];

$name = searchIdGame($game, $group);

if($group == "users"){
    $action = "INSERT INTO $wsearch VALUE ('', '$valeur', '$ident', '$game', '$note', '$date', '$name', NULL, 1, NULL)";
}elseif($group == "team"){
    $action = "INSERT INTO $wsearch VALUE ('', '$valeur', '$ident', NULL, '$note', '$date', '$name', '$game', 4, NULL)";
}
mysqli_query($connexion, $action);

require_once('calcul_moyenne.php'); 

header("Location: $back");

exit();
?>