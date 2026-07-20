<?php
include("fonction.php");
session_start();
$nom=$_POST["nom"];
$nom_initial=$_POST["nom_initial"];
$prix_ref=$_POST["prix_ref"];
$prix=$_POST["prix_v"];
$date=$_POST["date"];
$dispo=$_POST["dispo"];
modifier($_SESSION["membre_id"],$prix_ref,$prix,$nom_initial,$nom,$date,$dispo);
header("Location:acceuil.php");


?>