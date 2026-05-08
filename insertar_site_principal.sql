-- ============================================
-- PROYECTO: SITE PRINCIPAL (CENTRO DE DATOS)
-- Autor: Ovedci@gmail.com and Pedro Cifuentes
-- Fecha: 2026-05-08
-- Descripción: Infraestructura completa de telecomunicaciones para edificio corporativo
-- ============================================

USE taller_soporte;

-- ============================================
-- 1. CREAR CLIENTE: SITE PRINCIPAL
-- ============================================
INSERT INTO clientes (tipo, nombre, telefono, correo, direccion, rfc)
VALUES (
    'empresa',
    'SITE PRINCIPAL - CENTRO DE DATOS',
    '+52 1 555-0001',
    'site.principal@datacenter.mx',
    'Piso 5, Edificio Corporativo',
    'SPD-850101-XXX'
);

-- Obtener el ID del cliente recién insertado (será usado como @id_cliente)
SET @id_cliente = LAST_INSERT_ID();

-- ============================================
-- 2. CREAR CATEGORÍAS DE MATERIALES (si no existen)
-- ============================================
INSERT IGNORE INTO categorias_materiales (nombre) VALUES
('Cableado UTP/FTP'),
('Fibra Óptica'),
('Conectores y Accesorios'),
('Equipamiento Activo'),
('Estructuras y Racks'),
('Infraestructura Física'),
('Seguridad Eléctrica'),
('Telefonía');

-- ============================================
-- 3. INSERTAR MATERIALES NECESARIOS
-- ============================================

-- Cable UTP Categoría 6
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'CABLE-UTP-CAT6', 'Cable UTP Categoría 6 - Rollo 305m', 
        'Cable estructurado UTP Cat6 ANSI/TIA/EIA certificado para instalación horizontal y backbone', 
        'rollo', 65, 5, 2500.00, 3500.00
FROM categorias_materiales WHERE nombre = 'Cableado UTP/FTP'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Fibra Óptica OM3
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'FIBRA-OM3-1KM', 'Fibra Óptica OM3 Multimodo - 1km', 
        'Fibra óptica OM3 multimodo para backbone vertical entre pisos, certificada', 
        'rollo', 2, 1, 8000.00, 11000.00
FROM categorias_materiales WHERE nombre = 'Fibra Óptica'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Conectores RJ45 Cat6
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'RJ45-CAT6', 'Conectores RJ45 Categoría 6 - Caja 100 piezas', 
        'Conectores RJ45 blindados para cable Cat6, certificados para transmisión Gigabit', 
        'caja', 10, 2, 450.00, 650.00
FROM categorias_materiales WHERE nombre = 'Conectores y Accesorios'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Patch Panel Cat6 48 puertos
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'PATCH-PANEL-48', 'Patch Panel Cat6 48 Puertos', 
        'Patch panel 48 puertos Cat6 con soporte de montaje en rack 1U, organización horizontal y vertical', 
        'pieza', 5, 1, 4500.00, 6500.00
FROM categorias_materiales WHERE nombre = 'Conectores y Accesorios'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Canaleta de Piso
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'CANALETA-80X40', 'Canaleta Plástica 80x40mm - Rollo 25m', 
        'Canaleta de piso tipo malla para organización de cableado horizontal, capacidad 500 pares', 
        'rollo', 20, 2, 1200.00, 1800.00
FROM categorias_materiales WHERE nombre = 'Infraestructura Física'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Ducto Vertical
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'DUCTO-EMT-100', 'Ducto EMT 100mm - Tramo 3m', 
        'Tubería EMT de acero galvanizado para cableado vertical protegido, incluye accesorios', 
        'pieza', 30, 3, 850.00, 1250.00
FROM categorias_materiales WHERE nombre = 'Infraestructura Física'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Terminales RJ45 Dobles
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'TERMINAL-2RJ45', 'Terminal Doble RJ45 Cat6', 
        'Terminales de pared doble para datos y telefonía, montaje superficial y empotrado, Cat6', 
        'pieza', 500, 50, 85.00, 140.00
FROM categorias_materiales WHERE nombre = 'Conectores y Accesorios'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- UPS 6 KVA
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'UPS-6KVA', 'UPS Online 6 KVA - 3 fases', 
        'Sistema ininterrumpible de potencia 6 KVA con respaldo de 30-45 minutos, gestión de energía integrada', 
        'pieza', 2, 1, 35000.00, 48000.00
FROM categorias_materiales WHERE nombre = 'Seguridad Eléctrica'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- Rack 42U
INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta)
SELECT id_categoria, 'RACK-42U', 'Rack de Piso 42U - Doble Ancho', 
        'Estructura de rack de piso 42U, ancho doble, con cerradura de seguridad y organización modular', 
        'pieza', 3, 1, 18000.00, 26000.00
FROM categorias_materiales WHERE nombre = 'Estructuras y Racks'
ON DUPLICATE KEY UPDATE stock = stock + 1;

-- ============================================
-- 4. INSERTAR TIPOS DE CABLE
-- ============================================

