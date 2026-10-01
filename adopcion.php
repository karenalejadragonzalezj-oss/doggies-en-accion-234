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
                    <h2>Edad y responsabilidad</h2>
                    <p>La persona solicitante debe ser mayor de edad y poder hacerse responsable del cuidado del perrito.</p>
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
        </section>

        <section class="seccion formulario" id="solicitud">
            <h2>Solicitud de adopción</h2>
            <p>Completa estos datos para que el comité pueda ponerse en contacto contigo.</p>

            <form method="post">
                <label for="nombre">Nombre completo</label>
                <input id="nombre" name="nombre" type="text" required>

                <label for="correo">Correo electrónico</label>
                <input id="correo" name="correo" type="email" required>

                <label for="telefono">Teléfono de contacto</label>
                <input id="telefono" name="telefono" type="tel" required>

                <label for="perrito">¿Qué perrito te interesa?</label>
                <input id="perrito" name="perrito" type="text">

                <label for="motivo">¿Por qué te gustaría adoptar?</label>
                <textarea id="motivo" name="motivo" rows="5" required></textarea>

                <button class="boton" type="submit">Enviar solicitud</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Doggies en Acción 234 · CBTis 234</p>
    </footer>
</body>
</html>