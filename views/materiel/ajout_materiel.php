<?php

require_once("../../controller/materiel/traitement_materiel.php");
if (isset($_POST["enregistrer"])) {
    $id=$_POST["id"];
    $nom = $_POST["nom"];
    $etat = $_POST["etat"];
    $type= $_POST["type"];
    


    if (ajout_materiel($id,$nom,$etat,$type)) {
        header("location: ../users/interface_utilisateur.php");
    } else {
        header("location: ajout_materiel.php");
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
        <a class="action-button" href="../users/interface_utilisateur.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>
            <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div>
    <h1>AJOUT DE MATERIEL</h1>
    <div class="ajout">
     <form action="" method="post">
 <form action="" method="post">
    <label for="">ID</label>
    <input type="text" name="id"><br><br>
    <label for="">NOM</label>
    <input type="text" name="nom"><br><br>

     <label for="">ETAT</label>
    <input type="text" name="etat" ><br><br>

      <label for="">TYPE</label>
     <select name="type" id="">
        <option value="">CHOISIR TYPE</option>
         <option value="">ORDINATEUR</option>
        <option value="">TABLE</option>
         <option value="">MARQUEUR</option>

    </select><br><br>
    <button type="submit" name="enregistrer">AJOUTER MATERIEL</button>

  </form> 
    </div>
  
</body>
</html>