INSERT INTO tipos_cable (nombre, categoria, metros_por_rollo, precio_rollo, color, observaciones)
VALUES 
('UTP Categoría 6 - Horizontal', 'UTP', 305, 2500.00, 'Gris', 'Para distribución horizontal, certificado ANSI/TIA/EIA'),
('Fibra Óptica OM3', 'Fibra', 1000, 8000.00, 'Naranja', 'Multimodo para backbone vertical, 50μm core'),
('UTP Categoría 6 - Backbone', 'UTP', 305, 2800.00, 'Azul', 'Para distribución vertical entre pisos')
ON DUPLICATE KEY UPDATE observaciones = VALUES(observaciones);

-- ============================================
-- 5. INSERTAR EQUIPOS DE RED
-- ============================================

INSERT INTO equipos_red (marca, modelo, tipo, puertos, velocidad, poe, precio)
VALUES
('Cisco', 'Catalyst 3850-48T-L', 'switch', 48, 'Gigabit', TRUE, 25000.00),
('Fortinet', 'FortiGate 300D', 'firewall', 5, 'Gigabit', FALSE, 45000.00),
('Panasonic', 'KX-TDA100D', 'router', 16, 'E1', FALSE, 35000.00),
('TP-Link', 'EAP620', 'access_point', 1, 'WiFi 6', TRUE, 3500.00),
('APC', 'Smart-UPS SRT 6000VA', 'ups', 0, '6KVA', FALSE, 35000.00),
('Hubbell', 'Cat6 48 Port Patch Panel', 'patch_panel', 48, 'Gigabit', FALSE, 4500.00),
('Middle Atlantic', '42U Server Rack', 'rack', 42, 'N/A', FALSE, 18000.00)
ON DUPLICATE KEY UPDATE precio = VALUES(precio);

-- ============================================
-- 6. CREAR PROYECTO: SITE PRINCIPAL
-- ============================================
INSERT INTO proyectos (id_cliente, nombre, tipo, descripcion, direccion, fecha_inicio, estado, costo_total)
VALUES (
    @id_cliente,
    'SITE PRINCIPAL - CENTRO DE DATOS',
    'redes',
    'Infraestructura integral de telecomunicaciones para edificio corporativo 10 pisos. Incluye: Core de red, PBX Panasonic, Switches administrables, Patch panels, UPS 6KVA, Distribución vertical con fibra óptica, Cableado estructurado Cat6, Red WiFi 6 (23 APs), 500 puertos RJ45, 250 extensiones telefónicas digitales, VLAN segmentadas, Certificación Fluke, Cumplimiento ANSI/TIA/EIA-568.',
    'Piso 5 - Área Restringida - Acceso Controlado',
    '2026-05-08',
    'planeacion',
    0.00
);

SET @id_proyecto = LAST_INSERT_ID();

-- ============================================
-- 7. AGREGAR EQUIPOS DE RED AL PROYECTO
-- ============================================

-- Core Switch Cisco 48 puertos
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 1, precio
FROM equipos_red 
WHERE marca = 'Cisco' AND modelo = 'Catalyst 3850-48T-L';

-- Firewall Fortinet
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 1, precio
FROM equipos_red 
WHERE marca = 'Fortinet' AND modelo = 'FortiGate 300D';

-- PBX Panasonic
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 1, precio
FROM equipos_red 
WHERE marca = 'Panasonic' AND modelo = 'KX-TDA100D';

-- Access Points WiFi (23 unidades)
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 23, precio * 23
FROM equipos_red 
WHERE marca = 'TP-Link' AND modelo = 'EAP620';

-- UPS 6 KVA
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 1, precio
FROM equipos_red 
WHERE marca = 'APC' AND modelo = 'Smart-UPS SRT 6000VA';

-- Patch Panels (3 unidades = 144 puertos)
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 3, precio * 3
FROM equipos_red 
WHERE marca = 'Hubbell' AND modelo = 'Cat6 48 Port Patch Panel';

-- Racks (2 unidades)
INSERT INTO proyecto_equipos_red (id_proyecto, id_equipo_red, cantidad, subtotal)
SELECT @id_proyecto, id_equipo_red, 2, precio * 2
FROM equipos_red 
WHERE marca = 'Middle Atlantic' AND modelo = '42U Server Rack';

-- ============================================
-- 8. AGREGAR CABLEADO ESTRUCTURADO AL PROYECTO
-- ============================================

-- Cableado Horizontal por Piso (50 puertos x 10 pisos = 500 puertos)
-- 500 puertos x 35 metros promedio = 17,500 metros + 10% desperdicio = 19,250 metros
INSERT INTO proyecto_cableado (id_proyecto, id_tipo_cable, origen, destino, distancia_metros, 
                                porcentaje_desperdicio, tipo_instalacion, canalizacion, 
                                numero_nodos, numero_conectores, observaciones)
SELECT @id_proyecto, id_tipo_cable, 
        'Site Principal Piso 5', 'Estaciones de Trabajo Pisos 1-10',
        19250, 10, 'horizontal', 'Canaleta de piso tipo malla',
        500, 1000, 'Instalación de 500 puertos RJ45 dobles (datos + telefonía), distribuidos en 10 pisos'
