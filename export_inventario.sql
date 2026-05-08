-- Project: Workshop Management System
-- Author: Ovedci@gmail.com and Pedro Cifuentes
-- Elaboration Date: 2026-05-08
-- Version: 1.1.1
-- Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
-- ============================================
-- Exportar inventario completo y resumen de movimientos
-- ============================================

-- 1) Consulta principal del inventario actual
SELECT
    m.id_material,
    cm.nombre AS categoria,
    m.codigo,
    m.nombre,
    m.descripcion,
    m.unidad,
    m.stock,
    m.stock_minimo,
    m.precio_compra,
    m.precio_venta,
    COALESCE((
        SELECT SUM(cantidad)
        FROM entradas_inventario ei
        WHERE ei.id_material = m.id_material
    ), 0) AS total_entradas,
    COALESCE((
        SELECT SUM(cantidad)
        FROM salidas_inventario si
        WHERE si.id_material = m.id_material
    ), 0) AS total_salidas,
    COALESCE((
        SELECT SUM(cantidad)
        FROM movimientos_inventario mi
        WHERE mi.id_material = m.id_material
          AND mi.tipo = 'ajuste'
    ), 0) AS total_ajustes,
    COALESCE((
        SELECT MAX(fecha)
        FROM movimientos_inventario mi
        WHERE mi.id_material = m.id_material
    ), m.fecha_creacion) AS ultima_actualizacion
FROM materiales m
LEFT JOIN categorias_materiales cm ON cm.id_categoria = m.id_categoria
ORDER BY cm.nombre, m.nombre;

-- 2) Exportar resultado a archivo CSV (MySQL requiere permisos de archivo y ruta de servidor)
-- Descomentar la siguiente sección si el servidor MySQL tiene permiso para escribir en la ruta.

-- SELECT
--     m.id_material,
--     cm.nombre AS categoria,
--     m.codigo,
--     m.nombre,
--     m.descripcion,
--     m.unidad,
--     m.stock,
--     m.stock_minimo,
--     m.precio_compra,
--     m.precio_venta,
--     COALESCE((
--         SELECT SUM(cantidad)
--         FROM entradas_inventario ei
--         WHERE ei.id_material = m.id_material
--     ), 0) AS total_entradas,
--     COALESCE((
--         SELECT SUM(cantidad)
--         FROM salidas_inventario si
--         WHERE si.id_material = m.id_material
--     ), 0) AS total_salidas,
--     COALESCE((
--         SELECT SUM(cantidad)
--         FROM movimientos_inventario mi
--         WHERE mi.id_material = m.id_material
--           AND mi.tipo = 'ajuste'
--     ), 0) AS total_ajustes,
--     COALESCE((
--         SELECT MAX(fecha)
--         FROM movimientos_inventario mi
--         WHERE mi.id_material = m.id_material
--     ), m.fecha_creacion) AS ultima_actualizacion
-- INTO OUTFILE 'C:/xampp/htdocs/r/export_inventario.csv'
-- FIELDS TERMINATED BY ','
-- ENCLOSED BY '"'
-- LINES TERMINATED BY '\r\n'
-- FROM materiales m
-- LEFT JOIN categorias_materiales cm ON cm.id_categoria = m.id_categoria
-- ORDER BY cm.nombre, m.nombre;
