CREATE DATABASE boutique;

USE boutique;

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100),
    total DECIMAL(10,2),
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP
);