<?php
include("fonction.php");

$id = $_GET["id_produit_membre"];
$qte = $_GET["quantite"];

// récupérer le stock actuel
$p = get_produit_membre($id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<?php
if($qte <= $p["quantite_dispo"]){

    // enregistrer la vente
    $sql = "INSERT INTO vente(date_vente, heure_vente, id_produit_membre, quantite)
            VALUES(CURDATE(), CURTIME(), $id, $qte)";
    execute_query($sql);

    // diminuer le stock
    $sql2 = "UPDATE produit_membre
             SET quantite_dispo = quantite_dispo - $qte
             WHERE id_produit_membre = $id";
    execute_query($sql2);

    echo "Achat effectué";

}else{
    echo "Quantité insuffisante";?>
    <p><b>Le nombre de stock restant est :</b> <?php echo $p["quantite_dispo"] ?></p> 
  
   <div class="text-center mt-3">

        <form action="acheter.php?id_produit_membre=<?php echo $id ?>&quantite=<?php echo $p["quantite_dispo"] ?>">
            <button type="submit" class="btn btn-primary">
                ACHETER LE RESTE DU STOCK
            </button>
        </form>

    </div>
 <?php }

?><div class="text-center mt-3">
<form action="acceuil.php">
            <button type="submit" class="btn btn-primary">
                RETOUR
            </button>
        </form>
        </div>
</body>
</html>

