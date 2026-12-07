<?php
require_once "../../controller/users/traitement_users.php";
session_start();
if(isset($_POST["connecter"])){
   $login=htmlspecialchars($_POST["login"]);
      $password=$_POST["password"];
      $type=htmlspecialchars($_POST["type"]);

   $utilisateur= connecter($login, $password, $type);


      if($utilisateur!=null){
        $_SESSION["id"]=$utilisateur["id"];  
        $_SESSION["nom"]=$utilisateur["nom"];
        $_SESSION["login"]=$utilisateur["login"];
        $_SESSION["type"]=$utilisateur["type"];
if($utilisateur["type"]=="admin"){
    header("location: tableau_bord.php");
}else if($utilisateur["type"]=="responsable"){
    header("location: interface_utilisateur.php");
      }else{
          header("location: interface_focal.php");
  
      }
}else{
    header("location: login.php");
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
<h2>CONNECTEZ-VOUS A LA GESTION DES CAMPUS</h2>
 </marquee>
 <button><a href="../../public/compte.php">CREER UN COMPTE</a></button>
    </div>
    <h1>CONNEXION</h1>
          <div class="ajout">

    <form action="" method="post">
        <label for="">EMAIL</label>
        <input type="text" name="login" required>
        <p>Le login doit se terminer par .com</p>
         <label for="">PASSWORD</label>
        <input type="password" name="password" required>
    <p>8 caractères minimum:<br>chiffre, majuscule, minuscule <br> @ ou ! ou # </p>
  <label for="">TYPE</label>
    <select name="type" id="">
        <option value="">CHOISIR TYPE</option>
         <option value="responsable">RESPONSABLE</option>
          <option value="focal">FOCAL</option>
        <option value="admin">ADMIN</option>
    </select><br><br>
        <button  type="submit" name="connecter">SE CONNECTER</button><br><br>
    </form>
</div>

</body>
</html>