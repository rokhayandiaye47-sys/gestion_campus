<?php  

require_once("../../controller/materiel/traitement_materiel.php");

$materiels = getAll_materiel();
$connect=getConnexion();
if($connect){
$sql="SELECT * FROM materiel";
$stm=$connect->query($sql);
$materiel=$stm->fetchAll();
$nbmateriel=count($materiel);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des campus</title>
    <link rel="stylesheet" href="../../public/ajout.css?v=2">
</head>

<body>
                   <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div>
    <nav class="page-actions" aria-label="Navigation de page">
        <a class="action-button" href="../users/interface_utilisateur.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>

  <h1>SOMMAIRE MATERIELS</h1>
    <div class="liste">
<table border=5>
<tr>
    <td>Nombres materiels </td>
    <th><?php echo $nbmateriel?></th>

</tr>

</table>
    </div>
<h1>LISTES MATERIELS</h1>

<div class="liste">
    <table border="3">
        <tr>
            <th>ID</th>
            <th>NOM</th>
             <th>ETAT</th>
             <th>TYPE</th>
             <th>ACTION</th>
    
        </tr>
        <?php foreach ($materiels as $materiel) { ?>
            <tr>
                <td><?= $materiel["id_mat"] ?></td>
                <td><?= $materiel["nom"] ?></td>
                <td><?= $materiel["etat"] ?></td>
                <td><?= $materiel["type"] ?></td>
               <td>
<button class="affiche"><a href="modifier_materiel.php?idm=<?= $materiel["id_mat"] ?>">MODIFIER</a></button>
<button class="affiche1"> <a href="../../controller/materiel/traitement_materiel.php?ids=<?= $materiel["id_mat"] ?>">SUPPRIMER</a></button>  
        

                </td>         
            </tr>
        <?php } ?>

    </table>
</div>
</body>

</html>