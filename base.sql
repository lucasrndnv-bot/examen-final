DROP DATABASE IF EXISTS cantine ;
create database cantine ;
use cantine ;
CREATE TABLE membre (
    id_membre      INT primary key ,
    nom VARCHAR(20) ,
    numero_itu VARCHAR(10),
    image_profil VARCHAR(10)
);

CREATE TABLE categorie (
    id_categorie int primary key,
    nom_categorie VARCHAR(20)
    
);

CREATE TABLE produit (
   id_produit int primary key,
   nom VARCHAR(20),
    id_categorie int ,
    prix_reference int 
); 

CREATE TABLE produit_membre (
    id_produit_membre int primary key,
    id_produit int ,
    id_membre int ,
    prix_vente int ,
    quantite_dispo int ,
    date_dispo date 
);

CREATE TABLE vente (
    id_vente int primary key,
    date_vente date ,
    heure_vente time ,
    id_produit_membre int ,
    quantite int 
) 
; 

 