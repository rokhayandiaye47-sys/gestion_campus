<?php  
require_once("../../controller/materiel/traitement_materiel.php");

$id_materiel = $_GET["idm"]; 
$materiel = update_materiel($id_materiel);

if(isset($_POST["modifier"])){
    $id=$_POST["id"];
    $nom = htmlspecialchars($_POST["nom"]);
    $etat= htmlspecialchars($_POST["etat"]);
    $type = htmlspecialchars($_POST["type"]);
 
    $connect=getConnexion();
    if($connect){
$sql="UPDATE set nom=?, etat=?, type=? WHERE id_mat=?";
$stm=$connect->prepare($sql);
$stm->execute([$nom,$etat,$type,$id]);
header("location: ../users/interface_utilisateur.php");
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
        <a class="action-button" href="../users/interface_utilisateur.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>
                <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div>
         <h1>MODIFICATION MATERIEL</h1>

    <div class="ajout">
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $materiel[0]["id_mat"] ?>"><br><br>

        <div>
            <label for="">NOM</label>
            <input type="text" name="nom" id="" value="<?= $materiel[0]["nom"] ?>"><br><br>
        </div>
          <div>
            <label for="">ETAT</label>
            <input type="text" name="etat" id="" value="<?= $materiel[0]["etat"] ?>"><br><br>
        </div>
          <div>
            <label for="">TYPE</label>
                <select name="type" id="" value="<?= $materiel[0]["type"] ?>">
        <option value="">CHOISIR TYPE</option>
         <option value="">ORDINATEUR</option>
        <option value="">TABLE</option>
         <option value="">MARQUEUR</option>

    </select><br><br>
        </div>
        

        <br>
        <div>
            <button type="submit" name="modifier">MODIFIER</button>
        </div>
    </form>
    </div>
</body>

</html>