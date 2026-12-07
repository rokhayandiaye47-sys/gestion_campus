<?php

require_once("../../controller/users/inscription.php");

$users = getAll_users();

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
    <nav class="page-actions" aria-label="Navigation de page">
        <a class="action-button" href="tableau_bord.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>
            <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div>
    <h1>LISTE DES UTILISATEURS CONNECTES/INSCRITS</h1>
    <div class="liste">
    <table border="3">
        <tr>
            <th>ID</th>
            <th>NOM_COMPLET</th>
            
            <th>LOGIN</th>
             <th>PASSWORD</th>
            <th>TYPE</th>
            <th>ACTIONS</th>
        </tr>

        <?php foreach ($users as $user) { ?>
            <tr>
                <td><?= $user["id"] ?></td>
                <td><?= $user["nom_complet"] ?></td>
                <td><?= $user["login"] ?></td>
                <td><?= $user["password"] ?></td>
                <td><?= $user["type"] ?></td>
                <td>
<button class="affiche"><a href="modifier_users.php?idcm=<?= $user["id"] ?>">MODIFIER</a></button>
 <button class="affiche1"> <a href="../../controller/users/inscription_admin.php?ids=<?= $user["id"] ?>">SUPPRIMER</a></button>  
            </td>
            </tr>
        <?php } ?>

    </table>
</div>
</body>

</html>