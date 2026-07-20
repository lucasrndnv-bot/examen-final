<?php
include("fonction.php");

$id = $_POST["id_produit_membre"];
$nom = $_POST["nom_initial"];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h2 class="text-center mb-4">Modifier produit</h2>

<form action="traitement_modif.php" method="post">

    <input type="hidden" name="id_produit_membre" value="<?php echo $id; ?>">


    <label class="form-label">Nom</label>
    <input type="text" 
           class="form-control mb-3"
           value="<?php echo $nom; ?>" 
           name="nom">


    <label class="form-label">Prix référence</label>
    <input type="number" 
           class="form-control mb-3"
           name="prix_ref">


    <label class="form-label">Prix vente</label>
    <input type="number" 
           class="form-control mb-3"
           name="prix_v">


    <label class="form-label">Date</label>
    <input type="date" 
           class="form-control mb-3"
           name="date">


    <label class="form-label">Quantité disponible</label>
    <input type="number" 
           class="form-control mb-3"
           name="dispo">


    <div class="form-check mb-3">
        <input type="checkbox" 
               class="form-check-input"
               name="perime"
               value="1">

        <label class="form-check-label">
            Périmé
        </label>
    </div>


    <button type="submit" class="btn btn-primary w-100">
        Valider
    </button>

</form>

</div>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>