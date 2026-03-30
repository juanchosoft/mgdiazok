ALTER TABLE tbl_lideres
ADD COLUMN validacion_estado VARCHAR(20) NULL AFTER created_at,
ADD COLUMN validado_por INT NULL AFTER validacion_estado,
ADD COLUMN validado_at DATETIME NULL AFTER validado_por,
ADD COLUMN validacion_observacion TEXT NULL AFTER validado_at;
ALTER TABLE tbl_lideres
ADD COLUMN tbl_usuario_id_verificado INT NULL AFTER validado_por;
ALTER TABLE tbl_lideres
ADD COLUMN verificado ENUM('si','no') NOT NULL DEFAULT 'no' AFTER validacion_estado,
ADD COLUMN fecha_verificacion DATETIME NULL AFTER tbl_usuario_id_verificado;
