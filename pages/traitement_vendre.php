<?php
session_start();
include("fonction.php");

$id_produit = $_POST["id_produit"];
$prix = $_POST["prix_vente"];
$qte = $_POST["quantite_dispo"];
$date = $_POST["date_dispo"];
$id_membre=$_SESSION["membre_id"];
if(empty($_POST["sary"])){
$s=get_sary($id_produit);
$sary=$s["sary"];

}
else {
    $sary= $_POST["sary"];
    
}

vendre($id_produit,$id_membre,$prix,$qte,$date,$sary);
    header("location:acceuil.php");
    exit ;

?>