<?php

require_once("../../controller/campus/traitement_campus.php");
//EXTRACTION DES INFOS
if (isset($_POST["enregistrer"])) {
    $libelle = $_POST["libelle"];
    $adresse= $_POST["adresse"];
    $annee= $_POST["annee"];

    if (ajoutcampus($libelle, $adresse, $annee)) {
        header("location: ../users/tableau_bord.php");
    } else {
        echo "Erreur avec la base";
    }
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
    <nav class="page-actions" aria-label="Navigation de page">
        <a class="action-button" href="../users/tableau_bord.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>
          <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div> 
<h1> AJOUT DE CAMPUS</h1>
      <div class="ajout">
    <form action="" method="post">
        
        <label for="">LIBELLE</label>
    <input type="text" name="libelle" required><br><br>
         <label for="">ADRESSE</label>
    <input type="text" name="adresse" required><br><br>
        <label for="">ANNEE CREATION</label>
    <input type="number" name="annee" required><br><br>

   
    <button type="submit" name="enregistrer">SE CONNECTER</button> 

</div>
    </form>
</body>
</html>