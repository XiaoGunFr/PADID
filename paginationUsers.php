<?php
require_once('connect_base.php');
require_once('convertIdName.php');

global $connexion;

if(isset($_GET['page']) && !empty($_GET['page'])){
    $pageActuel = (int) strip_tags($_GET['page']);
}else{
    $pageActuel = 1;
}


$nb_total1 = "SELECT COUNT(*) FROM commentaire_users WHERE user_id_by=".$_SESSION['id'];
$nb_total2 = "SELECT COUNT(*) FROM commentaire_users WHERE user_id_for=".$_SESSION['id'];

$res1 = mysqli_query($connexion, $nb_total1);
$res2 = mysqli_query($connexion, $nb_total2);
$nb_commentaire = mysqli_fetch_array($res1)[0] + mysqli_fetch_array($res2)[0];


$parPage = 2;
$nbpages = ceil($nb_commentaire/$parPage);
$premier = ($pageActuel-1)*$parPage;

$liste_base = "SELECT * FROM commentaire_users WHERE user_id_by=".$_SESSION['id']." UNION ALL SELECT * FROM commentaire_users WHERE user_id_for=".$_SESSION['id']." ORDER BY date DESC LIMIT $premier, $parPage";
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
    <title>Profile</title>
    <link rel="stylesheet" href="css/pagination.css">
    <link rel="stylesheet" href="css/header.css">
</head>
<body>
    <section class="col-12">
        <h1>Profile de <?php echo $_SESSION['pseudo'] ?></h1>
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
                        <td><?php if(idUser($resultat['user_id_for']) != null){
                            echo idUser($resultat['user_id_for']);}else{
                            echo idTeam($resultat['team_id_for']);   
                            } ?></td>
                        <td><?php echo $resultat['note']."/5" ?></td>
                        <td><?php echo $resultat['commentaire'] ?></td>
                        <td><?php echo $resultat['date'] ?></td>
                        <?php if($_SESSION['pseudo'] == htmlspecialchars($_GET['users'])){
                            if(idUserBis($resultat['user_id_by']) == $_SESSION['pseudo']){
                                $res1 = $resultat['id'];
                                echo('<td><a href="delete_comm.php?id='.$res1.'"</a> delete </td>');
                            }
                        } ?>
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
</html>