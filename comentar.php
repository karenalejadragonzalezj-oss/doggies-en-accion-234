<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/adoptar/datos_validacion.php';

iniciarSesionFormulario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#comentarios');
    exit;
}

$nombre  = trim((string) ($_POST['nombre_autor'] ?? ''));
$mensaje = trim((string) ($_POST['mensaje'] ?? ''));
$valoracionTexto = $_POST['valoracion'] ?? null;
$proteccionInvalida = validarProteccionFormulario(
    'comentario-publico',
    $_POST['token_formulario'] ?? null,
    $_POST['sitio_web'] ?? ''
) !== null;
$valoracionValida = is_string($valoracionTexto)
    && preg_match('/^[1-5]$/', $valoracionTexto) === 1;

$valido = !$proteccionInvalida
    && $valoracionValida
    && $nombre !== ''
    && $mensaje !== ''
    && mb_strlen($nombre) <= 80
    && mb_strlen($mensaje) <= 500;

if ($valido) {
    try {
        $insertar = $pdo->prepare(
            'INSERT INTO comentarios (nombre_autor, mensaje, valoracion, aprobado)
             VALUES (:nombre, :mensaje, :valoracion, 0)'
        );
        $insertar->execute([
            ':nombre' => $nombre,
            ':mensaje' => $mensaje,
            ':valoracion' => (int) $valoracionTexto,
        ]);
    } catch (PDOException $ex) {
        $valido = false;
    }
}

header('Location: index.php?comentario=' . ($valido ? 'ok' : 'error') . '#comentarios');
exit;
