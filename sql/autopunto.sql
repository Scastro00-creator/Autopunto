-- AutoPunto - Incremento 1
CREATE DATABASE IF NOT EXISTS autopunto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autopunto;

DROP TABLE IF EXISTS vehiculos, clientes, productos, categorias, usuarios;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('cliente','mecanico','admin') NOT NULL DEFAULT 'cliente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL UNIQUE,
  nombre VARCHAR(60) NOT NULL,
  apellidos VARCHAR(100) NULL,
  dni VARCHAR(15) NULL UNIQUE,
  telefono VARCHAR(20) NULL,
  direccion VARCHAR(150) NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE vehiculos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  matricula VARCHAR(10) NOT NULL UNIQUE,
  marca VARCHAR(40) NOT NULL,
  modelo VARCHAR(60) NOT NULL,
  anio SMALLINT NULL,
  kilometraje INT NULL,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL UNIQUE,
  descripcion VARCHAR(200) NULL
) ENGINE=InnoDB;

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT NULL,
  marca VARCHAR(50) NULL,
  precio DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  imagen VARCHAR(200) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Usuarios de prueba: Admin1234 / Mecanico1234 / Cliente1234
INSERT INTO usuarios (nombre,email,password_hash,rol) VALUES
('Administrador','admin@autopunto.com','$2y$10$qUtxGYsA99OgaCVJSDXJY.r3nPsKif6DN1uAEWl/ntpWUk4iJtLwC','admin'),
('Mecánico Demo','mecanico@autopunto.com','$2y$10$VUer9C5zbXrOYmzSbw/80eySHVCPelAgePY4x/B1bS1dVvYIoYw1C','mecanico'),
('Cliente Demo','cliente@autopunto.com','$2y$10$IOwGzT22OX2MWH2rgVc2meLDpMLljnnN3lnQ.SVRkcIIjart7ML1G','cliente');

INSERT INTO clientes (usuario_id,nombre,apellidos,dni,telefono,direccion) VALUES
(3,'Cliente','Demo','12345678Z','600111222','C/ Sevilla 1, La Algaba'),
(NULL,'Laura','Gómez Ruiz','87654321X','611222333','Av. Andalucía 20, Sevilla');

INSERT INTO vehiculos (cliente_id,matricula,marca,modelo,anio,kilometraje) VALUES
(1,'1234ABC','Seat','León',2018,98500),
(1,'5678DEF','Renault','Clio',2015,142000),
(2,'9012GHJ','Volkswagen','Golf',2020,54000);

INSERT INTO categorias (nombre,descripcion) VALUES
('Aceites y lubricantes','Aceites de motor, cajas de cambio y aditivos'),
('Neumáticos','Neumáticos de verano, invierno y todo tiempo'),
('Frenos','Pastillas, discos y líquido de frenos'),
('Filtros','Filtros de aceite, aire, combustible y habitáculo'),
('Accesorios','Alfombrillas, escobillas, ambientadores y más');

INSERT INTO productos (categoria_id,nombre,descripcion,marca,precio,stock) VALUES
(1,'Aceite motor 5W-30 sintético 5L','Aceite totalmente sintético para motores gasolina y diésel.','Castrol',39.90,25),
(1,'Aceite motor 10W-40 semisintético 4L','Protección para motores de uso mixto.','Repsol',24.50,18),
(2,'Neumático 205/55 R16 91V','Neumático de verano con excelente agarre en mojado.','Michelin',89.00,12),
(2,'Neumático 195/65 R15 91T','Neumático todo tiempo para uso urbano.','Goodyear',64.90,3),
(3,'Pastillas de freno delanteras','Juego de 4 pastillas, compatibles con Seat León y VW Golf.','Bosch',32.00,20),
(3,'Discos de freno delanteros (par)','Discos ventilados de 288 mm.','TRW',74.50,8),
(4,'Filtro de aceite','Filtro de aceite de alta eficacia.','Mann',9.90,40),
(4,'Filtro de habitáculo carbón activo','Filtra polen y malos olores.','Mahle',14.75,0),
(5,'Escobillas limpiaparabrisas (par)','Escobillas planas universales.','Valeo',18.90,30),
(5,'Alfombrillas universales (4 uds)','Alfombrillas de goma antideslizantes.','AutoPunto',21.00,15);
