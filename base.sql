DROP DATABASE IF EXISTS cantine ;
create database cantine ;
use cantine ;
CREATE TABLE membre (
    id_membre      INT  AUTO_INCREMENT  primary key ,
    nom VARCHAR(20) ,
    numero_itu VARCHAR(10),
    image_profil VARCHAR(20)
);

CREATE TABLE categorie (
    id_categorie int primary key,
    nom_categorie VARCHAR(20)
    
);

CREATE TABLE produit (
   id_produit int AUTO_INCREMENT primary key,
   nom VARCHAR(20),
    id_categorie int ,
    prix_reference int 
); 

CREATE TABLE produit_membre (
    id_produit_membre int AUTO_INCREMENT  primary key,
    id_produit int ,
    id_membre int ,
    prix_vente int ,
    quantite_dispo int ,
    date_dispo date 
);

CREATE TABLE vente (
    id_vente int   AUTO_INCREMENT  primary key,
    date_vente date ,
    heure_vente time ,
    id_produit_membre int ,
    quantite int 
) 
; 

 insert into membre ( nom , numero_itu , image_profil) values 
('KOTO','ETU001000','images1.jpeg'),
('RABE','ETU001001','images2.jpeg'),
('RANDRIA','ETU001002','images3.jpeg'),
('NAIVO','ETU001003','images4.jpeg'),
('FETRA','ETU001004','images5.jpeg'),
('VAO','ETU001005','images6.jpeg'),
('TIANA','ETU001006','images7.jpeg'),
('RASOA','ETU001007','images8.jpeg'),
('LITA','ETU001008','images9.jpeg'),
('RAVAO','ETU001009','images10.jpeg');

insert into categorie (id_categorie , nom_categorie) values 
(1,'Plat'),
(2,'Boisson'),
(3,'Snack'),
(4,'Dessert');


INSERT INTO produit (id_produit, nom, id_categorie, prix_reference) VALUES
(1,'Riz Poulet',1,5000),
(2,'Riz Viande',1,6000),
(3,'Spaghetti',1,4500),
(4,'Pizza',1,8000),
(5,'Eau',2,1000),
(6,'Coca',2,2500),
(7,'Jus Orange',2,3000),
(8,'Cafe',2,1500),
(9,'Chips',3,1200),
(10,'Sandwich',3,3500),
(11,'Biscuit',3,1000),
(12,'Croissant',3,2000),
(13,'Glace',4,2500),
(14,'Gateau',4,3000),
(15,'Yaourt',4,1800);


INSERT INTO produit_membre (id_produit_membre,id_produit,id_membre,prix_vente,quantite_dispo,date_dispo) VALUES
(1,1,1,5500,20,'2026-07-20'),
(2,2,2,6500,15,'2026-07-20'),
(3,3,3,5000,18,'2026-07-20'),
(4,4,4,8500,10,'2026-07-20'),
(5,5,5,1200,40,'2026-07-20'),
(6,6,6,2800,35,'2026-07-20'),
(7,7,7,3300,25,'2026-07-20'),
(8,8,8,1800,30,'2026-07-20'),
(9,9,9,1500,50,'2026-07-20'),
(10,10,10,4000,20,'2026-07-20'),
(11,1,2,5600,15,'2026-07-21'),
(12,6,3,2700,25,'2026-07-21'),
(13,10,4,3900,18,'2026-07-21'),
(14,13,5,2800,12,'2026-07-21'),
(15,14,6,3500,8,'2026-07-21'),
(16,15,7,2000,16,'2026-07-21'),
(17,11,8,1200,22,'2026-07-21'),
(18,12,9,2300,14,'2026-07-21'),
(19,2,10,6700,10,'2026-07-21'),
(20,5,1,1300,30,'2026-07-21');


insert into vente (date_vente, heure_vente, id_produit_membre, quantite) values
('2026-07-20','08:30:00',1,3),
('2026-07-20','09:00:00',2,2),
('2026-07-20','09:15:00',5,5),
('2026-07-20','10:00:00',6,4),
('2026-07-20','10:30:00',9,6),
('2026-07-20','11:00:00',10,3),
('2026-07-20','11:30:00',3,2),
('2026-07-21','08:45:00',11,4),
('2026-07-21','09:20:00',12,5),
('2026-07-21','09:45:00',14,2),
('2026-07-21','10:15:00',15,3),
('2026-07-21','10:40:00',17,6),
('2026-07-21','11:10:00',18,2),
('2026-07-21','11:45:00',19,3),
('2026-07-21','12:00:00',20,7);


alter TABLE produit_membre add sary varchar(20) ;
update produit_membre set sary='1.jpeg' where id_produit_membre=1;    
update produit_membre set sary='4.jpeg' where id_produit_membre=2;    
update produit_membre set sary='6.jpeg' where id_produit_membre=3;   
update produit_membre set sary='12.jpeg' where id_produit_membre=4;  
update produit_membre set sary='7.jpeg' where id_produit_membre=5;   
update produit_membre set sary='9.jpeg' where id_produit_membre=6;   
update produit_membre set sary='10.jpeg' where id_produit_membre=7;   
update produit_membre set sary='11.jpeg' where id_produit_membre=8;  
update produit_membre set sary='13.jpeg' where id_produit_membre=9; 
update produit_membre set sary='14.jpeg' where id_produit_membre=10; 
update produit_membre set sary='2.jpeg' where id_produit_membre=11;   
update produit_membre set sary='15.jpeg' where id_produit_membre=12; 
update produit_membre set sary='14.jpeg' where id_produit_membre=13; 
update produit_membre set sary='18.jpeg' where id_produit_membre=14; 
update produit_membre set sary='17.jpeg' where id_produit_membre=15; 
update produit_membre set sary='20.jpeg' where id_produit_membre=16; 
update produit_membre set sary='16.jpeg' where id_produit_membre=17; 
update produit_membre set sary='19.jpeg' where id_produit_membre=18; 
update produit_membre set sary='5.jpeg' where id_produit_membre=19;   
update produit_membre set sary='21.jpeg' where id_produit_membre=20; 

create TABLE categorie_produit (
    id_categorie_produit int AUTO_INCREMENT  primary key,
    id_categorie int ,
    id_produit int 
);
insert into categorie_produit (id_categorie ,id_produit) values 
(1,1),
(1,2),
(1,3),
(1,4),
(2,5),
(2,6),
(2,7),
(2,8),
(3,9),
(3,10),
(3,11),
(3,12),
(4,13),
(4,14),
(4,15);

