<?php
include("fonction.php");
$etu=$_GET["etu"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>remplir le nom</h2>
    <form action="traitementInsc.php" method="get">
    <p>nom <input type="text" name="nom"></p>
    <input type="hidden" value="<?php echo $etu;?>" name="etu">
    <input type="submit" value="se connecter">
    </form>
</body>
</html>