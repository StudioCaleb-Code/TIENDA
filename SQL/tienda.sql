CREATE DATABASE tienda;

USE tienda;

-- 1. TABLA CATEGORIAS
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cat VARCHAR(100) NOT NULL
);

INSERT INTO categorias (nombre_cat) VALUES ("Lacteos");

-- 2. TABLA PEODUCTOS
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_producto VARCHAR(100) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    id_categoria INT,
    fecha_creacion DATE,
    FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria)
);

-- 3. INSERTAR DATOS
INSERT INTO
    categorias (nombre_cat)
VALUES ("Lacteos"),
    ("Granos"),
    ("Frutas"),
    ("Verduras");

-- TABLA DE ROLES
CREATE TABLE rol (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    tipo_rol VARCHAR(30) NOT NULL UNIQUE
);

CREATE TABLE datos_usuario (
    id_datosU INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    full_apellido VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE
);

-- TABLA DE LOGIN
CREATE TABLE usuario (
    id_usario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT,
    id_datosU INT,
    user VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(250) NOT NULL,
    fecha_creacion DATE,
    
    FOREIGN KEY (id_rol) REFERENCES rol (id_rol),
    FOREIGN KEY (id_datosU) REFERENCES datos_usuario (id_datosU)
);

INSERT INTO rol (tipo_rol) VALUES ("Admin"), ("Usuario");