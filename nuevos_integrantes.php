<?php
require_once __DIR__ . '/conexion.php';

$titulo = 'Nuevos integrantes';
$descripcion = 'Conoce a los perritos que se han integrado recientemente a Doggies en Acción 234.';
$perros = [];

try {
    $consulta = $pdo->query(
        "SELECT id_perro, nombre, edad, sexo, tamano, foto, historia
         FROM perros
         WHERE estado = 'Disponible'
         ORDER BY creado_en DESC
         LIMIT 6"
    );
    $perros = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
}

require __DIR__ . '/partes/encabezado.php';
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <h1>Nuevos integrantes</h1>
        <p>Estos son algunos de los perritos que recientemente se unieron a nuestra comunidad.</p>
    </section>
    <section class="seccion">
        <?php if ($perros): ?>
            <div class="tarjetas">
                <?php require __DIR__ . '/partes/tarjetas_perros.php'; ?>
            </div>
        <?php else: ?>
            <p class="vacio">Aún no hay nuevos integrantes para mostrar.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
