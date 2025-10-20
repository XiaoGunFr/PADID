<?php
    try{
        $connexion = mysqli_connect('localhost', 'root', '', 'padid');
        mysqli_set_charset($connexion, "utf8");
    }
    catch (Exception $e){
        echo('Erreur : ' . $e->getMessage());
        die();
    }

?>