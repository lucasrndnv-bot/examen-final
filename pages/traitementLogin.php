<?php
session_start();
include("fonction.php");

$etu = $_GET["etu"];

$sql = "SELECT * FROM membre WHERE numero_itu='$etu'";

$membre = get_all_lines($sql);


if(count($membre) == 1){

    $_SESSION["membre_id"] = $membre[0]["id_membre"];
    $_SESSION["nom"] = $membre[0]["nom"];

    header("Location: acceuil.php");
    exit;

}else{

    header("Location: inscription.php?etu=".$etu);
    exit;

}

?>