<?php
session_start();
include("fonction.php");

$id = $_SESSION["membre_id"];

$total = get_total_ventes($id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes ventes</title>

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
    
    <a href="mes_ventes.php" class="text-white me-4" >
    Mes ventes
</a>
<a href="statistique.php"  class="text-white me-4">
    STATISTIQUE PAR CATEGORIE
</a>
<a href="modif.php"  class="text-white me-4">
    AJOUTER & MODIFIER PRODUIT 
</a>
<a href="login.php"  class="text-white">
    DECONNEXION
</a>
</nav>
<div class="container mt-4">

    <h2>Mes ventes</h2>

    <div class="card p-3 mt-3">
        <h4>
            Total des ventes :
            <?= $total["total"] ?? 0?> Ar
        </h4>
    </div>

</div>

</body>
</html>