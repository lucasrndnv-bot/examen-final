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
<h1>ajouter un produit</h1>

<form action="traitement_ajouter.php" method="post">

    <label>Produit :</label>
    <select name="id_produit">
        <?php foreach($produits as $p){ ?>
            <option value="<?= $p["id_produit"] ?>">
                <?= $p["nom"] ?>
            </option>
        <?php } ?>
    </select>


    <label>Prix de vente :</label>
    <input type="number" name="prix_vente">


    <label>Quantité disponible :</label>
    <input type="number" name="quantite_dispo">


    <label>Date disponible :</label>
    <input type="date" name="date_dispo">


    <button >
        ajouter
    </button>

</form>
</body>
</html>