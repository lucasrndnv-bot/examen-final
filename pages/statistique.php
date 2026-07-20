<?php
include("fonction.php");

$cat = get_stat_categories();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques</title>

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

    <h1 class="text-center mb-4">Statistiques des ventes</h1>

    <div class="card shadow p-3">

        <table class="table table-bordered table-striped">

            <tr class="table-primary">
                <th>Catégorie</th>
                <th>Nombre de ventes</th>
                <th>Total (Ar)</th>
            </tr>

            <?php foreach($cat as $l){ ?>

            <tr>

                <td>
                    <a href="categorie.php?id_categorie=<?php echo $l["id_categorie"]; ?>">
                        <?php echo $l["nom_categorie"]; ?>
                    </a>
                </td>

                <td>
                    <?php echo $l["nombre"]; ?>
                </td>

                <td>
                    <?php echo $l["total"]; ?> Ar
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>