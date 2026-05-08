
-- Project: Workshop Management System
-- Author: Ovedci@gmail.com and Pedro Cifuentes
-- Elaboration Date: 2026-05-08
-- Version: 1.1.1
-- Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
-- ============================================
-- SISTEMA TALLER SOPORTE + MESA DE AYUDA
-- CCTV + REDES + INVENTARIO
-- MYSQL 8+
-- ============================================

CREATE DATABASE IF NOT EXISTS taller_soporte
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE taller_soporte;

-- ============================================
-- TABLA: usuarios
-- ============================================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,

    rol ENUM(
        'root',
        'admin',
        'tecnico',
        'mesa_ayuda',
        'cliente'
    ) NOT NULL,

    estado ENUM(
        'activo',
        'inactivo'
    ) DEFAULT 'activo',

    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLA: clientes
-- ============================================

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,

    tipo ENUM(
        'empresa',
        'particular'
    ) NOT NULL,

    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(30),
    correo VARCHAR(120),
    direccion TEXT,
    rfc VARCHAR(20),

    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLA: tickets
-- ============================================

CREATE TABLE tickets (
    id_ticket INT AUTO_INCREMENT PRIMARY KEY,

    id_cliente INT NOT NULL,
    id_usuario_crea INT NOT NULL,

    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,

    prioridad ENUM(
        'baja',
        'media',
        'alta',
        'urgente'
    ) DEFAULT 'media',

    estado ENUM(
        'abierto',
        'proceso',
        'espera',
        'cerrado'
    ) DEFAULT 'abierto',

    categoria ENUM(
        'soporte',
        'redes',
        'camaras',
        'mantenimiento',
        'garantia'
    ) NOT NULL,

    fecha_apertura TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_cierre DATETIME NULL,

    CONSTRAINT fk_ticket_cliente
    FOREIGN KEY (id_cliente)
    REFERENCES clientes(id_cliente),

    CONSTRAINT fk_ticket_usuario
    FOREIGN KEY (id_usuario_crea)
    REFERENCES usuarios(id_usuario)
);

-- ============================================
-- TABLA: asignacion_ticket
-- ============================================

CREATE TABLE asignacion_ticket (
    id_asignacion INT AUTO_INCREMENT PRIMARY KEY,

    id_ticket INT NOT NULL,
    id_tecnico INT NOT NULL,

    fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_asig_ticket
    FOREIGN KEY (id_ticket)
    REFERENCES tickets(id_ticket),

    CONSTRAINT fk_asig_tecnico
    FOREIGN KEY (id_tecnico)
    REFERENCES usuarios(id_usuario)
);

-- ============================================
-- TABLA: equipos
-- ============================================

CREATE TABLE equipos (
    id_equipo INT AUTO_INCREMENT PRIMARY KEY,

    id_cliente INT NOT NULL,

    tipo ENUM(
        'laptop',
        'pc',
        'switch',
        'router',
        'camara',
        'servidor',
        'impresora'
    ),

    marca VARCHAR(100),
    modelo VARCHAR(100),
    serie VARCHAR(120),

    observaciones TEXT,

    CONSTRAINT fk_equipo_cliente
    FOREIGN KEY (id_cliente)
    REFERENCES clientes(id_cliente)
);

-- ============================================
-- TABLA: reparaciones
-- ============================================

CREATE TABLE reparaciones (
    id_reparacion INT AUTO_INCREMENT PRIMARY KEY,

    id_ticket INT NOT NULL,
    id_equipo INT NOT NULL,

    diagnostico TEXT,
    solucion TEXT,

    costo_mano_obra DECIMAL(10,2) DEFAULT 0,

    fecha_inicio DATETIME,
    fecha_fin DATETIME,

    garantia_dias INT DEFAULT 30,

    CONSTRAINT fk_rep_ticket
    FOREIGN KEY (id_ticket)
    REFERENCES tickets(id_ticket),

    CONSTRAINT fk_rep_equipo
    FOREIGN KEY (id_equipo)
    REFERENCES equipos(id_equipo)
);

-- ============================================
-- TABLA: categorias_materiales
-- ============================================

