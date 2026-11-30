//*Procesar-voluntariado.php*/ */
<?php
require_once __DIR__ . '/adoptar/datos_validacion.php';
iniciarSesionFormulario();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: voluntariado.php');
    exit;
}

$leerCampo = static function ($campo) {
    return is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
};

$valores = [
    'nombre' => $leerCampo('nombre'),
    'correo' => $leerCampo('correo'),
    'telefono' => $leerCampo('telefono'),
    'area' => $leerCampo('area'),
    'disponibilidad' => $leerCampo('disponibilidad'),
    'experiencia' => $leerCampo('experiencia'),
    'consentimiento' => $leerCampo('consentimiento'),
];

$errorProteccion = validarProteccionFormulario(
    'registro-voluntariado',
    $_POST['token_formulario'] ?? null,
    $_POST['sitio_web'] ?? ''
);

if ($errorProteccion !== null) {
    $_SESSION['_voluntariado_formulario'] = [
        'mensaje' => 'No se pudo validar la inscripción. Recarga el formulario e inténtalo nuevamente.',
        'valores' => [],
        'errores' => [],
    ];
    header('Location: voluntariado.php?registro=datos#registro');
    exit;
}

$errores = [];
if (!validarNombre($valores['nombre'])) {
    $errores['nombre'] = 'Escribe un nombre válido de hasta 100 caracteres.';
}
if (!validarCorreo($valores['correo']) || strlen($valores['correo']) > 150) {
    $errores['correo'] = 'Escribe un correo electrónico válido de máximo 150 caracteres.';
}
if (!preg_match('/^[0-9]{10}$/', $valores['telefono']) || !validarTelefono($valores['telefono'])) {
    $errores['telefono'] = 'Ingresa un teléfono celular válido de 10 dígitos.';
}

$areasPermitidas = [
    'Paseos y convivencia',
    'Limpieza y bienestar',
    'Apoyo en eventos',
    'Difusión y creatividad',
    'Otra o varias actividades',
];
if (!in_array($valores['area'], $areasPermitidas, true)) {
    $errores['area'] = 'Selecciona una actividad válida.';
}
if (!preg_match('/^.{2,120}$/us', $valores['disponibilidad']) || contieneSpam($valores['disponibilidad'])) {
    $errores['disponibilidad'] = 'Describe tu disponibilidad en 2 a 120 caracteres, sin enlaces.';
}
if (
    $valores['experiencia'] !== ''
    && !validarTextoPersonal($valores['experiencia'])
) {
    $errores['experiencia'] = 'La respuesta opcional debe tener entre 10 y 1000 caracteres, sin enlaces.';
}
if ($valores['consentimiento'] !== '1') {
    $errores['consentimiento'] = 'Necesitamos tu autorización para dar seguimiento a la inscripción.';
}

if ($errores !== []) {
    $_SESSION['_voluntariado_formulario'] = [
        'valores' => $valores,
        'errores' => $errores,
    ];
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
        ':nombre' => $valores['nombre'],
        ':correo' => $valores['correo'],
        ':telefono' => $valores['telefono'],
        ':area' => $valores['area'],
        ':disponibilidad' => $valores['disponibilidad'],
        ':experiencia' => $valores['experiencia'] !== '' ? $valores['experiencia'] : null,
    ]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    $_SESSION['_voluntariado_formulario'] = [
        'mensaje' => 'No pudimos guardar tu inscripción. Inténtalo nuevamente más tarde.',
        'valores' => $valores,
        'errores' => [],
    ];
    header('Location: voluntariado.php?registro=error#registro');
    exit;
} //ratas unidas jamas seran vencidas

header('Location: voluntariado.php?registro=ok#registro');
exit;
