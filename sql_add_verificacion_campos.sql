-- Script para agregar campos de verificación a la tabla tbl_lideres
-- Ejecutar este script en la base de datos estiempo

USE estiempo;

ALTER TABLE tbl_lideres
ADD COLUMN verificado ENUM('si', 'no') DEFAULT 'no' AFTER habilitado,
ADD COLUMN tbl_usuario_id_verificado INT NULL AFTER verificado,
ADD COLUMN fecha_verificacion DATETIME NULL AFTER tbl_usuario_id_verificado;

-- Opcional: Agregar índice para mejorar consultas
ALTER TABLE tbl_lideres
ADD INDEX idx_verificado (verificado);

-- Verificar que los campos se agregaron correctamente
DESCRIBE tbl_lideres;
