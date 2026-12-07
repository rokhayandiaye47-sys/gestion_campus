<?php

session_start();
include("inscription_focal.php");

if(isset($_POST["enregistrer"])){
    if(verif() == 0 && verifemail() == 0 && veriftype() == 0){

        $utilisateur = [
             
            "nom" => $_POST["nom"],
            "login" => $_POST["login"],
            "type" => $_POST["type"],
            "password" => password_hash($_POST["password"], PASSWORD_DEFAULT)
        ];

        if(!isset($_SESSION["liste_utilisateur"])){
            $_SESSION["liste_utilisateur"] = [];
        }

        $_SESSION["liste_utilisateur"][] = $utilisateur;

    
        $_SESSION["utilisateur_connecte"] = $utilisateur;

        header("location: ../../views/users/interface_focal.php");
        
    } else {
        header("location: compte.php");
        
    }
}
?>



