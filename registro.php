<?php
<<<<<<< HEAD
require_once __DIR__ . '/conexion.php';

$mensaje = '';
$registroExitoso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmacion = $_POST['confirmacion'] ?? '';

    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Escribe tu nombre y un correo válido.';

    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/', $contrasena)) {
        $mensaje = 'La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo especial.';

    } elseif ($contrasena !== $confirmacion) {
        $mensaje = 'Las contraseñas no coinciden.';

    } else {
        $hash = password_hash($contrasena, PASSWORD_BCRYPT);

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

            $mensaje = '¡Tu cuenta se creó correctamente!';
            $registroExitoso = true;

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
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta
        name="description"
        content="Crea tu cuenta en Doggies en Acción 234 y conoce nuestra comunidad de adopción de perritos."
    >

    <title>Crear cuenta | Doggies en Acción 234</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <main class="formulario-registro">

        <!-- Icono decorativo -->
        <span class="icono-perro" aria-hidden="true">🐶</span>

        <!-- Encabezado -->
        <h1>Crear cuenta</h1>

        <p class="subtitulo">
            ¡Un nuevo amigo puede estar esperándote!
            Únete a Doggies en Acción 234.
        </p>

        <!-- Formulario de registro -->
        <form method="post" action="registro.php">

            <label for="nombre">
                Nombre completo
            </label>

            <input
                id="nombre"
                type="text"
                name="nombre"
                placeholder="Escribe tu nombre"
                autocomplete="name"
                maxlength="150"
                value="<?= htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="correo">
                Correo electrónico
            </label>

            <input
                id="correo"
                type="email"
                name="correo"
                placeholder="ejemplo@correo.com"
                autocomplete="email"
                maxlength="254"
                value="<?= htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="contrasena">
                Contraseña
            </label>
 
            <input
                id="contrasena"
                type="password"
                name="contrasena" 
                placeholder="Crea una contraseña segura"
                autocomplete="new-password"
                pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}"
                title="Usa al menos 8 caracteres, una mayúscula, un número y un símbolo especial."
                minlength="8"
                required
            >

            <small>
                Mínimo 8 caracteres, una mayúscula, un número y un símbolo.
            </small>

            <label for="confirmacion">
                Confirmar contraseña
            </label>

            <input
                id="confirmacion"
                type="password"
                name="confirmacion"
                placeholder="Escribe nuevamente tu contraseña"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <!-- Botón de registro -->
            <button class="boton" type="submit">
                Crear mi cuenta
            </button>

        </form>

        <!-- Mensajes de respuesta -->
        <?php if ($mensaje !== ''): ?>
            <p
                class="mensaje"
                role="<?= $registroExitoso ? 'status' : 'alert' ?>"
                aria-live="polite"
            >
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <!-- Enlace al inicio de sesión -->
        <p class="texto-enlace">
            ¿Ya tienes una cuenta?
            <a class="enlace" href="login.php">
                Inicia sesión
            </a>
        </p>

        <!-- Regreso a la página principal -->
        <p class="texto-enlace">
            <a class="enlace" href="index.php">
                ← Volver al inicio
            </a>
        </p>

    </main>

</body>
</html>
=======
header('Location: login/registro.php', true, 302);
exit;
>>>>>>> 0facaf7ca9b7a7751e759f3267b396dcf010a96f
