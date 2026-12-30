CREATE DATABASE IF NOT EXISTS parking_db CHARACTER SET utf8mb4;
USE parking_db;
DROP TABLE IF EXISTS notifications,reservations,parking_spaces,parkings,companies,users;
CREATE TABLE users(id_user INT AUTO_INCREMENT PRIMARY KEY,nom VARCHAR(60) NOT NULL,prenom VARCHAR(60) NOT NULL,email VARCHAR(120) NOT NULL UNIQUE,telephone VARCHAR(20),password VARCHAR(255) NOT NULL,role ENUM('automobiliste','gestionnaire','admin') NOT NULL,actif TINYINT NOT NULL DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE companies(id INT AUTO_INCREMENT PRIMARY KEY,nom VARCHAR(100) NOT NULL,user_id INT NOT NULL UNIQUE,FOREIGN KEY(user_id) REFERENCES users(id_user)) ENGINE=InnoDB;
CREATE TABLE parkings(id INT AUTO_INCREMENT PRIMARY KEY,company_id INT NOT NULL,nom VARCHAR(100) NOT NULL,adresse VARCHAR(200) NOT NULL,ville VARCHAR(60) NOT NULL,prix DECIMAL(8,2) NOT NULL,ouverture TIME NOT NULL,fermeture TIME NOT NULL,actif TINYINT NOT NULL DEFAULT 1,FOREIGN KEY(company_id) REFERENCES companies(id)) ENGINE=InnoDB;
CREATE TABLE parking_spaces(id INT AUTO_INCREMENT PRIMARY KEY,parking_id INT NOT NULL,numero INT NOT NULL,UNIQUE(parking_id,numero),FOREIGN KEY(parking_id) REFERENCES parkings(id)) ENGINE=InnoDB;
CREATE TABLE reservations(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(20) NOT NULL UNIQUE,user_id INT NOT NULL,parking_id INT NOT NULL,space_id INT NOT NULL,debut DATETIME NOT NULL,fin DATETIME NOT NULL,total DECIMAL(8,2) NOT NULL,statut ENUM('confirmee','annulee') NOT NULL DEFAULT 'confirmee',INDEX(space_id,debut,fin),FOREIGN KEY(user_id) REFERENCES users(id_user),FOREIGN KEY(parking_id) REFERENCES parkings(id),FOREIGN KEY(space_id) REFERENCES parking_spaces(id)) ENGINE=InnoDB;
CREATE TABLE notifications(id INT AUTO_INCREMENT PRIMARY KEY,company_id INT NOT NULL,message VARCHAR(255) NOT NULL,lu TINYINT NOT NULL DEFAULT 0,date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(company_id) REFERENCES companies(id)) ENGINE=InnoDB;
SET @h='$2y$12$Dlky1f0zRIMLfvjHpdC7JuvHAq5OupRN5K9zFHyHZ.h5aLzb5p0sq';
INSERT INTO users VALUES(1,'Admin','ParkiGo','admin@parkigo.ma','0600000001',@h,'admin',1),(2,'Alami','Sara','gestion@parkigo.ma','0600000002',@h,'gestionnaire',1),(3,'Test','Client','client@parkigo.ma','0600000003',@h,'automobiliste',1);
INSERT INTO companies VALUES(1,'Atlas Parking',2);
INSERT INTO parkings VALUES(1,1,'Parking Centre','Bd Mohammed V','Settat',8,'07:00','23:00',1);
INSERT INTO parking_spaces(parking_id,numero) VALUES(1,1),(1,2),(1,3);


INSERT INTO parkings VALUES(2,1,'Parking Vert','Av. Hassan II','Settat',6,'06:00','23:00',1),(3,1,'Parking Les Arbres','Route de Casablanca','Settat',5,'07:00','22:00',1),(4,1,'Parking Intelligent','Bd Zerktouni','Casablanca',12,'00:00','23:59',1),(5,1,'Parking Jardin','Av. des FAR','Casablanca',10,'06:00','23:00',1);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<60) SELECT p.id,n.i FROM parkings p JOIN n ON n.i<=p.id*12 WHERE p.id>1;
-- Compte technique de la simulation (désactivé)
INSERT INTO users VALUES(4,'Simulation','Démo','simulation@parkigo.local',NULL,'-','automobiliste',0);
ALTER TABLE parkings ADD latitude DECIMAL(10,7) NULL, ADD longitude DECIMAL(10,7) NULL;

-- Un responsable (et une entreprise) par parking
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES
(5,'Bennani','Omar','vert@parkigo.ma','0600000005',@h,'gestionnaire'),(6,'Idrissi','Lina','arbres@parkigo.ma','0600000006',@h,'gestionnaire'),
(7,'Tazi','Yassine','intelligent@parkigo.ma','0600000007',@h,'gestionnaire'),(8,'Fassi','Nora','jardin@parkigo.ma','0600000008',@h,'gestionnaire');
INSERT INTO companies VALUES(2,'Vert Parking',5),(3,'Les Arbres Parking',6),(4,'Smart Parking',7),(5,'Jardin Parking',8);
UPDATE parkings SET company_id=id;
-- Positions FICTIVES (démo) : point aléatoire près du centre de la ville
UPDATE parkings SET latitude=IF(ville='Settat',33.0010,33.5731)+(RAND()-0.5)*0.02, longitude=IF(ville='Settat',-7.6166,-7.6100)+(RAND()-0.5)*0.02;

