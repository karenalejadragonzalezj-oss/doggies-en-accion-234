<?php
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../adoptar/datos_validacion.php';

$errores = [];
$mensaje = '';
$registroExitoso = false;
$nombre = '';
$correo = '';

iniciarSesionFormulario();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
    $correo = is_string($_POST['correo'] ?? null) ? trim($_POST['correo']) : '';
    $contrasena = is_string($_POST['contrasena'] ?? null) ? $_POST['contrasena'] : '';
    $confirmacion = is_string($_POST['confirmacion'] ?? null) ? $_POST['confirmacion'] : '';
    $errorProteccion = validarProteccionFormulario(
        'registro-cuenta',
        $_POST['token_formulario'] ?? null,
        $_POST['sitio_web'] ?? ''
    );

    if ($errorProteccion !== null) {
        $mensaje = 'No se pudo validar el registro. Recarga el formulario e inténtalo nuevamente.';
    } else {
        if (!validarNombre($nombre)) {
            $errores['nombre'] = 'Escribe un nombre válido de hasta 100 caracteres.';
        }
        if (!validarCorreo($correo) || strlen($correo) > 150) {
            $errores['correo'] = 'Escribe un correo válido de máximo 150 caracteres.';
        }
        if (
            strlen($contrasena) > 72
            || !preg_match('/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/', $contrasena)
        ) {
            $errores['contrasena'] = 'Usa de 8 a 72 caracteres, con una mayúscula, un número y un símbolo.';
        }
        if ($contrasena !== $confirmacion) {
            $errores['confirmacion'] = 'Las contraseñas no coinciden.';
        }
    }

    if ($errorProteccion === null && $errores !== []) {
        $mensaje = 'Revisa los campos marcados e inténtalo nuevamente.';

    } elseif ($errorProteccion === null) {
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

            $mensaje = '¡Tu cuenta se creó correctamente!';
            $registroExitoso = true;

        } catch (PDOException $error) {
            error_log($error->getMessage());

            if ($error->getCode() === '23000') {
                $errores['correo'] = 'Ese correo ya está registrado.';
                $mensaje = 'Revisa los campos marcados e inténtalo nuevamente.';
            } else {
                $mensaje = 'No se pudo crear la cuenta. Inténtalo más tarde.';
            }
        }
    }
}

$tokenFormulario = crearTokenFormulario('registro-cuenta');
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

    <link rel="stylesheet" href="../css/estilos.css?v=11">
    <script src="../js/validaciones-formularios.js" defer></script>
</head>

<body class="auth-page">

    <main class="auth-layout">
        <section class="auth-marca" aria-label="Doggies en Acción 234">
            <a class="auth-marca__logo" href="../index.php">
                <img src="../img/logo.jpg" alt="Doggies en Acción 234">
            </a>
            <p class="auth-marca__kicker">Proyecto Huellitas de Luz</p>
            <h1>Únete a nuestra comunidad</h1>
            <p>Crea una cuenta para apoyar, adoptar o colaborar con los perritos del CBTis 234.</p>
        </section>

        <section class="auth-panel">
            <div class="auth-panel__contenido formulario-registro">

                <span class="icono-perro" aria-hidden="true">🐶</span>

                <h1>Crear cuenta</h1>

                <p class="subtitulo">
                    ¡Un nuevo amigo puede estar esperándote!
                    Únete a Doggies en Acción 234.
                </p>

                <form method="post" action="registro.php" data-validacion>
                    <input type="hidden" name="token_formulario" value="<?= htmlspecialchars($tokenFormulario, ENT_QUOTES, 'UTF-8') ?>">

                    <label for="nombre">
                        Nombre completo
                    </label>

                    <input
                        id="nombre"
                        type="text"
                        name="nombre"
                        placeholder="Escribe tu nombre"
                        autocomplete="name"
                        minlength="2"
                        maxlength="100"
                        data-validar-nombre
                        value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"
                        <?= isset($errores['nombre']) ? 'aria-invalid="true" aria-describedby="nombre-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errores['nombre'])): ?>
                        <small class="error-campo" id="nombre-error"><?= htmlspecialchars($errores['nombre'], ENT_QUOTES, 'UTF-8') ?></small>
                    <?php endif; ?>

                    <label for="correo">
                        Correo electrónico
                    </label>

                    <input
                        id="correo"
                        type="email"
                        name="correo"
                        placeholder="ejemplo@correo.com"
                        autocomplete="email"
                        maxlength="150"
                        value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>"
                        <?= isset($errores['correo']) ? 'aria-invalid="true" aria-describedby="correo-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errores['correo'])): ?>
                        <small class="error-campo" id="correo-error"><?= htmlspecialchars($errores['correo'], ENT_QUOTES, 'UTF-8') ?></small>
                    <?php endif; ?>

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
                        maxlength="72"
                        <?= isset($errores['contrasena']) ? 'aria-invalid="true" aria-describedby="contrasena-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errores['contrasena'])): ?>
                        <small class="error-campo" id="contrasena-error"><?= htmlspecialchars($errores['contrasena'], ENT_QUOTES, 'UTF-8') ?></small>
                    <?php endif; ?>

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
                        maxlength="72"
                        data-match="#contrasena"
                        <?= isset($errores['confirmacion']) ? 'aria-invalid="true" aria-describedby="confirmacion-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errores['confirmacion'])): ?>
                        <small class="error-campo" id="confirmacion-error"><?= htmlspecialchars($errores['confirmacion'], ENT_QUOTES, 'UTF-8') ?></small>
                    <?php endif; ?>

                    <div class="campo-honeypot" aria-hidden="true">
                        <label for="sitio_web">Deja este campo vacío</label>
                        <input id="sitio_web" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <button class="boton" type="submit">
                        Crear mi cuenta
                    </button>

                </form>

                <?php if ($mensaje !== ''): ?>
                    <p
                        class="mensaje"
                        role="<?= $registroExitoso ? 'status' : 'alert' ?>"
                        aria-live="polite"
                    >
                        <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <p class="texto-enlace">
                    ¿Ya tienes una cuenta?
                    <a class="enlace" href="login.php">
                        Inicia sesión
                    </a>
                </p>

                <p class="texto-enlace">
                    <a class="enlace" href="../index.php">
                        ← Volver al inicio
                    </a>
                </p>

            </div>
        </section>
    </main>

</body>
</html>