CREATE TABLE categorias_materiales (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- ============================================
-- TABLA: materiales
-- ============================================

CREATE TABLE materiales (
    id_material INT AUTO_INCREMENT PRIMARY KEY,

    id_categoria INT NOT NULL,

    codigo VARCHAR(80),
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,

    unidad ENUM(
        'metro',
        'pieza',
        'caja',
        'rollo'
    ),

    stock DECIMAL(10,2) DEFAULT 0,
    stock_minimo DECIMAL(10,2) DEFAULT 0,

    precio_compra DECIMAL(10,2) DEFAULT 0,
    precio_venta DECIMAL(10,2) DEFAULT 0,

    CONSTRAINT fk_material_categoria
    FOREIGN KEY (id_categoria)
    REFERENCES categorias_materiales(id_categoria)
);

-- ============================================
-- TABLA: tipos_cable
-- ============================================

CREATE TABLE tipos_cable (
    id_tipo_cable INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(100) NOT NULL,

    categoria ENUM(
        'UTP',
        'Fibra',
        'Coaxial',
        'Electrico'
    ),

    metros_por_rollo INT,
    precio_rollo DECIMAL(10,2),

    color VARCHAR(50),

    observaciones TEXT
);

-- ============================================
-- TABLA: proyectos
-- ============================================

CREATE TABLE proyectos (
    id_proyecto INT AUTO_INCREMENT PRIMARY KEY,

    id_cliente INT NOT NULL,

    nombre VARCHAR(200) NOT NULL,

    tipo ENUM(
        'camaras',
        'redes',
        'mixto'
    ),

    descripcion TEXT,
    direccion TEXT,

    fecha_inicio DATE,
    fecha_fin DATE,

    estado ENUM(
        'planeacion',
        'ejecucion',
        'pausado',
        'finalizado'
    ) DEFAULT 'planeacion',

    costo_total DECIMAL(12,2) DEFAULT 0,

    CONSTRAINT fk_proyecto_cliente
    FOREIGN KEY (id_cliente)
    REFERENCES clientes(id_cliente)
);

-- ============================================
-- TABLA: proyecto_materiales
-- ============================================

CREATE TABLE proyecto_materiales (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,

    id_proyecto INT NOT NULL,
    id_material INT NOT NULL,

    cantidad DECIMAL(10,2),
    costo_unitario DECIMAL(10,2),
    subtotal DECIMAL(10,2),

    CONSTRAINT fk_pm_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto),

    CONSTRAINT fk_pm_material
    FOREIGN KEY (id_material)
    REFERENCES materiales(id_material)
);

-- ============================================
-- TABLA: proyecto_cableado
-- ============================================

CREATE TABLE proyecto_cableado (
    id_cableado INT AUTO_INCREMENT PRIMARY KEY,

    id_proyecto INT NOT NULL,
    id_tipo_cable INT NOT NULL,

    origen VARCHAR(150),
    destino VARCHAR(150),

    distancia_metros DECIMAL(10,2),
    metros_instalados DECIMAL(10,2),

    porcentaje_desperdicio DECIMAL(5,2) DEFAULT 10,

    metros_reales DECIMAL(10,2),
    metros_facturados DECIMAL(10,2),

    tipo_instalacion ENUM(
        'horizontal',
        'vertical',
        'troncal',
        'camara',
        'wifi'
    ),

    canalizacion VARCHAR(150),

    numero_nodos INT,
    numero_conectores INT,

    observaciones TEXT,

    CONSTRAINT fk_pc_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto),

    CONSTRAINT fk_pc_cable
    FOREIGN KEY (id_tipo_cable)
    REFERENCES tipos_cable(id_tipo_cable)
);

-- ============================================
-- TABLA: equipos_red
-- ============================================

CREATE TABLE equipos_red (
    id_equipo_red INT AUTO_INCREMENT PRIMARY KEY,

    marca VARCHAR(100),
    modelo VARCHAR(100),

    tipo ENUM(
        'switch',
        'router',
        'access_point',
        'firewall',
        'rack',
        'patch_panel',
        'nvr',
        'ups'
    ),

    puertos INT,
    velocidad VARCHAR(50),

    poe BOOLEAN DEFAULT FALSE,

    precio DECIMAL(10,2)
);