-- 15 parkings de démonstration (noms, téléphones et positions FICTIFS)
ALTER TABLE users ADD reset TINYINT NOT NULL DEFAULT 0;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(9,'Responsable','Rabat 1','rabat1@parkigo.ma','0600000106',@h,'gestionnaire');
INSERT INTO companies VALUES(6,'Rabat Agdal Parking',9);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(6,6,'Parking Agdal Rabat','Quartier Agdal','Rabat',8,'06:00','23:00',34.006171,-6.833181);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 6,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(10,'Responsable','Rabat 2','rabat2@parkigo.ma','0600000107',@h,'gestionnaire');
INSERT INTO companies VALUES(7,'Rabat Hassan Parking',10);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(7,7,'Parking Hassan Rabat','Quartier Hassan','Rabat',8,'06:00','23:00',34.011284,-6.834317);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 7,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(11,'Responsable','Casablanca 1','casablanca1@parkigo.ma','0600000108',@h,'gestionnaire');
INSERT INTO companies VALUES(8,'Casablanca Maarif Parking',11);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(8,8,'Parking Maarif Casablanca','Quartier Maarif','Casablanca',6,'06:00','23:00',33.574510,-7.618431);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 8,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(12,'Responsable','Mohammedia 1','mohammedia1@parkigo.ma','0600000109',@h,'gestionnaire');
INSERT INTO companies VALUES(9,'Mohammedia Centre Parking',12);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(9,9,'Parking Centre Mohammedia','Quartier Centre','Mohammedia',6,'06:00','23:00',33.686798,-7.382509);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 9,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(13,'Responsable','Mohammedia 2','mohammedia2@parkigo.ma','0600000110',@h,'gestionnaire');
INSERT INTO companies VALUES(10,'Mohammedia Gare Parking',13);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(10,10,'Parking Gare Mohammedia','Quartier Gare','Mohammedia',8,'06:00','23:00',33.683840,-7.384416);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 10,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(14,'Responsable','Tanger 1','tanger1@parkigo.ma','0600000111',@h,'gestionnaire');
INSERT INTO companies VALUES(11,'Tanger Iberia Parking',14);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(11,11,'Parking Iberia Tanger','Quartier Iberia','Tanger',11,'06:00','23:00',35.763246,-5.816038);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 11,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(15,'Responsable','Tanger 2','tanger2@parkigo.ma','0600000112',@h,'gestionnaire');
INSERT INTO companies VALUES(12,'Tanger Malabata Parking',15);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(12,12,'Parking Malabata Tanger','Quartier Malabata','Tanger',10,'06:00','23:00',35.764793,-5.814536);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 12,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(16,'Responsable','Agadir 1','agadir1@parkigo.ma','0600000113',@h,'gestionnaire');
INSERT INTO companies VALUES(13,'Agadir Talborjt Parking',16);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(13,13,'Parking Talborjt Agadir','Quartier Talborjt','Agadir',12,'06:00','23:00',30.415612,-9.585135);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 13,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(17,'Responsable','Agadir 2','agadir2@parkigo.ma','0600000114',@h,'gestionnaire');
INSERT INTO companies VALUES(14,'Agadir Founty Parking',17);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(14,14,'Parking Founty Agadir','Quartier Founty','Agadir',7,'06:00','23:00',30.414655,-9.578275);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 14,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(18,'Responsable','Beni Mellal 1','benimellal1@parkigo.ma','0600000115',@h,'gestionnaire');
INSERT INTO companies VALUES(15,'Beni Mellal Centre Parking',18);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(15,15,'Parking Centre Beni Mellal','Quartier Centre','Beni Mellal',8,'06:00','23:00',32.334856,-6.352854);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 15,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(19,'Responsable','Laayoune 1','laayoune1@parkigo.ma','0600000116',@h,'gestionnaire');
INSERT INTO companies VALUES(16,'Laayoune Centre Parking',19);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(16,16,'Parking Centre Laayoune','Quartier Centre','Laayoune',12,'06:00','23:00',27.151189,-13.200969);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 16,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(20,'Responsable','Tetouan 1','tetouan1@parkigo.ma','0600000117',@h,'gestionnaire');
INSERT INTO companies VALUES(17,'Tetouan Centre Parking',20);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(17,17,'Parking Centre Tetouan','Quartier Centre','Tetouan',9,'06:00','23:00',35.570762,-5.371302);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 17,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(21,'Responsable','Marrakech 1','marrakech1@parkigo.ma','0600000118',@h,'gestionnaire');
INSERT INTO companies VALUES(18,'Marrakech Gueliz Parking',21);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(18,18,'Parking Gueliz Marrakech','Quartier Gueliz','Marrakech',9,'06:00','23:00',31.636072,-8.010423);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 18,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(22,'Responsable','Fès 1','fes1@parkigo.ma','0600000119',@h,'gestionnaire');
INSERT INTO companies VALUES(19,'Fès Ville Nouvelle Parking',22);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(19,19,'Parking Ville Nouvelle Fès','Quartier Ville Nouvelle','Fès',9,'06:00','23:00',34.040510,-5.000504);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 19,i FROM n;
INSERT INTO users(id_user,nom,prenom,email,telephone,password,role) VALUES(23,'Responsable','Oujda 1','oujda1@parkigo.ma','0600000120',@h,'gestionnaire');
INSERT INTO companies VALUES(20,'Oujda Centre Parking',23);
INSERT INTO parkings(id,company_id,nom,adresse,ville,prix,ouverture,fermeture,latitude,longitude) VALUES(20,20,'Parking Centre Oujda','Quartier Centre','Oujda',7,'06:00','23:00',34.679876,-1.907595);
INSERT INTO parking_spaces(parking_id,numero) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<20) SELECT 20,i FROM n;
