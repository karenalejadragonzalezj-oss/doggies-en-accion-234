<?php
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#comentarios');
    exit;
}

$nombre  = trim((string) ($_POST['nombre_autor'] ?? ''));
$mensaje = trim((string) ($_POST['mensaje'] ?? ''));

$valido = $nombre !== ''
    && $mensaje !== ''
    && mb_strlen($nombre) <= 80
    && mb_strlen($mensaje) <= 500;

if ($valido) {
    try {
        $insertar = $pdo->prepare(
            'INSERT INTO comentarios (nombre_autor, mensaje, aprobado) VALUES (:nombre, :mensaje, 0)'
        );
        $insertar->execute([':nombre' => $nombre, ':mensaje' => $mensaje]);
    } catch (PDOException $ex) {
        $valido = false;
    }
}

header('Location: index.php?comentario=' . ($valido ? 'ok' : 'error') . '#comentarios');
exit;
