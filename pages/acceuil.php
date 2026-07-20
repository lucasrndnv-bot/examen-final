<?php 
include("fonction.php");

$pro = get_all_produit();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cantine</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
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
<a href="modif.php"  class="text-white">
    AJOUTER & MODIFIER PRODUIT 
</a>

</nav>
<div class="container mt-4">

    <h1 class="text-center mb-4">CANTINE DE L'ETU</h1>

    <div class="row">

        <?php foreach($pro as $l){ ?>
        

        <div class="col-md-3 mb-4">

            <div class="card p-3 shadow">
                <img src="../images/<?php echo $l["sary"] ?>" width="200" height="200" >
                <h5><?php echo $l["produit"]; ?></h5>

                <p><b>Vendeur :</b> <?php echo $l["vendeur"]; ?></p>

                <p><b>Prix :</b> <?php echo $l["prix_vente"]; ?> Ar</p>

                <p><b>Disponible :</b> <?php echo $l["quantite_dispo"]; ?></p>

                <form action="acheter.php" method="post">

                    <input type="hidden" name="id_produit_membre" value="<?php echo $l["id_produit_membre"]; ?>">

                    <input type="number" name="quantite" class="form-control mb-2" placeholder="Quantité">

                    <input type="submit" value="Acheter" class="btn btn-primary w-100">

                </form>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>