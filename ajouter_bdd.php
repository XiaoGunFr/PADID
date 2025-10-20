<?php
    require_once('connect_base.php');

    global $connexion;

    function validate(){
        global $connexion;
        if(isset($_POST["inscrire"])){
            if(!empty($_POST["pseudo"]) && !empty($_POST["email"]) && !empty($_POST["mdp"]) && !empty($_POST["confmdp"])){
                $pseudo = htmlspecialchars($_POST["pseudo"]);
                $email = htmlspecialchars($_POST["email"]);
                if(filter_var($email, FILTER_VALIDATE_EMAIL)){
                    if(htmlspecialchars($_POST["mdp"]) == htmlspecialchars($_POST["confmdp"])){
                        if((mysqli_num_rows(mysqli_query($connexion, "SELECT pseudo FROM users WHERE pseudo='$pseudo'"))>=1) || (mysqli_num_rows(mysqli_query($connexion, "SELECT pseudo FROM users_pro WHERE pseudo='$pseudo'"))>=1)){
                            header("Location: login_signin.php?erreur=pseudo_used");
                            return false;
                        }
                        if(mysqli_num_rows(mysqli_query($connexion, "SELECT email FROM users WHERE email='$email'"))>=1){
                            header("Location: login_signin.php?erreur=email_used");
                            return false;
                        }
                        return true;
                    }
                    return header("Location: login_signin.php?erreur=mdp");
                }
                return header("Location: login_signin.php?erreur=email_not_validate");
            }
            return header("Location: login_signin.php?erreur=vide"); 
        }
    }

    if(validate()){
        $password = mysqli_real_escape_string($connexion, password_hash($_POST["mdp"], PASSWORD_DEFAULT));
        $pseudo = mysqli_real_escape_string($connexion, $_POST["pseudo"]);
        $email = mysqli_real_escape_string($connexion, $_POST["email"]);
        $req = "INSERT INTO users (pseudo, email, password) VALUES ('$pseudo', '$email', '$password')";
        mysqli_query($connexion, $req);
        return header("Location: login_signin.php");
    }
?>
