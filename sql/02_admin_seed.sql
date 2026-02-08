USE Empresa;

INSERT IGNORE INTO Treballadors
(id, username, password_hash, tipus, nom_cognoms, adreca, email, telefon)
VALUES
(1000, 'admin1', 'PENDING_HASH', 'administrador', 'Admin Default', 'Carrer Exemple 1', 'admin@empresa.com', '600000000');
