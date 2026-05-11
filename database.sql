-- Database for Dulces Regionales Doña Solina
CREATE DATABASE IF NOT EXISTS dulces_solina;
USE dulces_solina;

-- Table: usuario
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT 'admin',
    estado TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: cliente
CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    telefono VARCHAR(20),
    direccion TEXT,
    correo VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: producto_regional
CREATE TABLE IF NOT EXISTS producto_regional (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_producto VARCHAR(100) NOT NULL,
    categoria VARCHAR(50),
    region_origen VARCHAR(50),
    precio DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: pedido
CREATE TABLE IF NOT EXISTS pedido (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_producto INT NOT NULL,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    cantidad INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado_pedido VARCHAR(20) DEFAULT 'Pendiente',
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_producto) REFERENCES producto_regional(id_producto)
);

INSERT INTO usuario (nombre_usuario, correo, contrasena, rol) 
VALUES ('Administrador', 'admin@solina.com', '$2y$10$5eiq7D8o3aDUM.tbhYuFpeeC.u3QhHw2PB/QK1pWn59WdRoXHj9ru', 'admin');

-- Sample Clients
INSERT INTO cliente (nombre, apellido, dni, telefono, direccion, correo) VALUES 
('Juan', 'Pérez', '12345678', '987654321', 'Av. Sol 123, Cusco', 'juan@email.com'),
('María', 'García', '87654321', '912345678', 'Jr. Lima 456, Puno', 'maria@email.com');

-- Sample Products
INSERT INTO producto_regional (nombre_producto, categoria, region_origen, precio, stock, descripcion) VALUES 
('Café Orgánico 250g', 'Café', 'Quillabamba', 25.00, 50, 'Café de altura, tostado artesanal.'),
('Chocolate Bitter 70%', 'Cacao', 'La Convención', 15.00, 100, 'Chocolate premium con cacao puro.'),
('Miel de Abeja 500ml', 'Miel', 'Valle Sagrado', 30.00, 30, 'Miel multifloral 100% pura.'),
('Manta Tejida', 'Artesanía', 'Chinchero', 120.00, 10, 'Manta de lana de alpaca hecha a mano.');

-- Sample Pedidos
INSERT INTO pedido (id_cliente, id_producto, cantidad, total, estado_pedido) VALUES 
(1, 1, 2, 50.00, 'Entregado'),
(2, 4, 1, 120.00, 'Pendiente'),
(1, 2, 3, 45.00, 'Enviado');
