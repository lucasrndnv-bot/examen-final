<?php
include("fonction.php");

$produits = get_produits();
?>

<!DOCTYPE html>
<<<<<<< Updated upstream
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vendre</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">
<nav class="navbar navbar-expand bg-primary p-3">
    <a href="acceuil.php" class="text-white me-4">
        Accueil
    </a>

    <a href="vendre.php" class="text-white me-4">
        Vendre
    </a>
    
    <a href="mes_ventes.php" class="text-white" >
    Mes ventes
</a>
</nav>
<div class="container mt-4">
=======
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
>>>>>>> Stashed changes

<h1>Vendre un produit</h1>

<form action="traitement_vendre.php" method="post">

<<<<<<< Updated upstream
    <label>Produit :</label>
    <select name="id_produit" class="form-select mb-3">
=======
    Produit :
    <select name="id_produit">
>>>>>>> Stashed changes
        <?php foreach($produits as $p){ ?>
            <option value="<?= $p["id_produit"] ?>">
                <?= $p["nom"] ?>
            </option>
        <?php } ?>
    </select>
<<<<<<< Updated upstream


    <label>Prix de vente :</label>
    <input type="number" name="prix_vente" class="form-control mb-3">


    <label>Quantité disponible :</label>
    <input type="number" name="quantite_dispo" class="form-control mb-3">


    <label>Date disponible :</label>
    <input type="date" name="date_dispo" class="form-control mb-3">


    <button class="btn btn-primary">
        Vendre
    </button>

</form>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

=======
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
>>>>>>> Stashed changes
</body>
</html>