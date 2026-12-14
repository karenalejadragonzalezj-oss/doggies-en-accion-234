<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Doggies en Acción 234</title>
    <link rel="stylesheet" href="../css/estilos.css?v=11">
</head>

<body class="auth-page">

    <main class="auth-layout">
        <section class="auth-marca" aria-label="Doggies en Acción 234">
            <a class="auth-marca__logo" href="../index.php">
                <img src="../img/logo.jpg" alt="Doggies en Acción 234">
            </a>
            <p class="auth-marca__kicker">Proyecto Huellitas de Luz</p>
            <h1>Una cuenta, muchas formas de ayudar</h1>
            <p>Inicia sesión para continuar con la comunidad de adopción del CBTis 234.</p>
        </section>

        <section class="auth-panel">
            <div class="auth-panel__contenido">
                <p class="auth-panel__kicker">Bienvenido de nuevo</p>
                <h2>Iniciar sesión</h2>

                <form method="post" action="procesador_login.php">
                    <label for="correo">Correo electrónico</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        placeholder="ejemplo@correo.com"
                        autocomplete="email"
                        maxlength="254"
                        required
                    >

                    <label for="contrasena">Contraseña</label>
                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        placeholder="Escribe tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                    <button type="submit" class="boton auth-boton">
                        Entrar a mi cuenta
                    </button>
                </form>

                <p class="auth-alternativa">
                    ¿Todavía no tienes cuenta?
                    <a href="registro.php">Crear una cuenta</a>
                </p>

                <a class="auth-volver" href="../index.php">← Volver al inicio</a>
            </div>
        </section>
    </main>

</body>
</html>
