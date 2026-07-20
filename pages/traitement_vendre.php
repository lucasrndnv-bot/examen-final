<?php
session_start();
include("fonction.php");

$id_produit = $_POST["id_produit"];
$prix = $_POST["prix_vente"];
$qte = $_POST["quantite_dispo"];
$date = $_POST["date_dispo"];
$id_membre=$_SESSION["membre_id"];
//vendre($id_produit,$id_membre,$prix,$qte,$date);
echo $id_membre ;



//header("location:acceuil.php");
?>