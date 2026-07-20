<?php
include("fonction.php");
session_start();

$produits = get_produits_membre($_SESSION["membre_id"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes produits</title>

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

    <a href="mes_ventes.php"  class="text-white me-4">
    Mes ventes
</a>

<a href="statistique.php"  class="text-white me-4">
    STATISTIQUE PAR CATEGORIE
</a>
<a href="modif.php"  class="text-white me-4">
    AJOUTER & MODIFIER PRODUIT 
</a>
<a href="index.php"  class="text-white">
    DECONNEXION
</a>
</nav>
<div class="container mt-5">

    <h2 class="text-center mb-4">Mes produits</h2>

    <div class="row">

    <?php foreach($produits as $l){ ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow p-3">

                <h5 class="text-center">
                    <?php echo $l["nom"]; ?>
                </h5>

                <p><b>Prix de référence :</b> 
                    <?php echo $l["prix_ref"]; ?> Ar
                </p>

                <p><b>Prix de vente :</b> 
                    <?php echo $l["prix_v"]; ?> Ar
                </p>

                <p><b>Date :</b> 
                    <?php echo $l["date"]; ?>
                </p>

                <p><b>Quantité disponible :</b> 
                    <?php echo $l["quantite_dispo"]; ?>
                </p>

                <form action="modifier.php" method="post">

                    <input type="hidden" 
                    value="<?php echo $l["id_produit_membre"];?>" 
                    name="id_produit_membre">

                    <input type="hidden" 
                    value="<?php echo $l["nom"];?>" 
                    name="nom_initial">

                    <button type="submit" class="btn btn-warning w-100">
                        Modifier
                    </button>

                </form>

            </div>

        </div>

    <?php } ?>

    </div>

    <div class="text-center mt-3">

        <form action="ajouter.php">
            <button type="submit" class="btn btn-primary">
                Ajouter produit
            </button>
        </form>

    </div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>