FROM tipos_cable 
WHERE nombre = 'UTP Categoría 6 - Horizontal';

-- Cableado Backbone Vertical (Fibra Óptica)
INSERT INTO proyecto_cableado (id_proyecto, id_tipo_cable, origen, destino, distancia_metros,
                                porcentaje_desperdicio, tipo_instalacion, canalizacion,
                                numero_nodos, numero_conectores, observaciones)
SELECT @id_proyecto, id_tipo_cable,
        'Site Principal Piso 5', 'Pisos 1-10',
        1500, 5, 'vertical', 'Ducto EMT 100mm galvanizado',
        30, 60, 'Fibra óptica OM3 para interconexión de pisos, 30 nodos estratégicos (3 por piso)'
FROM tipos_cable
WHERE nombre = 'Fibra Óptica OM3';

-- ============================================
-- 9. AGREGAR MATERIALES AL PROYECTO
-- ============================================

-- Cable UTP Cat6 (65 rollos = 19,825 metros)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 65, precio_compra, precio_compra * 65
FROM materiales 
WHERE codigo = 'CABLE-UTP-CAT6';

-- Fibra Óptica OM3 (2 rollos = 2,000 metros)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 2, precio_compra, precio_compra * 2
FROM materiales 
WHERE codigo = 'FIBRA-OM3-1KM';

-- Conectores RJ45 Cat6 (10 cajas = 1,000 conectores)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 10, precio_compra, precio_compra * 10
FROM materiales 
WHERE codigo = 'RJ45-CAT6';

-- Patch Panels (3 unidades)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 3, precio_compra, precio_compra * 3
FROM materiales 
WHERE codigo = 'PATCH-PANEL-48';

-- Terminales RJ45 Dobles (500 unidades - 10 pisos x 25 terminales x 2 puertos)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 500, precio_compra, precio_compra * 500
FROM materiales 
WHERE codigo = 'TERMINAL-2RJ45';

-- Canaleta de Piso (20 rollos = 500 metros)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 20, precio_compra, precio_compra * 20
FROM materiales 
WHERE codigo = 'CANALETA-80X40';

-- Ducto Vertical (30 tramos = 90 metros)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 30, precio_compra, precio_compra * 30
FROM materiales 
WHERE codigo = 'DUCTO-EMT-100';

-- UPS 6 KVA (1 unidad)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 1, precio_compra, precio_compra * 1
FROM materiales 
WHERE codigo = 'UPS-6KVA';

-- Racks 42U (2 unidades)
INSERT INTO proyecto_materiales (id_proyecto, id_material, cantidad, costo_unitario, subtotal)
SELECT @id_proyecto, id_material, 2, precio_compra, precio_compra * 2
FROM materiales 
WHERE codigo = 'RACK-42U';

-- ============================================
-- 10. ACTUALIZAR COSTO TOTAL DEL PROYECTO
-- ============================================
UPDATE proyectos
SET costo_total = (
    SELECT COALESCE(SUM(subtotal), 0)
    FROM proyecto_materiales
    WHERE id_proyecto = @id_proyecto
) + (
    SELECT COALESCE(SUM(subtotal), 0)
    FROM proyecto_equipos_red
    WHERE id_proyecto = @id_proyecto
)
WHERE id_proyecto = @id_proyecto;

-- ============================================
-- 11. CREAR TICKET INICIAL DE GESTIÓN DEL PROYECTO
-- ============================================

-- Obtener un usuario técnico (root o admin)
SET @id_usuario = 1;

INSERT INTO tickets (id_cliente, id_usuario_crea, titulo, descripcion, prioridad, 
                      estado, categoria, fecha_apertura)
VALUES (
    @id_cliente,
    @id_usuario,
    'GESTIÓN: SITE PRINCIPAL - Centro de Datos',
    'Ticket de gestión para proyecto integral de infraestructura de telecomunicaciones. '
    'Incluye: Planificación, adquisición de materiales y equipos, instalación de cableado estructurado, '
    'configuración de equipos activos (Core Switch, Firewall, PBX Panasonic), '
    'implementación de VLAN segmentadas, cobertura WiFi 6 (23 APs), certificación Fluke, '
    'instalación de 500 puertos RJ45 dobles en 10 pisos y 250 extensiones telefónicas digitales.',
    'alta',
    'abierto',
    'redes',
    NOW()
);

-- ============================================
-- CONFIRMACIÓN DE INSERCIÓN
-- ============================================
SELECT 
    'PROYECTO AGREGADO EXITOSAMENTE' as estado,
    c.nombre as cliente,
    p.nombre as proyecto,
    p.descripcion,
    p.costo_total as costo_estimado,
    (SELECT COUNT(*) FROM proyecto_materiales WHERE id_proyecto = p.id_proyecto) as materiales,
    (SELECT COUNT(*) FROM proyecto_equipos_red WHERE id_proyecto = p.id_proyecto) as equipos,
    p.fecha_inicio as inicio_planeacion
FROM proyectos p
INNER JOIN clientes c ON p.id_cliente = c.id_cliente
WHERE p.id_proyecto = @id_proyecto;
