<?php
include("fonction.php");

$id_produit = $_GET["id_produit"];

$membres = get_stat_membre($id_produit);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ventes par membre</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">Ventes par membre</h1>

    <div class="card shadow p-3">

        <table class="table table-bordered table-striped">

            <tr class="table-primary">
                <th>Membre</th>
                <th>Nombre de ventes</th>
                <th>Total</th>
            </tr>

            <?php foreach($membres as $m){ ?>

            <tr>

                <td>
                    <?php echo $m["nom"]; ?>
                </td>

                <td>
                    <?php echo $m["nombre"]; ?>
                </td>

                <td>
                    <?php echo $m["total"]; ?> Ar
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>