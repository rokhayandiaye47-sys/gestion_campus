<?php

require_once("../../controller/users/inscription_focal.php");
//EXTRACTION DES INFOS
if (isset($_POST["enregistrer"])) {
    $nom = $_POST["nom"];
    $login= $_POST["login"];
     $pass= $_POST["password"];
    $type= $_POST["type"];
  $password = password_hash($pass, PASSWORD_DEFAULT);


    if (ajout_users($nom, $login,$password, $type)) {
        header("location: interface_focal.php");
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
        <a class="action-button" href="../../public/compte.php">&larr; RETOUR</a>
    </nav>
            <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div>
     <h1>S'INSCRIRE</h1>
      <div class="ajout">
    <form action="" method="post">
        
        <label for="">NOM COMPLET</label>
    <input type="text" name="nom" required><br><br>
        <label for="">LOGIN</label>
    <input type="email" name="login" required>
    <p>Le login doit se terminer par .com</p>
        <label for="">PASSWORD</label>
    <input type="password" name="password" required>
    <p>8 caractères minimum:<br>chiffre, majuscule, minuscule <br> @ ou ! ou # </p>
    <label for="">TYPE</label>
        <select name="type" id="">
        <option value="">CHOISIR TYPE</option>
         <option value="responsable">RESPONSABLE</option>
        <option value="admin">ADMIN</option>
         <option value="focal">FOCAL</option>

    </select><br><br>
    <button type="submit" name="enregistrer">SE CONNECTER</button> 

</div>
    </form>
</body>
</html>