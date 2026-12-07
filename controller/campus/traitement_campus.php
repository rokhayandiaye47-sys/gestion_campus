<?php
require_once(__DIR__."/../../model/connexion.php");

function ajoutcampus($libelle,$adresse,$annee)
{
    $pdo = getConnexion();
    $sql = "INSERT INTO campus(libelle, adresse, annee_creation) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array($libelle, $adresse, $annee));

    if ($stmt) {
        return true;
    } else {
        return false;
    }
}

function getAllcampus()
{
    $pdo = getConnexion();
    $sql = "SELECT * FROM campus";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $campus = $stmt->fetchAll();

    return $campus;
}


function updatecampus($id)
{
    $pdo = getConnexion();
    $sql = "SELECT * FROM campus WHERE id_campus = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array($id));
    $campus = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $campus;
}

if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $pdo=getConnexion();
    if($pdo){
$sql="DELETE FROM campus WHERE id_campus=?";
$stm=$pdo->prepare($sql);
$stm->execute([$id]);
header("location: ../../Views/users/tableau_bord.php");
    }else{
        echo "Erreur avec la base";
    }
}

