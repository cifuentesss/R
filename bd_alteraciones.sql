-- Project: Workshop Management System
-- Author: Ovedci@gmail.com and Pedro Cifuentes
-- Elaboration Date: 2026-05-08
-- Version: 1.1.1
-- Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
-- ============================================
-- ALTER TABLE: índices y restricciones recomendadas
-- Para mejor rendimiento e integridad de datos
-- ============================================

-- Índices adicionales para columnas de búsqueda/join frecuentes
ALTER TABLE tickets
    ADD INDEX idx_ticket_cliente (id_cliente),
    ADD INDEX idx_ticket_usuario_crea (id_usuario_crea),
    ADD INDEX idx_ticket_categoria (categoria),
    ADD INDEX idx_ticket_prioridad (prioridad),
    ADD INDEX idx_ticket_estado (estado);

ALTER TABLE asignacion_ticket
    ADD INDEX idx_asignacion_ticket_ticket (id_ticket),
    ADD INDEX idx_asignacion_ticket_tecnico (id_tecnico);

ALTER TABLE equipos
    ADD INDEX idx_equipo_cliente (id_cliente);

ALTER TABLE reparaciones
    ADD INDEX idx_reparacion_ticket (id_ticket),
    ADD INDEX idx_reparacion_equipo (id_equipo);

ALTER TABLE proyectos
    ADD INDEX idx_proyecto_cliente (id_cliente),
    ADD INDEX idx_proyecto_estado (estado);

ALTER TABLE proyecto_materiales
    ADD INDEX idx_pm_proyecto (id_proyecto),
    ADD INDEX idx_pm_material (id_material);

ALTER TABLE proyecto_cableado
    ADD INDEX idx_pc_proyecto (id_proyecto),
    ADD INDEX idx_pc_tipo_cable (id_tipo_cable);

ALTER TABLE proyecto_equipos_red
    ADD INDEX idx_per_proyecto (id_proyecto),
    ADD INDEX idx_per_equipo (id_equipo_red);

ALTER TABLE proyecto_camaras
    ADD INDEX idx_pcama_proyecto (id_proyecto),
    ADD INDEX idx_pcama_camara (id_camara);

ALTER TABLE compras
    ADD INDEX idx_compra_proveedor (id_proveedor);

ALTER TABLE detalle_compras
    ADD INDEX idx_dc_compra (id_compra),
    ADD INDEX idx_dc_material (id_material);

ALTER TABLE entradas_inventario
    ADD INDEX idx_ei_material (id_material),
    ADD INDEX idx_ei_compra (id_compra),
    ADD INDEX idx_ei_usuario (usuario_registra);

ALTER TABLE salidas_inventario
    ADD INDEX idx_si_material (id_material),
    ADD INDEX idx_si_proyecto (id_proyecto),
    ADD INDEX idx_si_tecnico (id_tecnico);

ALTER TABLE movimientos_inventario
    ADD INDEX idx_mi_material (id_material);

ALTER TABLE evidencias_fotograficas
    ADD INDEX idx_ef_ticket (id_ticket),
    ADD INDEX idx_ef_proyecto (id_proyecto);

ALTER TABLE bitacora_servicio
    ADD INDEX idx_bs_ticket (id_ticket),
    ADD INDEX idx_bs_usuario (id_usuario);

ALTER TABLE materiales
    ADD INDEX idx_material_categoria (id_categoria),
    ADD INDEX idx_material_nombre (nombre);

ALTER TABLE clientes
    ADD INDEX idx_cliente_nombre (nombre);

-- Restricciones de unicidad y consistencia lógica
ALTER TABLE categorias_materiales
    ADD CONSTRAINT uq_categoria_nombre UNIQUE (nombre);

ALTER TABLE tipos_cable
    ADD CONSTRAINT uq_tipos_cable_nombre UNIQUE (nombre);

ALTER TABLE proveedores
    ADD CONSTRAINT uq_proveedores_rfc UNIQUE (rfc);

