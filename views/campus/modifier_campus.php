<?php   
require_once("../../controller/campus/traitement_campus.php");

$id_campus = $_GET["idm"]; //RECUP DE LA VARIABLE D'URL
$campus = updatecampus($id_campus);

if(isset($_POST["modifier"])){
    $id=$_POST["id"];
    $libelle= htmlspecialchars($_POST["libelle"]);
    $adresse= htmlspecialchars($_POST["adresse"]);
    $annee= htmlspecialchars($_POST["annee"]);
    $connect=getConnexion();
    if($connect){
$sql="UPDATE campus set libelle=?, adresse=?, annee_creation=?  WHERE id_campus=?";
$stm=$connect->prepare($sql);
$stm->execute([$libelle,$adresse,$anne,$id]);
header("location: ../users/tableau_bord.php");
    }else{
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
     <h1>MODIFICATION CAMPUS</h1>
    <div class="ajout">
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $campus[0]["id_campus"] ?>"><br><br>

        <div>
            <label for="">LIBELLE</label>
            <input type="text" name="libelle" id="" value="<?= $campus[0]["libelle"] ?>"><br><br>
        </div>
          <div>
            <label for="">ADRESSE</label>
            <input type="text" name="adresse" id="" value="<?= $campus[0]["adresse"] ?>"><br><br>
        </div>
          <div>
            <label for="">ANNEE CREATION</label>
            <input type="text" name="annee" id="" value="<?= $campus[0]["annee_creation"] ?>"><br><br>
        </div>
         
        <br>
        <div>
            <button type="submit" name="modifier">MODIFIER</button>
        </div>
    </form>
    </div>
</body>

</html>