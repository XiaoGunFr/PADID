<?php
$_SESSION['page_back'] = $_SERVER['REQUEST_URI'];

    $string = $_SERVER['REQUEST_URI'];
    if(strpos($string, "player")){
        $tem = $_GET['player'];
        $t = "player";
    }elseif(strpos($string, "team")){
        $tem = $_GET['team'];
        $t = "team";    
    }   

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page commentaire</title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>

<div class="commentaire">
    <form action="transfert.php" method="post">
        <textarea name="<?php echo $t; ?>" id="<?php echo $t; ?>" cols="30" rows="10" hidden><?php echo $tem; ?> </textarea>
        <p>Votre commentaire :</p>
        <textarea name="commentaire" id="commentaire" cols="30" rows="10" ></textarea>
        <p>Note (0-5):</p>
        <input class="notes" type="number" name="note" id="note" min="0" max="5">
        <input class="env" type="submit" value="Envoyer">
    </form>
</div>

</body>
</html>