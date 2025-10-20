<?php

function commentaire(){
    if(!empty($_SESSION['id']) && !isset($_GET['users'])){
        echo '
            <div class="com">
            <button onclick="cacher()">Page commentaire</button>
            <div id="info" class="dropdownCtt">
                ';
        include_once('commentaire.php');
        echo '</div></div>';
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="css/profil.css">
    <link rel="stylesheet" href="css/header.css">
</head>
<body>
<?php include_once('header.php'); ?>
<?php if(!isset($_GET['users'])){include_once('description.php'); }?>

<?php commentaire(); ?>

<div class="element">
    <?php
    if(!isset($_GET['users'])){
        include_once('pagination.php');
    }else{
        include_once('paginationUsers.php');
    }
    ?>
</div>

<?php include('footer.php'); ?>


</body>
<script src="js/header.js"></script>
<script>
    function cacher() {
        var x = document.getElementById("info");
        if (x.style.display === "none") {
            x.style.display = "block";
        } else {
            x.style.display = "none";
        }
    }
</script>
</html>