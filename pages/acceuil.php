<?php
include("fonction.php");
session_start();
$id=$_SESSION["membre_id"];

$pro = get_all_produit_filtre();
$cat = get_categories();
$produits = get_produits();
$profil=get_profil($id);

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
<a href="modif.php"  class="text-white me-4">
    AJOUTER & MODIFIER PRODUIT 
</a>
<a href="index.php"  class="text-white">
    DECONNEXION 
</a>
<div class="ms-auto">
    <img src="../images/<?php echo $profil["image_profil"] ?>"
         width="50"
         height="50"
         class="rounded-circle border border-white">
</div>
</nav>

<form method="get" class="card shadow p-4 mb-4">

    <h5 class="mb-3">Filtrer les produits</h5>

    <div class="row">

        <div class="col-md-5">
            <label class="form-label">Catégorie</label>

            <select name="id_categorie" class="form-select">

                <option value="">Toutes les catégories</option>

                <?php foreach($cat as $c){ ?>

                <option value="<?php echo $c["id_categorie"]; ?>">
                    <?php echo $c["nom_categorie"]; ?>
                </option>

                <?php } ?>

            </select>
        </div>


        <div class="col-md-5">

            <label class="form-label">Produit</label>

            <select name="id_produit" class="form-select">

                <option value="">Tous les produits</option>

                <?php foreach($produits as $p){ ?>

                <option value="<?php echo $p["id_produit"]; ?>">
                    <?php echo $p["nom"]; ?>
                </option>

                <?php } ?>

            </select>

        </div>


        <div class="col-md-2 d-flex align-items-end">

            <button class="btn btn-primary w-100">
                
                Filtrer
            </button>

        </div>

    </div>

</form>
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