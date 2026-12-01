Use doggies234;

CREATE TABLE IF NOT EXISTS donaciones (
  id_donacion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(150) NOT NULL,
  Tipo_donacion ENUM('Apoyo economico', 'Insumos')
   NOT NULL DEFAULT 'Apoyo economico',
  detalle VARCHAR(150) NULL,
  estado ENUM('Pendiente', 'Recibida', 'Cancelada')
   NOT NULL DEFAULT 'Pendiente',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

