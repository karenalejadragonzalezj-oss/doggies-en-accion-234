<?php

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
