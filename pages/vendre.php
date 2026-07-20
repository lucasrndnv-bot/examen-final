<?php
include("fonction.php");

$produits = get_produits();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Vendre un produit</h1>

<form action="traitement_vendre.php" method="post">

    Produit :
    <select name="id_produit">
        <?php foreach($produits as $p){ ?>
            <option value="<?= $p["id_produit"] ?>">
                <?= $p["nom"] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Prix de vente :
    <input type="number" name="prix_vente">
    <br><br>

    Quantité disponible :
    <input type="number" name="quantite_dispo">
    <br><br>

    Date disponible :
    <input type="date" name="date_dispo">
    <br><br>

    <button type="submit">Vendre</button>

</form>
</body>
</html>
