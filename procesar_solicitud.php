<?php
session_start();

require_once 'conexion.php';

// Solo aceptar solicitudes enviadas mediante POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: solicitud.php');
    exit;
}

// Recibir y limpiar los datos
$nombre = trim($_POST['nombre'] ?? '');
$grado = trim($_POST['grado'] ?? '');
$grupo = strtoupper(trim($_POST['grupo'] ?? ''));
$carrera = trim($_POST['carrera'] ?? '');
$turno = trim($_POST['turno'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');

// Validar campos vacíos
if (
    $nombre === '' ||
    $grado === '' ||
    $grupo === '' ||
    $carrera === '' ||
    $turno === '' ||
    $telefono === ''
) {
    exit('Todos los campos son obligatorios. Regresa al formulario.');
}

// Validar teléfono
if (!preg_match('/^[0-9]{10}$/', $telefono)) {
    exit('El teléfono debe contener exactamente 10 dígitos.');
}

// Validar grado
if (!in_array($grado, ['1', '2', '3', '4', '5', '6'], true)) {
    exit('El grado seleccionado no es válido.');
}

// Validar turno
if (!in_array($turno, ['Matutino', 'Vespertino'], true)) {
    exit('El turno seleccionado no es válido.');
}

// Validar carrera
$carrerasPermitidas = [
    'Programación',
    'Electrónica',
    'Ciberseguridad',
    'Administración de Recursos Humanos',
    'Construcción'
];

if (!in_array($carrera, $carrerasPermitidas, true)) {
    exit('La carrera seleccionada no es válida.');
}

try {

    // Preparar consulta SQL
    $sql = "INSERT INTO solicitudes_adopcion
            (nombre, grado, grupo, carrera, turno, telefono)
            VALUES
            (:nombre, :grado, :grupo, :carrera, :turno, :telefono)";

    $consulta = $pdo->prepare($sql);

    // Guardar los datos
    $consulta->execute([
        ':nombre' => $nombre,
        ':grado' => $grado,
        ':grupo' => $grupo,
        ':carrera' => $carrera,
        ':turno' => $turno,
        ':telefono' => $telefono
    ]);

    // Guardar el identificador de la solicitud
    $_SESSION['solicitud_id'] = $pdo->lastInsertId();

    // Redirigir después de guardar correctamente
    header('Location: proceso-adopcion.php');
    exit;

} catch (PDOException $error) {

    error_log($error->getMessage());

    exit('No se pudo guardar tu solicitud. Inténtalo nuevamente.');
}