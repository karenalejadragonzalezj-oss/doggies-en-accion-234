<?php
$titulo = 'Cómo adoptar';
$descripcion = 'Los tres pasos para adoptar un perrito con Doggies en Acción 234.';
require __DIR__ . '/../partes/encabezado.php';
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <h1>¿Cómo adoptar?</h1>
        <p>Adoptar es un proceso corto y acompañado por el comité. Así funciona:</p>
    </section>

    <section class="seccion seccion--oscura">
        <ol class="pasos">
            <li>
                <h3>Completa la solicitud</h3>
                <p>El solicitante debera ser un miembro del plantel y llenar la informacion que se solicita en el formulario</p>
            </li>
            <li>
                <h3>Platicamos contigo</h3>
                <p>se programa una fecha para una entrevista en la cual se te conocera mejor y se resolveran dudas</p>
            </li>
            <li>
                <h3>Conoce a tu nuevo amigo</h3>
                <p>Se agenda una visita para que conozcas al perrito y establezcas una conexión.</p>
            </li>
        </ol>
        <div class="acciones">
            <a class="boton boton--claro" href="../solicitud.php">Iniciar solicitud</a>
            <a class="boton boton--claro" href="../perros.php">Ver perritos</a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../partes/pie.php'; ?>
