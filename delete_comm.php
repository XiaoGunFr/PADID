<?php 
session_start();

require_once('connect_base.php');

$ID = strip_tags($_GET['id']);

$action = "DELETE FROM commentaire_users WHERE id = '$ID'";
mysqli_query($connexion, $action);

$back = $_SESSION['page_back'];
header("Location: $back");

exit();

?>