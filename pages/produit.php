<?php
include("fonction.php");

$id_produit = $_GET["id_produit"];

$membres = get_stat_membre($id_produit);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Membres</title>
</head>

<body>

<h1>Ventes par membre</h1>

<table border="1">

<tr>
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

</body>
</html>