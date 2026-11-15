<?php
require_once __DIR__ . '/datos_validacion.php';
require_once __DIR__ . '/conexion.php';

$nombre = '';
$correo = '';
$telefono = '';
$perrito = '';
$motivo = '';
$mensajeValidacion = '';
$validacionExitosa = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) && is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) && is_string($_POST['correo']) ? trim($_POST['correo']) : '';
    $telefono = isset($_POST['telefono']) && is_string($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $perrito = isset($_POST['perrito']) && is_string($_POST['perrito']) ? trim($_POST['perrito']) : '';
    $motivo = isset($_POST['motivo']) && is_string($_POST['motivo']) ? trim($_POST['motivo']) : '';

    if (!empty($_POST['sitio_web'])) {
        $mensajeValidacion = 'Solicitud enviada de forma incorrecta.';
        $validacionExitosa = false;
    } else {
        $validarNombre = validarNombre($nombre);
        $validarCorreo = validarCorreo($correo);
        $validarTelefono = validarTelefono($telefono);
        $validarMotivo = validarTextoPersonal($motivo);
    if ($validarNombre && $validarCorreo && $validarTelefono && $validarMotivo) {

    try {

            $consulta = $pdo->prepare(
            'INSERT INTO solicitudes_adopcion
            (nombre, correo, telefono, perrito, motivo)
            VALUES
            (:nombre, :correo, :telefono, :perrito, :motivo)'
        );

          $consulta->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':telefono' => $telefono,
            ':perrito' => $perrito,
         ':motivo' => $motivo
        ]);

          $mensajeValidacion = 'Solicitud enviada correctamente.';
          $validacionExitosa = true;

        } catch (PDOException $error) {

           error_log($error->getMessage());

           $mensajeValidacion = $error->getMessage();
           $validacionExitosa = false;
        }
        }else {
            $mensajeValidacion = 'Revisá los datos ingresados: nombre, correo, teléfono y motivo deben ser válidos.';
            $validacionExitosa = false;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopción responsable | Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="index.php">🐾 Doggies en Acción 234</a>
        <nav aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="index.php#perritos">Perritos</a>
            <a href="index.php#donar">Donar</a>
        </nav>
    </header>

    <main>
        <section class="seccion">
            <p class="etiqueta">Adopción responsable</p>
            <h1>Antes de adoptar</h1>
            <p>Adoptar es un compromiso. Considera estos puntos antes de iniciar tu solicitud:</p>

            <div class="requisitos">
                <article class="tarjeta">
                    <h2>solicitante</h2>
                    <p>La persona solicitante debe ser miembro del plantel </p>
                </article>

                <article class="tarjeta">
                    <h2>Espacio y vivienda</h2>
                    <p>Debes contar con un espacio seguro y confirmar que las personas con quienes vives estén de acuerdo.</p>
                </article>

                <article class="tarjeta">
                    <h2>Tiempo y cuidados</h2>
                    <p>Los perros necesitan atención, alimento, ejercicio y cuidados veterinarios.</p>
                </article>

                <article class="tarjeta">
                    <h2>Compromiso a largo plazo</h2>
                    <p>La adopción implica cuidar al perrito durante toda su vida.</p>
                </article>
            </div>
            <div style="text-align: center; margin-top: 30px;">
    <a href="solicitud.php" class="boton">
        Solicitar adopción 🐾
    </a>
</div>
        </section>
