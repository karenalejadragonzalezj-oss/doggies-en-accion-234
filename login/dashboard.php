<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#16879b">
    <title>Mi cuenta | Doggies en Acción 234</title>
    <link rel="stylesheet" href="../css/estilos.css?v=12">
</head>
<body class="dashboard-cuenta">
    <main class="dashboard-cuenta__tarjeta">
        <a class="dashboard-cuenta__logo" href="../index.php" aria-label="Volver al inicio">
            <img src="../img/logo.jpg" alt="Doggies en Acción 234">
        </a>
        <p class="dashboard-cuenta__kicker">Tu cuenta</p>
        <h1>¡Hola, <?= htmlspecialchars((string) ($_SESSION['usuario_nombre'] ?? 'amigo'), ENT_QUOTES, 'UTF-8') ?>!</h1>
        <p class="dashboard-cuenta__texto">Gracias por formar parte de Doggies en Acción 234 y apoyar a nuestros perritos.</p>

        <nav class="dashboard-cuenta__acciones" aria-label="Acciones de cuenta">
            <?php if (($_SESSION['usuario_rol'] ?? '') === 'admin'): ?>
                <a class="boton dashboard-cuenta__admin" href="../admin/index.php">Ir al panel de administración</a>
            <?php endif; ?>
            <a class="dashboard-cuenta__inicio" href="../index.php">Volver al inicio</a>
            <a class="dashboard-cuenta__salir" href="logout.php">Cerrar sesión</a>
        </nav>
    </main>
</body>
</html>