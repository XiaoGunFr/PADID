<?php
require_once('convertIdName.php');

$_SESSION['page_back'] = $_SERVER['REQUEST_URI'];

if(isset($_GET['page']) && !empty($_GET['page'])){
    $pageActuel = (int) strip_tags($_GET['page']);
}else{
    $pageActuel = 1;
}

if(isset($_GET['player']) && !empty($_GET['player'])){   
    $mode = "player";
    $game = strip_tags($_GET['player']);
    $calc2 = "user_id_for";
}elseif(isset($_GET['team']) && !empty($_GET['team'])){
    $mode = "team";
    $game = strip_tags($_GET['team']);
    $calc2 = "team_id_for";
}

$wsearch = "commentaire_users";


$nb_total = "SELECT COUNT(*) FROM $wsearch WHERE $calc2 ='$game'";
$nb_total2 = "SELECT COUNT(*) FROM $wsearch WHERE user_id_by ='$game'";
$res = mysqli_query($connexion, $nb_total);
$res2 = mysqli_query($connexion, $nb_total2);
$nb_commentaire = mysqli_fetch_array($res)[0] + mysqli_fetch_array($res2)[0];

$parPage = 2;
$nbpages = ceil($nb_commentaire/$parPage);
$premier = ($pageActuel-1)*$parPage;

$liste_base = "SELECT * FROM $wsearch WHERE user_id_for='$game' UNION ALL SELECT * FROM $wsearch WHERE team_id_for='$game' ORDER BY date DESC LIMIT $premier, $parPage";
$res = mysqli_query($connexion, $liste_base);

?>

<?php
function url($pageCal){
    if(!isset($_GET['page'])){
        return $_SERVER['REQUEST_URI']."&page=$pageCal";
    }else{
        return preg_replace("#&page=.*#", "&page=$pageCal", $_SERVER['REQUEST_URI']);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="css/pagination.css">
    <link rel="stylesheet" href="css/header.css">
</head>
<body>
    <section class="col-12">
        <h1>Profile de <?php if($mode == "player"){
            echo idUser($game);
        }else{
            echo idTeam($game);
        }  ?></h1>
        <table class="table">
            <thead>
                <th>De</th>
                <th>Pour</th>
                <th>Note</th>
                <th>Commentaire</th>
                <th>Date</th>
            </thead>
            <tbody>
                <?php
                while($resultat = mysqli_fetch_assoc($res)){
                ?>
                    <tr>
                        <td><?php echo idUserBis($resultat['user_id_by']); ?></td>
                        <td><?php if($mode == "team"){
                            echo idTeam($resultat['team_id_for']);
                        }elseif($mode == "player"){
                            echo idUser($resultat['user_id_for']);
                        } ?></td>
                        <td><?php echo $resultat['note']."/5" ?></td>
                        <td><?php echo $resultat['commentaire'] ?></td>
                        <td><?php echo $resultat['date'] ?></td>
                        <?php 
                            if((isset($_SESSION['statut_id']) && $_SESSION['statut_id'] == 3)){
                                $res1 = $resultat['id'];
                                echo('<td><a href="delete_comm.php?id='.$res1.'"</a> delete </td>');
                            }
                        ?>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </section>

    <nav>
        <div class="pagination">
            <div class="page-item">
                <?php if($pageActuel > 1){
                echo ('<a href="'.url($pageActuel - 1).'" class="page-link">Précédente</a>');
                } ?>
            </div>
            <?php for($page = 1; $page <= $nbpages; $page++): ?>
                <div class="page-item <?= ($pageActuel == $page)?>">
                    <a href="<?= url($page) ?>" class="page-link"><?= $page ?></a>
                </div>
            <?php endfor ?>
            <div class="page-item">
                <?php if($pageActuel < $nbpages){
                echo ('<a href="'.url($pageActuel + 1).'" class="page-link">Suivante</a>');
                } ?>
            </div>
        </div>
    </nav>
</body>
<script src="js/header.js"></script>
</html>