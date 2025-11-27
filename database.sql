-- 1. Creación de la Base de Datos
CREATE DATABASE IF NOT EXISTS pasteleria_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE pasteleria_db;

-- 2. Tabla de USUARIOS
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    rol ENUM('cliente', 'admin', 'staff') DEFAULT 'cliente',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- 3. Tabla de CATEGORIAS
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT,
    slug VARCHAR(50) NOT NULL UNIQUE,
    imagen_portada VARCHAR(255)
) ENGINE=InnoDB;

-- 4. Tabla de PRODUCTOS
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT,
    nombre VARCHAR(100) NOT NULL,
    descripcion_corta VARCHAR(255),
    descripcion_detallada TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    imagen_principal VARCHAR(255),
    destacado BOOLEAN DEFAULT FALSE,
    activo BOOLEAN DEFAULT TRUE,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. Tabla de PEDIDOS
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    codigo_pedido VARCHAR(20) UNIQUE,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'pagado', 'en_horno', 'listo_recojo', 'entregado', 'cancelado') DEFAULT 'pendiente',
    tipo_entrega ENUM('pickup', 'delivery') DEFAULT 'pickup',
    direccion_envio VARCHAR(255),
    metodo_pago VARCHAR(50),
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_entrega DATETIME NOT NULL,
    notas_cliente TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 6. Tabla de DETALLE_PEDIDOS
CREATE TABLE detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- SEEDERS
INSERT INTO usuarios (nombre_completo, email, password_hash, rol) VALUES 
('Chef Pastelero', 'admin@pasteleria.com', '$2y$10$ExampleHashHolderForAdmin123', 'admin');

INSERT INTO categorias (nombre, slug, descripcion) VALUES 
('Tortas de Autor', 'tortas-autor', 'Creaciones únicas para momentos especiales'),
('Bollería Fina', 'bolleria', 'Croissants y hojaldres hechos con mantequilla francesa'),
('Cheesecakes', 'cheesecakes', 'Texturas cremosas y sabores intensos');

INSERT INTO productos (categoria_id, nombre, descripcion_corta, descripcion_detallada, precio, stock, imagen_principal) VALUES 
(1, 'Red Velvet Supreme', 'Bizcocho aterciopelado con frosting de queso crema.', 'Nuestro clásico Red Velvet elaborado con cacao premium, capas de frosting de queso crema importado y decorado con virutas de chocolate blanco y frutos rojos frescos.', 85.00, 10, 'red-velvet.jpg');
