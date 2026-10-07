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
    <title>Panel</title>
</head>
<body>
    <h1>Bienvenido <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h1>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>