-- ============================================
-- TABLA: proyecto_equipos_red
-- ============================================

CREATE TABLE proyecto_equipos_red (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,

    id_proyecto INT NOT NULL,
    id_equipo_red INT NOT NULL,

    cantidad INT,
    subtotal DECIMAL(10,2),

    CONSTRAINT fk_per_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto),

    CONSTRAINT fk_per_equipo
    FOREIGN KEY (id_equipo_red)
    REFERENCES equipos_red(id_equipo_red)
);

-- ============================================
-- TABLA: camaras
-- ============================================

CREATE TABLE camaras (
    id_camara INT AUTO_INCREMENT PRIMARY KEY,

    marca VARCHAR(100),
    modelo VARCHAR(100),

    resolucion VARCHAR(50),

    tipo ENUM(
        'bullet',
        'domo',
        'ptz'
    ),

    poe BOOLEAN DEFAULT FALSE,

    vision_nocturna BOOLEAN DEFAULT TRUE,

    precio DECIMAL(10,2)
);

-- ============================================
-- TABLA: proyecto_camaras
-- ============================================

CREATE TABLE proyecto_camaras (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,

    id_proyecto INT NOT NULL,
    id_camara INT NOT NULL,

    ubicacion VARCHAR(200),

    altura DECIMAL(5,2),

    distancia_cable DECIMAL(10,2),

    CONSTRAINT fk_pcama_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto),

    CONSTRAINT fk_pcama_camara
    FOREIGN KEY (id_camara)
    REFERENCES camaras(id_camara)
);

-- ============================================
-- TABLA: proveedores
-- ============================================

CREATE TABLE proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,

    empresa VARCHAR(150),
    contacto VARCHAR(100),

    telefono VARCHAR(30),
    correo VARCHAR(120),

    direccion TEXT,
    rfc VARCHAR(20),

    estado ENUM(
        'activo',
        'inactivo'
    ) DEFAULT 'activo',

    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLA: compras
-- ============================================

CREATE TABLE compras (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,

    id_proveedor INT NOT NULL,

    factura VARCHAR(100),

    fecha_compra DATE,

    subtotal DECIMAL(12,2),
    iva DECIMAL(12,2),
    total DECIMAL(12,2),

    estado ENUM(
        'pendiente',
        'recibida',
        'cancelada'
    ) DEFAULT 'pendiente',

    observaciones TEXT,

    CONSTRAINT fk_compra_proveedor
    FOREIGN KEY (id_proveedor)
    REFERENCES proveedores(id_proveedor)
);

-- ============================================
-- TABLA: detalle_compras
-- ============================================

CREATE TABLE detalle_compras (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,

    id_compra INT NOT NULL,
    id_material INT NOT NULL,

    cantidad DECIMAL(10,2),
    costo_unitario DECIMAL(10,2),
    subtotal DECIMAL(10,2),

    CONSTRAINT fk_dc_compra
    FOREIGN KEY (id_compra)
    REFERENCES compras(id_compra),

    CONSTRAINT fk_dc_material
    FOREIGN KEY (id_material)
    REFERENCES materiales(id_material)
);

-- ============================================
-- TABLA: entradas_inventario
-- ============================================

CREATE TABLE entradas_inventario (
    id_entrada INT AUTO_INCREMENT PRIMARY KEY,

    id_material INT NOT NULL,
    id_compra INT NULL,

    cantidad DECIMAL(10,2),

    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    usuario_registra INT,

    observaciones TEXT,

    CONSTRAINT fk_ei_material
    FOREIGN KEY (id_material)
    REFERENCES materiales(id_material),

    CONSTRAINT fk_ei_compra
    FOREIGN KEY (id_compra)
    REFERENCES compras(id_compra),

    CONSTRAINT fk_ei_usuario
    FOREIGN KEY (usuario_registra)
    REFERENCES usuarios(id_usuario)
);

-- ============================================
-- TABLA: salidas_inventario
-- ============================================

