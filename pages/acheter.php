<?php
include("fonction.php");

$id = $_POST["id_produit_membre"];
$qte = $_POST["quantite"];

// récupérer le stock actuel
$p = get_produit_membre($id);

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
    echo "Quantité insuffisante";
}

?>
<a href="acceuil.php">RETOUR</a>