ALTER TABLE compras
    ADD CONSTRAINT uq_compras_factura UNIQUE (factura);

ALTER TABLE equipos
    ADD CONSTRAINT uq_equipos_serie UNIQUE (serie);

ALTER TABLE proyecto_materiales
    ADD CONSTRAINT uq_pm_proyecto_material UNIQUE (id_proyecto, id_material);

ALTER TABLE proyecto_equipos_red
    ADD CONSTRAINT uq_per_proyecto_equipo UNIQUE (id_proyecto, id_equipo_red);

ALTER TABLE proyecto_camaras
    ADD CONSTRAINT uq_pcama_proyecto_camara UNIQUE (id_proyecto, id_camara);

ALTER TABLE asignacion_ticket
    ADD CONSTRAINT uq_asignacion_ticket_tecnico UNIQUE (id_ticket, id_tecnico);

-- Validaciones de exclusividad para referencias opcionales
ALTER TABLE evidencias_fotograficas
    ADD CONSTRAINT chk_ef_unica_referencia CHECK (
        (id_ticket IS NOT NULL AND id_proyecto IS NULL) OR
        (id_ticket IS NULL AND id_proyecto IS NOT NULL)
    );

ALTER TABLE garantias
    ADD CONSTRAINT chk_garantia_unica_referencia CHECK (
        (id_reparacion IS NOT NULL AND id_proyecto IS NULL) OR
        (id_reparacion IS NULL AND id_proyecto IS NOT NULL)
    );

-- Ajustes de integridad referencial para cascada de borrado en entidades dependientes
ALTER TABLE asignacion_ticket
    DROP FOREIGN KEY fk_asig_ticket,
    ADD CONSTRAINT fk_asig_ticket FOREIGN KEY (id_ticket)
        REFERENCES tickets(id_ticket)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE reparaciones
    DROP FOREIGN KEY fk_rep_ticket,
    ADD CONSTRAINT fk_rep_ticket FOREIGN KEY (id_ticket)
        REFERENCES tickets(id_ticket)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE bitacora_servicio
    DROP FOREIGN KEY fk_bs_ticket,
    ADD CONSTRAINT fk_bs_ticket FOREIGN KEY (id_ticket)
        REFERENCES tickets(id_ticket)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE evidencias_fotograficas
    DROP FOREIGN KEY fk_ef_ticket,
    DROP FOREIGN KEY fk_ef_proyecto,
    ADD CONSTRAINT fk_ef_ticket FOREIGN KEY (id_ticket)
        REFERENCES tickets(id_ticket)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    ADD CONSTRAINT fk_ef_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE detalle_compras
    DROP FOREIGN KEY fk_dc_compra,
    ADD CONSTRAINT fk_dc_compra FOREIGN KEY (id_compra)
        REFERENCES compras(id_compra)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE proyecto_materiales
    DROP FOREIGN KEY fk_pm_proyecto,
    ADD CONSTRAINT fk_pm_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE proyecto_equipos_red
    DROP FOREIGN KEY fk_per_proyecto,
    ADD CONSTRAINT fk_per_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE proyecto_cableado
    DROP FOREIGN KEY fk_pc_proyecto,
    ADD CONSTRAINT fk_pc_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE proyecto_camaras
    DROP FOREIGN KEY fk_pcama_proyecto,
    ADD CONSTRAINT fk_pcama_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

ALTER TABLE garantias
    DROP FOREIGN KEY fk_garantia_proyecto,
    ADD CONSTRAINT fk_garantia_proyecto FOREIGN KEY (id_proyecto)
        REFERENCES proyectos(id_proyecto)
        ON DELETE CASCADE
        ON UPDATE CASCADE;

-- Recomendación de ejecución
-- 1) Revisar datos duplicados antes de ejecutar UNIQUE.
-- 2) Hacer copia de seguridad antes de reestructurar claves foráneas.
-- 3) Ajustar ON DELETE/ON UPDATE según políticas de negocio.
