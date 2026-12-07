<?php

function getConnexion()
{
    $host = "localhost";
    $dbname = "examenmvc";
    $user = "root";
    $password = "";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    } catch (\Throwable $th) {
        echo "Erreur de connexion !!";
    }

    return $pdo;
}
?>