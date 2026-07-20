<?php
include("fonction.php");
$produits = get_produits();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter produit</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2 class="text-center mb-4">Ajouter un produit</h2>

        <form action="traitement_ajouter.php" method="post">

            <label class="form-label">Produit :</label>
            <select name="id_produit" class="form-select mb-3">

                <?php foreach($produits as $p){ ?>
                    <option value="<?= $p["id_produit"] ?>">
                        <?= $p["nom"] ?>
                    </option>
                <?php } ?>

            </select>


            <label class="form-label">Prix de vente :</label>
            <input type="number" name="prix_vente" class="form-control mb-3">


            <label class="form-label">Quantité disponible :</label>
            <input type="number" name="quantite_dispo" class="form-control mb-3">


            <label class="form-label">Date disponible :</label>
            <input type="date" name="date_dispo" class="form-control mb-3">

            <label>Photos :</label>
            <input type="texte" name="sary" class="form-control mb-3">
            
            <button type="submit" class="btn btn-primary w-100">
                Ajouter
            </button>

        </form>

    </div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>