<?php

require_once('connect_base.php');

global $connexion;

function verif(){
    
    global $connexion;
    $req = "SELECT * FROM users";
    $resultat = mysqli_query($connexion, $req);
    $email = htmlspecialchars($_POST["lemail"]);
    $mdp = htmlspecialchars($_POST["lmdp"]);
    while ($ligne=mysqli_fetch_assoc($resultat)) {
        if($ligne['email'] == $email){
            if(password_verify($mdp, $ligne['password'])){
                session_start();
                $_SESSION['pseudo'] = $ligne['pseudo'];
                $_SESSION['email'] = $ligne['email'];
                $_SESSION['id'] = $ligne['id'];
                $_SESSION['statut_id'] = $ligne['statut_id'];
                return true;
            }
        }
    }
    return false;
}

function login(){
    if(isset($_POST["connexion"])){
        if(!empty($_POST["lemail"]) && !empty($_POST["lmdp"])){
            if(verif()){
                if(isset($_SESSION['page_back'])){
                    $back = $_SESSION['page_back'];
                    header("Location: $back");
                    exit();
                }else{
                    header("Location: index.php");
                    exit();
                }
            }else{
                header("Location: login_signin.php?erreur=email_mdp");
                exit();
            }
        }else{
            header("Location: login_signin.php?erreur=login_vide");
            exit();
        }
    }

}

login();
mysqli_close($connexion);


?>