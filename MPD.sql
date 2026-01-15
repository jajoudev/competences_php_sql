CREATE database EasyCar;
USE EasyCar;

CREATE TABLE reservation (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,
    date_reservation DATE,
    date_fin DATE,
    statut VARCHAR(50)
);

CREATE TABLE vehicule (
    id_vehicule INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(50),
    marque VARCHAR(50),
    categorie VARCHAR(50),
    tarif_journalier FLOAT,
    etat VARCHAR(50),
    id_reservation INT,
    FOREIGN KEY (id_reservation) REFERENCES reservation(id_reservation)
);

CREATE TABLE location_vehicule (
    id_location INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE,
    date_fin DATE,
    kilometrage_debut FLOAT,
    kilometrage_fin FLOAT,
    id_vehicule INT,
    FOREIGN KEY (id_vehicule) REFERENCES vehicule(id_vehicule)
);

CREATE TABLE client_location_reservation (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    numero_telephone INT,
    adresse_email VARCHAR(50),
    numero_permis_conduire INT,
    id_location INT,
    id_reservation INT,
    id_vehicule INT,
    FOREIGN KEY (id_location) REFERENCES location_vehicule(id_location),
    FOREIGN KEY (id_reservation) REFERENCES reservation(id_reservation),
    FOREIGN KEY (id_vehicule) REFERENCES vehicule(id_vehicule)
);
