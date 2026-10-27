<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inicio | Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main class="formulario-registro">
        <span class="icono-perro" aria-hidden="true">🐶</span>

        <h1>¡Bienvenido!</h1>

        <p class="subtitulo">
            Has iniciado sesión correctamente en Doggies en Acción 234.
        </p>

        <p class="texto-enlace">
            Tu correo:
            <?= htmlspecialchars(
                $_SESSION['usuario_correo'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>

        <form action="logout.php" method="post">
            <button class="boton" type="submit">
                Cerrar sesión
            </button>
        </form>
    </main>
</body>
</html>
