CREATE DATABASE IF NOT EXISTS backend_db;

USE backend_db;

CREATE TABLE IF NOT EXISTS persons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar los datos de prueba que tenías en JSON
INSERT INTO persons (dni, name, age, email) VALUES
('1', 'Pedro Coronado', 30, 'pedro@mail.com'),
('87654321', 'Yanina López', 28, 'yanina@mail.com');