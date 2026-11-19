<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: voluntariado.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$area = trim($_POST['area'] ?? '');
$disponibilidad = trim($_POST['disponibilidad'] ?? '');
$experiencia = trim($_POST['experiencia'] ?? '');
$areasPermitidas = [
    'Paseos y convivencia',
    'Limpieza y bienestar',
    'Apoyo en eventos',
    'Difusión y creatividad',
    'Otra o varias actividades',
];

if (
    $nombre === '' ||
    mb_strlen($nombre) > 100 ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    mb_strlen($correo) > 150 ||
    !preg_match('/^[0-9]{10}$/', $telefono) ||
    !in_array($area, $areasPermitidas, true) ||
    $disponibilidad === '' ||
    mb_strlen($disponibilidad) > 120 ||
    mb_strlen($experiencia) > 1000 ||
    ($_POST['consentimiento'] ?? '') !== '1'
) {
    header('Location: voluntariado.php?registro=datos#registro');
    exit;
}

require_once __DIR__ . '/conexion.php';

try {
    $consulta = $pdo->prepare(
        'INSERT INTO solicitudes_voluntariado
            (nombre, correo, telefono, area, disponibilidad, experiencia)
         VALUES
            (:nombre, :correo, :telefono, :area, :disponibilidad, :experiencia)'
    );
    $consulta->execute([
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':telefono' => $telefono,
        ':area' => $area,
        ':disponibilidad' => $disponibilidad,
        ':experiencia' => $experiencia !== '' ? $experiencia : null,
    ]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    header('Location: voluntariado.php?registro=error#registro');
    exit;
}

header('Location: voluntariado.php?registro=ok#registro');
exit;
