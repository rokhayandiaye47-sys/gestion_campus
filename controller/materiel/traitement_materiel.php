<?php
session_start();
require_once __DIR__."/../../model/connexion.php";



function ajout_materiel($id,$nom,$etat,$type){

    $pdo = getConnexion();
    $sql = "INSERT INTO materiel(id_mat,nom,etat,type) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array($id,$nom,$etat,$type));

    if ($stmt) {
        return true;
    } else {
        return false;
    }
}




function getAll_materiel()
{
    $pdo = getConnexion();
    $sql = "SELECT * FROM materiel";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $materiels = $stmt->fetchAll();

    return $materiels;
}


function update_materiel($id)
{
    $pdo = getConnexion();
    $sql = "SELECT * FROM materiel WHERE id_mat = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array($id));
    $materiel = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $materiel;
}

if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $connect=getConnexion();
    if($connect){
$sql="DELETE FROM materiel WHERE id_mat=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location: ../../Views/users/interface_utilisateur.php");
    }else{
        echo "Erreur avec la base";
    }
}

?>
