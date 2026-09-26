<?php
$host = 'localhost';
$baseDatos = 'doggies234';
$usuario = 'root';
$contrasena = ''; // Valor usual de XAMPP local

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    error_log($error->getMessage());
    exit('No se pudo conectar con la base de datos. Revisa que MySQL esté iniciado y que el nombre de la base sea correcto.');
}