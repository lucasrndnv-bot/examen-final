<?php
include("fonction.php");

$id_produit = $_POST["id_produit"];
$prix = $_POST["prix_vente"];
$qte = $_POST["quantite_dispo"];
$date = $_POST["date_dispo"];

// membre connecté (exemple)
$id_membre = $_SESSION["id_membre"];

$sql = "INSERT INTO produit_membre
(id_produit,id_membre,prix_vente,quantite_dispo,date_dispo)
VALUES
($id_produit,$id_membre,$prix,$qte,'$date')";

mysqli_query($conn,$sql);

header("location:index.php");
?>