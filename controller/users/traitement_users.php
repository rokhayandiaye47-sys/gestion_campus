<?php
require_once "../../model/connexion.php";


function connecter($login,$password, $type){
     $pdo = getConnexion();
       $sql= "SELECT * FROM utilisateur WHERE login=? AND type=?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$login, $type]);
   $utilisateur=null;
   $utilisateur= $stmt->fetch(PDO::FETCH_ASSOC);

   if ($utilisateur && password_verify($password, $utilisateur["password"])) {
   
        return $utilisateur;
    }
return null;

}


?>

