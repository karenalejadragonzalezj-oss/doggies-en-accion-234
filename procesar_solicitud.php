<?php
require_once __DIR__ . '/adoptar/datos_validacion.php';
iniciarSesionFormulario();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: solicitud.php');
    exit;
}

$leerCampo = static function ($campo) {
    return is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
};

$valores = [
    'nombre' => $leerCampo('nombre'),
    'correo' => $leerCampo('correo'),
    'grado' => $leerCampo('grado'),
    'grupo' => strtoupper($leerCampo('grupo')),
    'carrera' => $leerCampo('carrera'),
    'turno' => $leerCampo('turno'),
    'telefono' => $leerCampo('telefono'),
    'perrito' => $leerCampo('perrito'),
    'motivo' => $leerCampo('motivo'),
];

$errorProteccion = validarProteccionFormulario(
    'solicitud-escolar',
    $_POST['token_formulario'] ?? null,
    $_POST['sitio_web'] ?? ''
);

if ($errorProteccion !== null) {
    $_SESSION['_solicitud_formulario'] = [
        'mensaje' => 'No se pudo validar la solicitud. Recarga el formulario e inténtalo nuevamente.',
        'valores' => [],
        'errores' => [],
    ];
    header('Location: solicitud.php');
    exit;
}

$errores = [];
if (!validarNombre($valores['nombre'])) {
    $errores['nombre'] = 'Escribe un nombre válido de hasta 100 caracteres.';
}
if (!validarCorreo($valores['correo']) || strlen($valores['correo']) > 150) {
    $errores['correo'] = 'Escribe un correo electrónico válido de máximo 150 caracteres.';
}
if (!in_array($valores['grado'], ['1', '2', '3', '4', '5', '6'], true)) {
    $errores['grado'] = 'Selecciona un grado válido.';
}
if (!preg_match('/^[A-Z0-9]{1,4}$/', $valores['grupo'])) {
    $errores['grupo'] = 'Escribe un grupo de hasta 4 letras o números.';
}

$carrerasPermitidas = [
    'Programación',
    'Electrónica',
    'Ciberseguridad',
    'Administración de Recursos Humanos',
    'Construcción',
];
if (!in_array($valores['carrera'], $carrerasPermitidas, true)) {
    $errores['carrera'] = 'Selecciona una carrera válida.';
}
if (!in_array($valores['turno'], ['Matutino', 'Vespertino'], true)) {
    $errores['turno'] = 'Selecciona un turno válido.';
}
if (!preg_match('/^[0-9]{10}$/', $valores['telefono']) || !validarTelefono($valores['telefono'])) {
    $errores['telefono'] = 'Ingresa un teléfono celular válido de 10 dígitos.';
}
if ($valores['perrito'] !== '' && (!preg_match('/^.{1,100}$/us', $valores['perrito']) || contieneSpam($valores['perrito']))) {
    $errores['perrito'] = 'Escribe un nombre de perrito válido de hasta 100 caracteres.';
}
if (!validarTextoPersonal($valores['motivo'])) {
    $errores['motivo'] = 'Escribe un motivo de adopción de entre 10 y 1000 caracteres.';
}

if ($errores !== []) {
    $_SESSION['_solicitud_formulario'] = [
        'mensaje' => 'Revisa los campos marcados e inténtalo nuevamente.',
        'valores' => $valores,
        'errores' => $errores,
    ];
    header('Location: solicitud.php');
    exit;
}

require_once __DIR__ . '/conexion.php';

try {
    $consulta = $pdo->prepare(
        'INSERT INTO solicitudes_adopcion
            (nombre, correo, telefono, perrito, motivo, grado, grupo, carrera, turno)
         VALUES
            (:nombre, :correo, :telefono, :perrito, :motivo, :grado, :grupo, :carrera, :turno)'
    );
    $consulta->execute([
        ':nombre' => $valores['nombre'],
        ':correo' => $valores['correo'],
        ':telefono' => $valores['telefono'],
        ':perrito' => $valores['perrito'] !== '' ? $valores['perrito'] : null,
        ':motivo' => $valores['motivo'],
        ':grado' => $valores['grado'],
        ':grupo' => $valores['grupo'],
        ':carrera' => $valores['carrera'],
        ':turno' => $valores['turno'],
    ]);

    $_SESSION['solicitud_id'] = $pdo->lastInsertId();
    header('Location: proceso-adopcion.php');
    exit;
} catch (PDOException $error) {
    error_log($error->getMessage());
    $_SESSION['_solicitud_formulario'] = [
        'mensaje' => 'No se pudo guardar tu solicitud. Inténtalo nuevamente más tarde.',
        'valores' => $valores,
        'errores' => [],
    ];
    header('Location: solicitud.php');
    exit;
}
