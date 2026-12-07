<?php
require_once "../../model/connexion.php";

 function veriftype(){
    if(isset($_POST["type"]) && !empty($_POST["type"])){
    $type=$_POST["type"];
    if($type=="focal"){
        return 0;
    }else{
        return 1;
    }
 
 }else{
      header("location: ../../views/users/utilisateur_focal.php");
 }
 }
function verif(){
if(isset($_POST["password"])&&!empty($_POST["password"])){
 $motpass=$_POST["password"];
$password="/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@#!]).{8,}/";
        if(preg_match($password,$motpass)){

    return 0;
} else {
   return 1;
}
}else{
     header("location: ../../views/users/utilisateur_focal.php");
}
}
function verifemail(){
  if(isset($_POST["login"]) && !empty($_POST["login"])){
  $login=$_POST["login"];
    $taillelogin= strlen($login);
    $finlogin= substr($login,$taillelogin-4,10);
    if($finlogin == ".com")
    {
        return 0;
    }else {
        return 1;
    }

}else{
    header("location: ../../views/users/utilisateur_focal.php");

}
}

function ajout_users($nom, $login, $password, $type){

 if (verif() == 0 && verifemail() == 0 && veriftype()== 0) {
    $pdo = getConnexion();
    $sql = "INSERT INTO utilisateur(login,password,nom_complet,type) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array($nom, $login,$password, $type));

    if ($stmt) {
        return true;
    } else {
        return false;
    }
}
}


function getAll_users()
{
    $pdo = getConnexion();
    $sql = "SELECT * FROM utilisateur";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $utilisateurs = $stmt->fetchAll();

    return $utilisateurs;
}


function update_users($id)
{
    $pdo = getConnexion();
    $sql = "SELECT * FROM utilisateur WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array($id));
    $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $utilisateurs;
}

if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $connect=getConnexion();
    if($connect){
$sql="DELETE FROM utilisateur WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location: ../../Views/users/interface_focal.php");
    }else{
        echo "Erreur avec la base";
    }
}
?>









