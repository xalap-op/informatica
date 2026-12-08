CREATE DATABASE eCommerce
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE eCommerce;

CREATE TABLE prodotto (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    descrizione TEXT,
    prezzo DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(100) NOT NULL
);

INSERT INTO prodotto (nome, descrizione, prezzo, categoria) VALUES
('Cuffie Bluetooth', 'Cuffie wireless con microfono integrato', 49.99, 'Audio'),
('Casse Bluetooth', 'Altoparlante portatile ricaricabile', 34.90, 'Audio'),
('Auricolari wireless', 'Auricolari Bluetooth con custodia di ricarica', 29.99, 'Audio'),
('Microfono USB', 'Microfono USB per computer e registrazioni', 59.90, 'Audio'),
('Tastiera meccanica', 'Tastiera USB con tasti meccanici', 79.90, 'Accessori'),
('Mouse wireless', 'Mouse senza fili con ricevitore USB', 19.90, 'Accessori'),
('Webcam HD', 'Webcam per videochiamate con microfono', 39.90, 'Accessori'),
('Hub USB', 'Hub con quattro porte USB', 14.99, 'Accessori'),
('Monitor 24 pollici', 'Monitor Full HD da 24 pollici', 129.99, 'Computer'),
('Monitor 27 pollici', 'Monitor IPS da 27 pollici', 219.90, 'Computer'),
('Laptop 14 pollici', 'Computer portatile con SSD da 512 GB', 699.00, 'Computer'),
('Laptop 15 pollici', 'Computer portatile con schermo Full HD', 799.00, 'Computer'),
('Tastiera wireless', 'Tastiera senza fili per computer', 24.90, 'Computer'),
('Disco SSD 1 TB', 'Unità SSD interna da 1 TB', 89.99, 'Componenti'),
('Memoria RAM 16 GB', 'Memoria RAM per computer desktop', 54.90, 'Componenti'),
('Scheda video', 'Scheda video per computer desktop', 349.00, 'Componenti'),
('Alimentatore PC', 'Alimentatore da 650 watt', 74.90, 'Componenti'),
('Smartphone 128 GB', 'Smartphone con memoria interna da 128 GB', 399.00, 'Smartphone'),
('Smartphone 256 GB', 'Smartphone con memoria interna da 256 GB', 549.00, 'Smartphone'),
('Caricatore USB-C', 'Caricatore rapido USB-C da 30 watt', 19.99, 'Smartphone');
