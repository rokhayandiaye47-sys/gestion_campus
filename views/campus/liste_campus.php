<?php

require_once("../../controller/campus/traitement_campus.php");

$campus = getAllcampus();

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
        <a class="action-button" href="../users/tableau_bord.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>

     <h1> CAMPUS  DISPONIBLES</h1>
    <div class="liste">
    <table border="3">
        <tr>
            <th>ID</th>
            <th>LIBELLE</th>
            <th>ADRESSE</th>
            <th>ANNEE CREATION</th>
            <th>ACTIONS</th>
        </tr>
        <?php foreach ($campus as $campu) { ?>
            <tr>
                <td><?= $campu["id_campus"] ?></td>
                <td><?= $campu["libelle"] ?></td>
                <td><?= $campu["adresse"] ?></td>
                <td><?= $campu["annee_creation"] ?></td>
                <td>
<button class="affiche"><a href="modifier_campus.php?idm=<?= $campu["id_campus"] ?>">MODIFIER</a></button> 
<button class="affiche1"> <a href="../../controller/campus/traitement_campus.php?ids=<?= $campu["id_campus"] ?>">SUPPRIMER</a></button>  
            </td>
            </tr>
        <?php } ?>

    </table>
</div>
</body>

</html>