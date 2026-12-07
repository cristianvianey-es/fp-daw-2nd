-- biblioteca.sql (ejecutar como root en phpMyAdmin)
CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4;
USE biblioteca;
CREATE TABLE libros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  autor  VARCHAR(80)  NOT NULL,
  anio   SMALLINT UNSIGNED NOT NULL,
  precio DECIMAL(6,2) NOT NULL
);
CREATE TABLE usuarios (            -- se usa en el ejercicio E3
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario  VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL   -- el hash ocupa 60 caracteres o más
);
CREATE USER IF NOT EXISTS 'appuser'@'localhost' IDENTIFIED BY '1234';
GRANT SELECT, INSERT, UPDATE, DELETE ON biblioteca.* TO 'appuser'@'localhost';
FLUSH PRIVILEGES;
INSERT INTO libros (titulo, autor, anio, precio) VALUES
('El Quijote','Cervantes',1605,12.50),('La Regenta','Clarín',1884,15.00),('Niebla','Unamuno',1914,9.95);
