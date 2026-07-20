<?php
include("fonction.php");

$cat = get_stat_categories();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques</title>
</head>

<body>

<h1>Statistiques des ventes</h1>

<table border="1">
<tr>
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

</body>
</html>