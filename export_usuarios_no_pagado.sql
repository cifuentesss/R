-- Project: Workshop Management System
-- Author: Ovedci@gmail.com and Pedro Cifuentes
-- Elaboration Date: 2026-05-08
-- Version: 1.1.1
-- Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
-- ============================================
-- Exportar clientes/usuarios con proyectos no pagados completamente
-- ============================================

-- Nota: este script asume que existe una tabla de pagos para proyectos.
-- Si tu esquema no tiene esta tabla, crea una similar a continuación.

CREATE TABLE IF NOT EXISTS pagos_proyecto (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_proyecto INT NOT NULL,
    fecha_pago DATE NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    tipo_pago ENUM('anticipo','parcial','saldo') DEFAULT 'parcial',
    referencia VARCHAR(150),
    CONSTRAINT fk_pago_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Consulta de proyectos con saldo pendiente
-- Se recomienda usar esta consulta para detectar clientes/usuarios que no han pagado completamente.

SELECT
    COALESCE(u.id_usuario, 0) AS id_usuario,
    COALESCE(u.nombre, c.nombre) AS nombre_usuario,
    COALESCE(u.correo, c.correo) AS correo,
    c.id_cliente,
    p.id_proyecto,
    p.nombre AS proyecto,
    p.costo_total,
    COALESCE(SUM(pp.monto), 0) AS monto_pagado,
    p.costo_total - COALESCE(SUM(pp.monto), 0) AS saldo_pendiente,
    p.estado AS estado_proyecto
FROM proyectos p
JOIN clientes c ON c.id_cliente = p.id_cliente
LEFT JOIN usuarios u ON u.correo = c.correo AND u.rol = 'cliente'
LEFT JOIN pagos_proyecto pp ON pp.id_proyecto = p.id_proyecto
GROUP BY p.id_proyecto, c.id_cliente, u.id_usuario
HAVING saldo_pendiente > 0
ORDER BY saldo_pendiente DESC;

-- Exportar el resultado a CSV si el servidor MySQL tiene permisos de escritura
-- DESCOMENTA esta sección solo si tienes permisos adecuados.

-- SELECT
--     COALESCE(u.id_usuario, 0) AS id_usuario,
--     COALESCE(u.nombre, c.nombre) AS nombre_usuario,
--     COALESCE(u.correo, c.correo) AS correo,
--     c.id_cliente,
--     p.id_proyecto,
--     p.nombre AS proyecto,
--     p.costo_total,
--     COALESCE(SUM(pp.monto), 0) AS monto_pagado,
--     p.costo_total - COALESCE(SUM(pp.monto), 0) AS saldo_pendiente,
--     p.estado AS estado_proyecto
-- INTO OUTFILE 'C:/xampp/htdocs/r/export_proyectos_no_pagados.csv'
-- FIELDS TERMINATED BY ','
-- ENCLOSED BY '"'
-- LINES TERMINATED BY '\r\n'
-- FROM proyectos p
-- JOIN clientes c ON c.id_cliente = p.id_cliente
-- LEFT JOIN usuarios u ON u.correo = c.correo AND u.rol = 'cliente'
-- LEFT JOIN pagos_proyecto pp ON pp.id_proyecto = p.id_proyecto
-- GROUP BY p.id_proyecto, c.id_cliente, u.id_usuario
-- HAVING saldo_pendiente > 0
-- ORDER BY saldo_pendiente DESC;
