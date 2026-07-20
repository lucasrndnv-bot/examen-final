<?php
include("fonction.php");
$id=$_POST["id_produit_membre"];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>modifier</h2>
    <form action="traitement_modif.php" method="post">
        <p>nom<input type="text" name="nom"></p>
        <p>p r<input type="int" name="prix_ref"></p>
        <p>p<input type="int" name="prix_v"></p>
        <p>date<input type="date" name="date"></p>
        <p>dispo<input type="number" name="dispo"></p>
        <p><input type="hidden" value="<?php echo $_POST["nom_initial"];?>" name="nom_initial"></p>
        <p>perime <input type="checkbox"></p>
        <p><input type="submit" value="valider"></p>
    </form>
</body>
</html>