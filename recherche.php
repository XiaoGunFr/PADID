<?php
require_once('connect_base.php');

if(isset($_GET['page']) && !empty($_GET['page'])){
    $pageActuel = (int) strip_tags($_GET['page']);
}else{
    $pageActuel = 1;
}

$value = htmlspecialchars($_GET['type']);
$research = htmlspecialchars($_GET['s']);



if($value == "team"){
    $wsearch = "team";
    $tabSearch = "name";
}elseif($value == "player"){
    $wsearch = "users_pro";
    $tabSearch = "pseudo";
}

$nb_total = "SELECT COUNT(*) FROM $wsearch WHERE $tabSearch LIKE '%$research%'";
$res = mysqli_query($connexion, $nb_total);
$nb_commentaire = mysqli_fetch_array($res)[0];

$parPage = 2;
$nbpages = ceil($nb_commentaire/$parPage);
$premier = ($pageActuel-1)*$parPage;

$liste_base = "SELECT * FROM $wsearch WHERE $tabSearch LIKE '%$research%' LIMIT $premier, $parPage";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche</title>
    <link rel="stylesheet" href="css/pagination.css">
</head>
<body>
    <?php include('header.php'); ?>

<section class="col-12">
    <h1>Résultat</h1>
    <table class="table">
        <thead>
            <th>Nom</th>
        </thead>
        <tbody>
            <?php
            while($resultat = mysqli_fetch_array($res)){
            ?>
                <tr><?php if($value == "team"){
                    echo "<td> <a href=./profil.php?team=".$resultat['id'].">".$resultat[$tabSearch]."</a></td>";
                }elseif($value == "player"){
                    echo "<td> <a href=./profil.php?player=".$resultat['users_id'].">".$resultat[$tabSearch]."</a></td>";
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
    <?php include('footer.php'); ?>
</body>
<script src="../js/header.js"></script>
</html>