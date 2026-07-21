<?php
function dbconnect()
{
    static $connect = null;

    if ($connect === null) {
        $connect = mysqli_connect('localhost', 'root', '', 'cantine');

        if (!$connect) {
            // Arrête le script et affiche une erreur si la connexion échoue
            die('Erreur de connexion à la base de données : ' . mysqli_connect_error());
        }

        // Optionnel : définir l'encodage des caractères pour gérer les accents (UTF-8 recommandé)
        mysqli_set_charset($connect, 'utf8mb4');
    }

    return $connect;
}
function get_all_lines($sql){
    //echo $sql;
    $req = mysqli_query(dbconnect(),$sql );
    if (!$req) {
        die('Erreur SQL : ' . mysqli_error(dbconnect()));
    }
    $result = array();
    while ($line = mysqli_fetch_assoc($req)) {
        $result[] = $line;
    }
    mysqli_free_result($req);
    return $result;
}

function get_one_line($sql){

    $req = mysqli_query(dbconnect(),$sql );
    if (!$req) {
        die('Erreur SQL : ' . mysqli_error(dbconnect()));
    }
    $result = mysqli_fetch_assoc($req);
    mysqli_free_result($req);
    return $result;
}
function get_all_etu(){
    $sql="select numero_itu from membre";
    return get_all_lines($sql);
}
function login($etu){
    $sql="select numero_itu from membre where numero_itu='$etu'";
    return get_all_lines($sql);
}
function get_id_name($etu){
    $sql="select id_membre,nom from membre where numero_itu='$etu'";
    return get_one_line($sql);
}
function execute_query($sql)
{
    $req = mysqli_query(dbconnect(), $sql);
    if (!$req) {
        die('Erreur SQL : ' . mysqli_error(dbconnect()));
    }
    return $req;
}
function inscription($etu,$nom){
    $sql="insert into membre (numero_itu,nom) values ('$etu','$nom')";
    execute_query($sql);
}
function get_all_produit(){
    $sql="select id_produit_membre,produit.nom as produit , membre.nom as vendeur ,prix_vente , quantite_dispo , date_dispo , sary from produit_membre join produit on produit.id_produit=produit_membre.id_produit join membre on membre.id_membre=produit_membre.id_membre ";
    return get_all_lines($sql);
}
function get_produits(){
    $sql="select * from produit ";
    return get_all_lines($sql) ;
}

function vendre($produit,$membre,$prix,$quantité,$date,$SARY){
    $sql="insert into produit_membre (id_produit,id_membre,prix_vente,quantite_dispo,date_dispo,sary) values ('$produit','$membre','$prix','$quantité','$date','$SARY')";
    execute_query($sql);
}
function get_produit_membre($id){
    $sql="select * from produit_membre where id_produit_membre='$id' ";
    return get_one_line($sql) ;
}
function get_total_ventes($id_membre)
{
    $sql = "select sum(v.quantite * pm.prix_vente) as total from vente v join produit_membre pm on v.id_produit_membre = pm.id_produit_membre where pm.id_membre = '$id_membre' ";

    return get_one_line($sql);
   
}
function get_sary($id_produit){
    $sql = "select sary from produit_membre where id_produit='$id_produit' ";

    return get_one_line($sql);
}
function get_categories(){
    $sql="select * from categorie ";
    return get_all_lines($sql) ;
}


function get_stat_categories()
{
    $sql="select c.id_categorie,c.nom_categorie,count(v.id_vente) as nombre,sum(v.quantite*pm.prix_vente) as total from vente v join produit_membre pm on v.id_produit_membre=pm.id_produit_membre join produit p on pm.id_produit=p.id_produit join categorie c on p.id_categorie=c.id_categorie group by c.id_categorie";

    return get_all_lines($sql);
}
function get_stat_produit($id_categorie)
{
    $sql="select p.id_produit,p.nom,count(v.id_vente) as nombre,sum(v.quantite*pm.prix_vente) as total from vente v join produit_membre pm on v.id_produit_membre=pm.id_produit_membre join produit p on pm.id_produit=p.id_produit where p.id_categorie='$id_categorie' group by p.id_produit";

    return get_all_lines($sql);
}
function get_stat_membre($id_produit)
{
    $sql="select m.id_membre,m.nom,count(v.id_vente) as nombre,sum(v.quantite*pm.prix_vente) as total from vente v join produit_membre pm on v.id_produit_membre=pm.id_produit_membre join membre m on pm.id_membre=m.id_membre where pm.id_produit='$id_produit' group by m.id_membre";

    return get_all_lines($sql);
}
function modifier($id,$prix_ref,$prix_v,$nom_initial,$nom,$date,$dispo){
    $sql="update produit_membre set prix_vente='$prix_v', date_dispo='$date', quantite_dispo='$dispo' where id_produit_membre='$id'";
    execute_query($sql);
    $sql2="update produit set nom='$nom',prix_reference='$prix_ref' where nom='$nom_initial'";
    execute_query($sql2);
}
function ajouter_produit($produit,$membre,$prix,$quantité,$date,$sary){
    $sql="insert into produit_membre (id_produit,id_membre,prix_vente,quantite_dispo,date_dispo,sary) values ('$produit','$membre','$prix','$quantité','$date','$sary')";
    execute_query($sql);
}
function get_produits_membre($id){
    $sql="select id_produit_membre,produit.nom as nom,produit.prix_reference as prix_ref,produit_membre.prix_vente as prix_v,date_dispo as date,quantite_dispo from produit join produit_membre on produit.id_produit=produit_membre.id_produit join membre on produit_membre.id_membre=membre.id_membre where membre.id_membre='$id'";
    return get_all_lines($sql) ;
}
function get_all_produit_filtre()
{
    $sql="select pm.*,p.nom as produit,m.nom as vendeur,pm.sary
    from produit_membre pm
    join produit p on pm.id_produit=p.id_produit
    join membre m on pm.id_membre=m.id_membre
    where 1=1";


    if(!empty($_GET["id_categorie"])){
        $sql.=" and p.id_categorie=".$_GET["id_categorie"];
    }


    if(!empty($_GET["id_produit"])){
        $sql.=" and p.id_produit=".$_GET["id_produit"];
    }


    return get_all_lines($sql);
}
function get_profil($id){
    $sql="select image_profil from membre where id_membre='$id' ";
    return get_one_line($sql) ;
}
?>