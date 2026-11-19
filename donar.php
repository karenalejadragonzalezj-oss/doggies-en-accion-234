<?php
$titulo = 'Donar';
$descripcion = 'Conoce cómo apoyar a Doggies en Acción 234 con aportaciones económicas o donación de insumos.';
require __DIR__ . '/partes/encabezado.php';
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <p class="donaciones__etiqueta">Cada ayuda cuenta</p>
        <h1>Ayuda a nuestros perritos</h1>
        <p>Puedes apoyar con una aportación económica o donando insumos. Estamos preparando los datos de recepción; pronto compartiremos la información confirmada.</p>
    </section>

    <section class="seccion donaciones" aria-labelledby="donaciones-titulo">
        <div class="seccion__cabecera">
            <h2 id="donaciones-titulo">Elige cómo ayudar</h2>
            <p>Los detalles de contacto y entrega se publicarán cuando estén confirmados.</p>
        </div>

        <div class="donaciones__opciones">
            <article class="donaciones__tarjeta" aria-labelledby="apoyo-economico-titulo">
                <div class="donaciones__icono" aria-hidden="true">💳</div>
                <p class="donaciones__tipo">Opción 1</p>
                <h3 id="apoyo-economico-titulo">Apoyo económico</h3>
                <p>Las aportaciones ayudan a cubrir gastos de alimento, atención veterinaria y cuidados diarios.</p>

                <div class="donaciones__pendiente" role="status">
                    <strong>Información pendiente de confirmación</strong>
                    <ul>
                        <li>Datos para transferencia bancaria</li>
                        <li>Instrucciones para compartir el comprobante</li>
                        <li>Opciones y puntos de acopio de efectivo</li>
                    </ul>
                </div>
            </article>

            <article class="donaciones__tarjeta" aria-labelledby="insumos-titulo">
                <div class="donaciones__icono" aria-hidden="true">🎁</div>
                <p class="donaciones__tipo">Opción 2</p>
                <h3 id="insumos-titulo">Donación de insumos</h3>
                <p>Estos son algunos artículos que pueden apoyar el cuidado y bienestar de los perritos:</p>

                <ul class="donaciones__lista">
                    <li><span aria-hidden="true">🥣</span> Alimento</li>
                    <li><span aria-hidden="true">🩺</span> Medicinas</li>
                    <li><span aria-hidden="true">🧣</span> Cobijas</li>
                    <li><span aria-hidden="true">🏠</span> Jaulas</li>
                </ul>

                <div class="donaciones__pendiente" role="status">
                    <strong>Detalles de recepción pendientes</strong>
                    <p>Próximamente indicaremos las condiciones de los artículos, el lugar y el horario de entrega.</p>
                </div>
            </article>

            <a class="boton donaciones__boton" href="formulario_donacion.php">Registrar donación</a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
