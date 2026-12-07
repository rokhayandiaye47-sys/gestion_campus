<?php 
require_once("../../controller/users/inscription.php");

$id_users = $_GET["idcm"]; //RECUP DE LA VARIABLE D'URL
$users = update_users($id_users);

if(isset($_POST["modifier"])){
    $id=$_POST["id"];
    $nom = htmlspecialchars($_POST["nom"]);

    $login = htmlspecialchars($_POST["login"]);
    $password = htmlspecialchars($_POST["password"]);
    $type = htmlspecialchars($_POST["type"]);

    $connect=getConnexion();
    if($connect){
$sql="UPDATE users set nom_complet=?, login=?, password=?, type=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$nom,$login,$password,$type,$id]);
header("location: tableau_bord.php");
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
        <a class="action-button" href="tableau_bord.php">&larr; RETOUR</a>
        <a class="action-button deconnexion" href="../../controller/users/deconnexion.php">DECONNEXION</a>
    </nav>
            <div class="ajout1">
            <marquee behavior="" direction="">
<h2>BIENVENUE, GESTION DES CAMPUS</h2>
</marquee>
    </div>
    <h1>MODIFICATION UTILISATEUR</h1>
     <br><br>   
    <div class="ajout">
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $users[0]["id"] ?>"><br><br>

        <div>
            <label for="">NOM</label>
            <input type="text" name="nom" id="" value="<?= $users[0]["nom_complet"] ?>"><br><br>
        </div>
       
          <div>
            <label for="">LOGIN</label>
            <input type="email" name="login" id="" value="<?= $users[0]["login"] ?>"><br><br>
        </div>
          <div>
            <label for="">PASSWORD</label>
            <input type="password" name="password" id="" value="<?= $users[0]["password"] ?>"><br><br>
        </div>
        <br>
        <div>
            <label for="">TYPE</label>
                 <select name="type" id="" value="<?= $users[0]["type"] ?>">
        <option value="">CHOISIR TYPE</option>
         <option value="responsable">RESPONSABLE</option>
        <option value="admin">ADMIN</option>
         <option value="focal">FOCAL</option>

    </select><br><br>
        </div>
        <br>
      
        <br>
        <div>
            <button type="submit" name="modifier">MODIFIER</button>
        </div>
    </form>
    </div>
</body>

</html>