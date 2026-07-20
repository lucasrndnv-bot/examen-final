<?php
include("fonction.php");
$etu=$_GET["etu"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Remplir le nom</h2>

    <form action="traitemenInsc.php" method="get">

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control">
        </div>

        <input type="hidden" value="<?php echo $etu; ?>" name="etu">

        <input type="submit" value="Se connecter" class="btn btn-primary">

    </form>

</div>

</body>
</html>