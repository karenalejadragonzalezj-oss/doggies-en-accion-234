<?php
$entorno = strtolower((string) (getenv('APP_ENV') ?: 'development'));
$host = (string) (getenv('DB_HOST') ?: 'localhost');
$baseDatos = (string) (getenv('DB_NAME') ?: 'doggies234');
$usuario = (string) (getenv('DB_USER') ?: 'root');
$contrasena = (string) (getenv('DB_PASSWORD') ?: '');
$puerto = (string) (getenv('DB_PORT') ?: '3306');

function crearBaseYTablasSiFaltan(string $host, string $usuario, string $contrasena, string $baseDatos, string $puerto): void
{
    $conexionInicial = new PDO(
        "mysql:host=$host;port=$puerto;charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $conexionInicial->exec(
        "CREATE DATABASE IF NOT EXISTS `$baseDatos`
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci"
    );

    $conexionInicial->exec("USE `$baseDatos`");

    $sqlSchema = <<<'SQL'
CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  contrasena_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin', 'voluntario', 'usuario') NOT NULL DEFAULT 'usuario',
  activo BOOLEAN NOT NULL DEFAULT TRUE,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS intentos_login (
  ip_address VARCHAR(45) NOT NULL PRIMARY KEY,
  intentos INT UNSIGNED NOT NULL DEFAULT 0,
  ultimo_intento TIMESTAMP NULL DEFAULT NULL,
  bloqueado_hasta TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS perros (
  id_perro INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  edad INT UNSIGNED NULL,
  sexo ENUM('Hembra', 'Macho') NULL,
  tamano ENUM('Pequeño', 'Mediano', 'Grande') NULL,
  foto VARCHAR(255) NULL,
  historia TEXT NULL,
  salud TEXT NULL,
  vacunas_aplicadas TEXT NULL,
  vacunas_faltantes TEXT NULL,
  necesidades TEXT NULL,
  estado ENUM('Disponible', 'En proceso de adopción', 'Adoptado')
    NOT NULL DEFAULT 'Disponible',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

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

CREATE TABLE IF NOT EXISTS comentarios (
  id_comentario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_autor VARCHAR(80) NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  valoracion TINYINT UNSIGNED NOT NULL DEFAULT 5,
  aprobado BOOLEAN NOT NULL DEFAULT FALSE,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_comentarios_aprobados_fecha (aprobado, creado_en)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS solicitudes_voluntariado (
  id_solicitud INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(10) NOT NULL,
  area VARCHAR(60) NOT NULL,
  disponibilidad VARCHAR(120) NOT NULL,
  experiencia TEXT NULL,
  estado ENUM('Pendiente', 'Contactado', 'Aceptado', 'No aceptado')
    NOT NULL DEFAULT 'Pendiente',
  creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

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
SQL;

    foreach (array_filter(explode(';', $sqlSchema), 'trim') as $sentencia) {
        $conexionInicial->exec($sentencia . ';');
    }

    $columnasPerros = $conexionInicial
        ->query('SHOW COLUMNS FROM perros')
        ->fetchAll(PDO::FETCH_COLUMN, 0);
    foreach ([
        'salud' => 'TEXT NULL',
        'vacunas_aplicadas' => 'TEXT NULL',
        'vacunas_faltantes' => 'TEXT NULL',
    ] as $columna => $definicion) {
        if (!in_array($columna, $columnasPerros, true)) {
            $conexionInicial->exec("ALTER TABLE perros ADD `$columna` $definicion");
        }
    }

    $columnasComentarios = $conexionInicial
        ->query('SHOW COLUMNS FROM comentarios')
        ->fetchAll(PDO::FETCH_COLUMN, 0);
    if (!in_array('valoracion', $columnasComentarios, true)) {
        $conexionInicial->exec(
            'ALTER TABLE comentarios ADD valoracion TINYINT UNSIGNED NOT NULL DEFAULT 5'
        );
    }

    $columnasDonaciones = $conexionInicial
        ->query('SHOW COLUMNS FROM donaciones')
        ->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!in_array('nombre', $columnasDonaciones, true)) {
        $conexionInicial->exec('ALTER TABLE donaciones ADD nombre VARCHAR(100) NULL AFTER id_donacion');
    }

    if (!in_array('apellido', $columnasDonaciones, true)) {
        $conexionInicial->exec('ALTER TABLE donaciones ADD apellido VARCHAR(150) NOT NULL DEFAULT "" AFTER nombre');
    }

    if (!in_array('Tipo_donacion', $columnasDonaciones, true)) {
        $conexionInicial->exec(
            "ALTER TABLE donaciones
             ADD Tipo_donacion ENUM('Apoyo economico', 'Insumos')
             NOT NULL DEFAULT 'Insumos' AFTER apellido"
        );
        if (in_array('tipo', $columnasDonaciones, true)) {
            $conexionInicial->exec(
                "UPDATE donaciones SET Tipo_donacion =
                 CASE WHEN tipo = 'Voluntariado' THEN 'Insumos'
                      ELSE 'Insumos' END"
            );
            $conexionInicial->exec(
                "UPDATE donaciones SET Tipo_donacion = 'Apoyo economico'
                 WHERE tipo IN ('Otro') AND detalle LIKE '%efectivo%'"
            );
        }
    }

    if (in_array('donante', $columnasDonaciones, true)) {
        $conexionInicial->exec(
            "UPDATE donaciones
             SET nombre = CASE WHEN nombre IS NULL OR nombre = ''
                               THEN COALESCE(donante, 'Donante') ELSE nombre END,
                 apellido = COALESCE(NULLIF(apellido, ''), '')"
        );
    }

    $columnasDonaciones = $conexionInicial
        ->query('SHOW COLUMNS FROM donaciones')
        ->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!in_array('detalle', $columnasDonaciones, true)) {
        $conexionInicial->exec('ALTER TABLE donaciones ADD detalle VARCHAR(150) NULL');
    }

    if (!in_array('estado', $columnasDonaciones, true)) {
        $conexionInicial->exec(
            "ALTER TABLE donaciones
             ADD estado ENUM('Pendiente', 'Recibida', 'Cancelada')
             NOT NULL DEFAULT 'Pendiente'"
        );
    }

    $columnasSolicitudes = $conexionInicial
        ->query('SHOW COLUMNS FROM solicitudes_adopcion')
        ->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!in_array('nombre', $columnasSolicitudes, true)) {
        $conexionInicial->exec("ALTER TABLE solicitudes_adopcion ADD nombre VARCHAR(100) NOT NULL DEFAULT 'Usuario' AFTER id_solicitud");
    }
    if (!in_array('correo', $columnasSolicitudes, true)) {
        $conexionInicial->exec("ALTER TABLE solicitudes_adopcion ADD correo VARCHAR(150) NOT NULL DEFAULT 'sin-correo@example.com' AFTER nombre");
    }
    if (!in_array('telefono', $columnasSolicitudes, true)) {
        $conexionInicial->exec("ALTER TABLE solicitudes_adopcion ADD telefono VARCHAR(20) NOT NULL DEFAULT '' AFTER correo");
    }
    if (!in_array('perrito', $columnasSolicitudes, true)) {
        $conexionInicial->exec('ALTER TABLE solicitudes_adopcion ADD perrito VARCHAR(100) NULL AFTER telefono');
    }
    if (!in_array('creada_en', $columnasSolicitudes, true)) {
        if (in_array('creado_en', $columnasSolicitudes, true)) {
            $conexionInicial->exec('ALTER TABLE solicitudes_adopcion ADD creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER estado');
            $conexionInicial->exec('UPDATE solicitudes_adopcion SET creada_en = creado_en');
        } else {
            $conexionInicial->exec('ALTER TABLE solicitudes_adopcion ADD creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER estado');
        }
    }

    $estadoSolicitudes = $conexionInicial
        ->query("SHOW COLUMNS FROM solicitudes_adopcion WHERE Field = 'estado'")
        ->fetch(PDO::FETCH_ASSOC);
    if ($estadoSolicitudes && strpos((string) $estadoSolicitudes['Type'], 'En revisión') !== false) {
        $conexionInicial->exec("UPDATE solicitudes_adopcion SET estado = 'Pendiente' WHERE estado = 'En revisión'");
        $conexionInicial->exec("ALTER TABLE solicitudes_adopcion MODIFY estado ENUM('Pendiente', 'Aprobada', 'Rechazada') NOT NULL DEFAULT 'Pendiente'");
    }
}

try {
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $baseDatos)) {
        throw new RuntimeException('El nombre de la base de datos configurado no es válido.');
    }
    if (!ctype_digit($puerto) || (int) $puerto < 1 || (int) $puerto > 65535) {
        throw new RuntimeException('El puerto de la base de datos configurado no es válido.');
    }

    // En desarrollo se conserva la creación automática usada por XAMPP.
    // En producción, el esquema se importa una sola vez desde database/schema.sql.
    if ($entorno !== 'production') {
        crearBaseYTablasSiFaltan($host, $usuario, $contrasena, $baseDatos, $puerto);
    }

    $pdo = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (Throwable $error) {
    error_log($error->getMessage());
    exit('No se pudo conectar con la base de datos. Revisa la configuración y que MySQL esté disponible.');
}