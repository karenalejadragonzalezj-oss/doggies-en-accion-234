CREATE TABLE IF NOT EXISTS solicitudes_adopcion (
  id_solicitud INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  perrito VARCHAR(100) NULL,
  motivo TEXT NOT NULL,
  estado ENUM('Pendiente', 'Aprobada', 'Rechazada')
    NOT NULL DEFAULT 'Pendiente',
  creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;