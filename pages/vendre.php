<?php
include("fonction.php");

$produits = get_produits();
?>

<!DOCTYPE html>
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
    
    <a href="mes_ventes.php" class="text-white me-4" >
    Mes ventes
</a>
<a href="statistique.php"  class="text-white me-4">
    STATISTIQUE PAR CATEGORIE
</a>
<a href="modif.php"  class="text-white me-4">
    AJOUTER & MODIFIER PRODUIT 
</a>
<a href="login.php"  class="text-white">
    DECONNEXION
</a>
</nav>
<div class="container mt-4">

<h1>Vendre un produit</h1>

<form action="traitement_vendre.php" method="post">

    <label>Produit :</label>
    <select name="id_produit" class="form-select mb-3">
        <?php foreach($produits as $p){ ?>
            <option value="<?= $p["id_produit"] ?>">
                <?= $p["nom"] ?>
            </option>
        <?php } ?>
    </select>


    <label>Prix de vente :</label>
    <input type="number" name="prix_vente" class="form-control mb-3">


    <label>Quantité disponible :</label>
    <input type="number" name="quantite_dispo" class="form-control mb-3">


    <label>Date disponible :</label>
    <input type="date" name="date_dispo" class="form-control mb-3">

    <label>Photos :</label>
    <input type="texte" name="sary" class="form-control mb-3">

    <button class="btn btn-primary">
        Vendre
    </button>

</form>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>