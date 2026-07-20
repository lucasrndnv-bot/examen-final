<?php
include("fonction.php");

$id_categorie = $_GET["id_categorie"];

$produits = get_stat_produit($id_categorie);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">Ventes par produit</h1>

    <div class="card shadow p-3">

        <table class="table table-bordered table-striped">

            <tr class="table-primary">
                <th>Produit</th>
                <th>Nombre de ventes</th>
                <th>Total</th>
            </tr>

            <?php foreach($produits as $p){ ?>

            <tr>

                <td>
                    <a href="produit.php?id_produit=<?php echo $p["id_produit"]; ?>">
                        <?php echo $p["nom"]; ?>
                    </a>
                </td>

                <td>
                    <?php echo $p["nombre"]; ?>
                </td>

                <td>
                    <?php echo $p["total"]; ?> Ar
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>