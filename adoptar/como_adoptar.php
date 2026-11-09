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
                <p>Cuéntanos quién eres, dónde vivirá el perrito y qué experiencia tienes con mascotas.</p>
            </li>
            <li>
                <h3>Platicamos contigo</h3>
                <p>El comité revisa tu solicitud y te contacta para conocerte y resolver dudas.</p>
            </li>
            <li>
                <h3>Conoce a tu nuevo amigo</h3>
                <p>Agendamos una visita y, si hay buena conexión, el perrito se va a casa contigo.</p>
            </li>
        </ol>
        <div class="acciones">
            <a class="boton boton--claro" href="adopcion.php">Iniciar solicitud</a>
            <a class="boton boton--claro" href="../perros.php">Ver perritos</a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../partes/pie.php'; ?>
