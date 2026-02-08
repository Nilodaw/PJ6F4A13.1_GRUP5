CREATE USER IF NOT EXISTS 'empresa_user'@'%' IDENTIFIED BY 'empresa_pass';
GRANT SELECT, INSERT, UPDATE, DELETE ON Empresa.* TO 'empresa_user'@'%';
FLUSH PRIVILEGES;
