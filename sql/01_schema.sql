USE Empresa;

CREATE TABLE IF NOT EXISTS Treballadors (
  id INT PRIMARY KEY,
  username VARCHAR(6) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  tipus ENUM('treballador','administrador') NOT NULL,
  nom_cognoms VARCHAR(100) NOT NULL,
  adreca VARCHAR(150) NOT NULL,
  email VARCHAR(120) NOT NULL,
  telefon VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS Productes (
  id INT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  preu DECIMAL(10,2) NOT NULL
);