CREATE TABLE salidas_inventario (
    id_salida INT AUTO_INCREMENT PRIMARY KEY,

    id_material INT NOT NULL,
    id_proyecto INT NULL,

    id_tecnico INT,

    cantidad DECIMAL(10,2),

    tipo_salida ENUM(
        'instalacion',
        'reparacion',
        'garantia',
        'merma',
        'prestamo'
    ),

    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    observaciones TEXT,

    CONSTRAINT fk_si_material
    FOREIGN KEY (id_material)
    REFERENCES materiales(id_material),

    CONSTRAINT fk_si_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto),

    CONSTRAINT fk_si_tecnico
    FOREIGN KEY (id_tecnico)
    REFERENCES usuarios(id_usuario)
);

-- ============================================
-- TABLA: movimientos_inventario
-- ============================================

CREATE TABLE movimientos_inventario (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,

    id_material INT NOT NULL,

    tipo ENUM(
        'entrada',
        'salida',
        'ajuste'
    ),

    cantidad DECIMAL(10,2),

    stock_anterior DECIMAL(10,2),
    stock_nuevo DECIMAL(10,2),

    referencia VARCHAR(150),

    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_mi_material
    FOREIGN KEY (id_material)
    REFERENCES materiales(id_material)
);

-- ============================================
-- TABLA: evidencias_fotograficas
-- ============================================

CREATE TABLE evidencias_fotograficas (
    id_evidencia INT AUTO_INCREMENT PRIMARY KEY,

    id_ticket INT NULL,
    id_proyecto INT NULL,

    tipo ENUM(
        'antes',
        'durante',
        'despues',
        'diagnostico'
    ),

    archivo VARCHAR(255),

    descripcion TEXT,

    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_ef_ticket
    FOREIGN KEY (id_ticket)
    REFERENCES tickets(id_ticket),

    CONSTRAINT fk_ef_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto)
);

-- ============================================
-- TABLA: bitacora_servicio
-- ============================================

CREATE TABLE bitacora_servicio (
    id_bitacora INT AUTO_INCREMENT PRIMARY KEY,

    id_ticket INT NOT NULL,
    id_usuario INT NOT NULL,

    actividad TEXT,

    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_bs_ticket
    FOREIGN KEY (id_ticket)
    REFERENCES tickets(id_ticket),

    CONSTRAINT fk_bs_usuario
    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario)
);

-- ============================================
-- TABLA: garantias
-- ============================================

CREATE TABLE garantias (
    id_garantia INT AUTO_INCREMENT PRIMARY KEY,

    id_reparacion INT NULL,
    id_proyecto INT NULL,

    fecha_inicio DATE,
    fecha_fin DATE,

    condiciones TEXT,

    estado ENUM(
        'vigente',
        'expirada',
        'cancelada'
    ) DEFAULT 'vigente',

    CONSTRAINT fk_garantia_reparacion
    FOREIGN KEY (id_reparacion)
    REFERENCES reparaciones(id_reparacion),

    CONSTRAINT fk_garantia_proyecto
    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto)
);

-- ============================================
-- ÍNDICES
-- ============================================

CREATE INDEX idx_ticket_estado
ON tickets(estado);

CREATE INDEX idx_material_categoria
ON materiales(id_categoria);

CREATE INDEX idx_proyecto_estado
ON proyectos(estado);

CREATE INDEX idx_cliente_nombre
ON clientes(nombre);

CREATE INDEX idx_material_nombre
ON materiales(nombre);

CREATE INDEX idx_proyecto_cliente
ON proyectos(id_cliente);

-- ============================================
-- DATOS INICIALES
-- ============================================

INSERT INTO usuarios (
    nombre,
    correo,
    password,
    rol
)
VALUES
(
    'Administrador Root',
    'root@taller.com',
    SHA2('root123',256),
    'root'
);

INSERT INTO categorias_materiales (nombre)
VALUES
('Cableado'),
('CCTV'),
('Redes'),
('Canalizacion'),
('Energia'),
('Herramientas');

INSERT INTO tipos_cable (
    nombre,
    categoria,
    metros_por_rollo,
    precio_rollo,
    color
)
VALUES
('UTP CAT6','UTP',305,3200,'Azul'),
('UTP CAT5E','UTP',305,2500,'Gris'),
('Fibra OM3','Fibra',500,12000,'Aqua'),
('RG59 CCTV','Coaxial',305,4200,'Negro');

-- ============================================
-- FIN DEL SCRIPT
-- ============================================