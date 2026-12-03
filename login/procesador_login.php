<?php
$cookiePath = '/';
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
require_once __DIR__ . '/../conexion.php';

$maxIntentos = 5;
$tiempoBloqueo = 15;
$tiempoContador = 15;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$correo = trim((string) ($_POST['correo'] ?? ''));
$contrasena = (string) ($_POST['contrasena'] ?? '');

if ($correo === '' || $contrasena === '') {
    http_response_code(400);
    exit('Correo y contraseña son obligatorios.');
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '';

if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP)) {
    http_response_code(400);
    exit('No se pudo verificar la dirección de conexión.');
}

try {
    $sql = "SELECT intentos, ultimo_intento, bloqueado_hasta
            FROM intentos_login
            WHERE ip_address = :ip";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':ip' => $ip]);
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($registro && !empty($registro['bloqueado_hasta']) && strtotime((string) $registro['bloqueado_hasta']) > time()) {
        http_response_code(429);
        exit('Demasiados intentos fallidos. Inténtalo nuevamente después de 15 minutos.');
    }

    if ($registro && !empty($registro['bloqueado_hasta']) && strtotime((string) $registro['bloqueado_hasta']) <= time()) {
        $stmt = $pdo->prepare(
            "UPDATE intentos_login
             SET intentos = 0,
                 bloqueado_hasta = NULL,
                 ultimo_intento = NOW()
             WHERE ip_address = :ip"
        );
        $stmt->execute([':ip' => $ip]);
        $registro['intentos'] = 0;
        $registro['bloqueado_hasta'] = null;
    }

    if ($registro && !empty($registro['ultimo_intento']) && (time() - strtotime((string) $registro['ultimo_intento'])) > ($tiempoContador * 60)) {
        $stmt = $pdo->prepare(
            "UPDATE intentos_login
             SET intentos = 0,
                 bloqueado_hasta = NULL
             WHERE ip_address = :ip"
        );
        $stmt->execute([':ip' => $ip]);
        $registro['intentos'] = 0;
    }

    $sql = "SELECT id_usuario AS id, nombre, correo, contrasena_hash, rol, activo
            FROM usuarios
            WHERE correo = :correo";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        $usuario
        && (int) $usuario['activo'] === 1
        && password_verify($contrasena, (string) $usuario['contrasena_hash'])
    ) {
        $stmt = $pdo->prepare("DELETE FROM intentos_login WHERE ip_address = :ip");
        $stmt->execute([':ip' => $ip]);

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario['id'];
        $_SESSION['usuario_nombre'] = (string) $usuario['nombre'];
        $_SESSION['usuario_correo'] = (string) $usuario['correo'];
        $_SESSION['usuario_rol'] = strtolower((string) $usuario['rol']);

        header('Location: ' . ($_SESSION['usuario_rol'] === 'admin' ? '../admin/index.php' : 'dashboard.php'));
        exit();
    }

    $intentos = $registro ? (int) $registro['intentos'] + 1 : 1;
    $bloqueadoHasta = null;

    if ($intentos >= $maxIntentos) {
        $bloqueadoHasta = date('Y-m-d H:i:s', time() + ($tiempoBloqueo * 60));
    }

    $sql = "INSERT INTO intentos_login
                (ip_address, intentos, ultimo_intento, bloqueado_hasta)
            VALUES
                (:ip, :intentos, NOW(), :bloqueado_hasta)
            ON DUPLICATE KEY UPDATE
                intentos = :intentos_actualizados,
                ultimo_intento = NOW(),
                bloqueado_hasta = :bloqueo_actualizado";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':ip' => $ip,
        ':intentos' => $intentos,
        ':bloqueado_hasta' => $bloqueadoHasta,
        ':intentos_actualizados' => $intentos,
        ':bloqueo_actualizado' => $bloqueadoHasta,
    ]);

    if ($intentos >= $maxIntentos) {
        http_response_code(429);
        exit('Has alcanzado el límite de intentos fallidos. Tu dirección IP ha sido bloqueada temporalmente durante 15 minutos.');
    }

    $restantes = $maxIntentos - $intentos;
    echo htmlspecialchars(
        'Correo o contraseña incorrectos. Intentos restantes antes del bloqueo: ' . $restantes . '.',
        ENT_QUOTES,
        'UTF-8'
    );
} catch (PDOException $error) {
    error_log($error->getMessage());

    http_response_code(500);
    exit('No se pudo procesar el inicio de sesión. Inténtalo más tarde.');
}
?>