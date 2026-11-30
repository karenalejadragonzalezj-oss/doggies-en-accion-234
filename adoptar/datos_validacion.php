/*datos_validacion.php*/
<?php

function iniciarSesionFormulario()
{
    $estadoSesion = session_status();
    if ($estadoSesion === PHP_SESSION_DISABLED) {
        throw new RuntimeException('Las sesiones no están disponibles para proteger el formulario.');
    }

    if ($estadoSesion === PHP_SESSION_NONE && !session_start()) {
        throw new RuntimeException('No se pudo iniciar la sesión del formulario.');
    }
}

function crearTokenFormulario($formulario)
{
    iniciarSesionFormulario();

    $ahora = microtime(true);
    $tokens = $_SESSION['_tokens_formulario'][$formulario] ?? [];

    foreach ($tokens as $token => $creadoEn) {
        if ($ahora - $creadoEn > 3600) {
            unset($tokens[$token]);
        }
    }

    $token = bin2hex(random_bytes(32));
    $tokens[$token] = $ahora;

    while (count($tokens) > 10) {
        array_shift($tokens);
    }

    $_SESSION['_tokens_formulario'][$formulario] = $tokens;

    return $token;
}

function validarProteccionFormulario($formulario, $token, $honeypot = '')
{
    iniciarSesionFormulario();

    if (!is_string($honeypot) || trim($honeypot) !== '') {
        return 'spam';
    }

    if (!is_string($token)) {
        return 'token';
    }

    $tokens = $_SESSION['_tokens_formulario'][$formulario] ?? [];
    $creadoEn = null;

    foreach ($tokens as $tokenGuardado => $marcaTiempo) {
        if (hash_equals($tokenGuardado, $token)) {
            $creadoEn = $marcaTiempo;
            unset($tokens[$tokenGuardado]);
            break;
        }
    }

    $_SESSION['_tokens_formulario'][$formulario] = $tokens;

    if ($creadoEn === null) {
        return 'token';
    }

    $ahora = microtime(true);
    if ($ahora - $creadoEn < 2 || $ahora - $creadoEn > 3600) {
        return 'tiempo';
    }

    $intentos = $_SESSION['_intentos_formulario'][$formulario] ?? [];
    $intentos = array_values(array_filter(
        $intentos,
        static function ($marcaTiempo) use ($ahora) {
            return $ahora - $marcaTiempo < 600;
        }
    ));

    if (count($intentos) >= 5) {
        $_SESSION['_intentos_formulario'][$formulario] = $intentos;
        return 'frecuencia';
    }

    if ($intentos !== [] && $ahora - end($intentos) < 2) {
        $intentos[] = $ahora;
        $_SESSION['_intentos_formulario'][$formulario] = $intentos;
        return 'frecuencia';
    }

    $intentos[] = $ahora;
    $_SESSION['_intentos_formulario'][$formulario] = $intentos;

    return null;
}

function validarTelefono($telefono)
{
    if (!is_string($telefono)) {
        return false;
    }

    $telefono = trim($telefono);

    if (!preg_match('/^\+?[\d\s().-]+$/', $telefono)) {
        return false;
    }

    $digitos = preg_replace('/\D/', '', $telefono);

    if (strlen($digitos) === 12 && substr($digitos, 0, 2) === '52') {
        $digitos = substr($digitos, 2);
    }

    return strlen($digitos) === 10
        && !preg_match('/^(\d)\1{9}$/', $digitos);
}

function validarCorreo($correo)
{
    if (!is_string($correo)) {
        return false;
    }

    $correo = trim($correo);

    return strlen($correo) <= 254
        && preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', $correo) === 1
        && filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
}

function contieneSpam($texto)
{
    if (!is_string($texto)) {
        return true;
    }

    return preg_match(
        '/(?:https?:\/\/|www\.|<[^>]*>|\b[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}\b)/iu',
        $texto
    ) === 1
        || preg_match('/(.)\1{7,}/u', $texto) === 1;
}


function validarNombre($nombre)
{
    if (!is_string($nombre)) {
        return false;
    }

    $nombre = trim($nombre);

    return preg_match('/^.{2,100}$/us', $nombre) === 1
        && preg_match(
            "/^\p{L}[\p{L}\p{M}]*(?:[ '-][\p{L}\p{M}]+)*$/u",
            $nombre
        ) === 1
        && !contieneSpam($nombre);
}

function validarTextoPersonal($texto)
{
    if (!is_string($texto)) {
        return false;
    }

    $texto = trim($texto);

    return preg_match('/^.{10,1000}$/us', $texto) === 1
        && preg_match('/[\p{L}\p{N}]/u', $texto) === 1
        && !contieneSpam($texto);
}
