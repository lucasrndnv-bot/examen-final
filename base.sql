DROP DATABASE IF EXISTS cantine ;
create database cantine ;
use cantine ;
CREATE TABLE membre (
    id_membre      INT ,
    nom VARCHAR(20) ,
    numero_itu VARCHAR(10),
    image_profil VARCHAR(10)
);

CREATE TABLE categorie (
    id_categorie int ,
    nom_categorie VARCHAR(20)
    
);

CREATE TABLE produit (
   id_produit int ,
   nom VARCHAR(20),
    id_categorie int ,
    prix_reference int 
); 

CREATE TABLE produit_membre (
    id_produit_membre int ,
    id_produit int ,
    id_membre int ,
    prix_vente int ,
    quantite_dispo int ,
    date_dispo date 
);

CREATE TABLE vente (
    id_vente int ,
    date_vente date ,
    heure_vente
) 
; 

 