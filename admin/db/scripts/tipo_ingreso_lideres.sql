ALTER TABLE tbl_lideres
ADD COLUMN tipo_ingreso ENUM('manual','excel') NOT NULL DEFAULT 'manual'
AFTER tipo;
