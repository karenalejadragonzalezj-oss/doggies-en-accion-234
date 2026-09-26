<?php
require_once __DIR__ . '/conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmacion = $_POST['confirmacion'] ?? '';

    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Escribe tu nombre y un correo válido.';
    } elseif (strlen($contrasena) < 8) {
        $mensaje = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif ($contrasena !== $confirmacion) {
        $mensaje = 'Las contraseñas no coinciden.';
    } else {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);

        try {
            $consulta = $pdo->prepare(
                'INSERT INTO usuarios (nombre, correo, contrasena_hash)
                 VALUES (:nombre, :correo, :hash)'
            );

            $consulta->execute([
                ':nombre' => $nombre,
                ':correo' => $correo,
                ':hash' => $hash
            ]);

            $mensaje = 'La cuenta se creó correctamente.';
        } catch (PDOException $error) {
            error_log($error->getMessage());

            if ($error->getCode() === '23000') {
                $mensaje = 'Ese correo ya está registrado.';
            } else {
                $mensaje = 'No se pudo crear la cuenta. Inténtalo más tarde.';
            }
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Crear cuenta</title>
</head>
<body>
    <h1>Crear cuenta</h1>

    <form method="post">
        <label>
            Nombre:
            <input type="text" name="nombre" required>
        </label>

        <br>

        <label>
            Correo:
            <input type="email" name="correo" required>
        </label>

        <br>

        <label>
            Contraseña:
            <input type="password" name="contrasena" required minlength="8">
        </label>

        <br>

        <label>
            Confirma la contraseña:
            <input type="password" name="confirmacion" required minlength="8">
        </label>

        <br>

        <button type="submit">Registrarme</button>
    </form>

    <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>