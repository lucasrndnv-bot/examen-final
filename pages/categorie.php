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
</head>

<body>

<h1>Ventes par produit</h1>

<table border="1">
<tr>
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

</body>
</html>