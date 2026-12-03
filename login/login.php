<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Doggies en Acción 234</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <header class="encabezado">
        <div class="logo">🐾 Doggies en Acción 234</div>
        <nav>
            <a href="../index.php">Inicio</a>
            <a href="registro.php">Crear cuenta</a>
        </nav>
    </header>

    <main class="seccion">
        <section class="formulario formulario-registro">

            <div class="icono-perro">🐶</div>

            <h1>Iniciar sesión</h1>

            <p class="subtitulo">
                ¡Qué bueno tenerte de vuelta!
                Inicia sesión para continuar.
            </p>

            <form method="post" action="procesador_login.php">

                <label for="correo">Correo electrónico:</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="ejemplo@correo.com"
                    autocomplete="email"
                    maxlength="254"
                    required
                >

                <label for="contrasena">Contraseña:</label>
                <input
                    type="password"
                    id="contrasena"
                    name="contrasena"
                    placeholder="Escribe tu contraseña"
                    autocomplete="current-password"
                    required
                >

                <button type="submit" class="boton">
                    Iniciar sesión
                </button>

            </form>

            <p class="texto-enlace">
                ¿Todavía no tienes una cuenta?
                <a href="registro.php" class="enlace">Regístrate aquí</a>
            </p>

            <p class="texto-enlace">
                <a href="../index.php" class="enlace">Volver al inicio</a>
            </p>

        </section>
    </main>

</body>
</html>
