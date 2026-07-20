<?php
include("fonction.php");
session_start();
$produits=get_produits_membre($_SESSION["membre_id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>mes produits</h2>
    <?php foreach($produits as $l){?>
        <p>Produit : <?php echo $l["nom"];?></p>
        <p>Prix de reference : <?php echo $l["prix_ref"];?></p>
        <p>Prix de vente : <?php echo $l["prix_v"];?></p>
        <p>Date : <?php echo $l["date"];?></p> 
        <p>Quantite disponible : <?php echo $l["quantite_dispo"];?></p>
        <form action="modifier.php" method="post">
            <input type="hidden" value="<?php echo $l["id_produit_membre"];?>" name="id_produit_membre">
            <input type="hidden" value="<?php echo $l["nom"];?>" name="nom_initial">
            <input type="submit" value="Modifier">
        </form>
    <?php } ?>
    <br>
    <form action="ajouter.php">
        <input type="submit" value="ajouter produit">
    </form>
</body>
</html>