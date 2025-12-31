CREATE DATABASE IF NOT EXISTS patitas_de_amor;
USE patitas_de_amor;

-- Tabla personas
CREATE TABLE persona (
    idpersona INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(50) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    correo VARCHAR(70) NOT NULL UNIQUE,
    telefono CHAR(9),
    created DATETIME NOT NULL DEFAULT now(),
    updated DATETIME NULL
) ENGINE=InnoDB;

INSERT INTO persona (nombres, apellidos, correo, telefono) VALUES
('Juan', 'Pérez', 'juan@gmail.com', '987654321'),
('María', 'González', 'maria@gmail.com', '987654322'),
('Luis', 'Ramírez', 'luis@gmail.com', '987654323'),
('Ana', 'Torres', 'ana@gmail.com', '987654324'),
('Carlos', 'Sánchez', 'carlos@gmail.com', '987654325');

-- Tabla animales
CREATE TABLE animal (
    idanimal INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    edad VARCHAR(50),
    sexo VARCHAR(20),
    condicion VARCHAR(50),
    foto VARCHAR(100),
    idpersona INT,
    activo TINYINT(1) DEFAULT 1,
    created DATETIME NOT NULL DEFAULT now(),
    updated DATETIME NULL,
    CONSTRAINT fk_animal_persona FOREIGN KEY (idpersona) REFERENCES persona(idpersona)
) ENGINE=InnoDB;

INSERT INTO animal (nombre, especie, edad, sexo, condicion, foto, idpersona) VALUES
('Luna', 'Gato', '1 año', 'H', 'Cariñosa', 'gatito1.png', 1),
('Simba', 'Gato', '2 años', 'M', 'Juguetón', 'gatito2.png', 2),
('Michi', 'Gato', '8 meses', 'M', 'Tranquilo', 'gatito3.png', 3),
('Rocky', 'Perro', '1 año', 'M', 'Fiel', 'perrito1.png', 4),
('Max', 'Perro', '3 meses', 'M', 'Activo', 'perrito2.png', 5),
('Toby', 'Perro', '1 año y medio', 'H', 'Cariñoso', 'perrito3.png', 1);
