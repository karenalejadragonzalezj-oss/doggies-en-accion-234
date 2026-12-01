<?php
$tipoSeleccionado = $donativo['Tipo_donacion'] === 'Apoyo economico'
    ? 'Apoyo económico'
    : 'Insumos';
?>
<label>Nombre
    <input name="nombre" maxlength="100" value="<?= adminE($donativo['nombre']) ?>" required>
</label>
<label>Apellidos
    <input name="apellido" maxlength="150" value="<?= adminE($donativo['apellido']) ?>" required>
</label>
<label>Tipo
    <select name="tipo" required>
        <option value="Apoyo económico"<?= $tipoSeleccionado === 'Apoyo económico' ? ' selected' : '' ?>>Apoyo económico</option>
        <option value="Insumos"<?= $tipoSeleccionado === 'Insumos' ? ' selected' : '' ?>>Insumos</option>
    </select>
</label>
<label>Detalle (artículo o referencia)
    <input name="detalle" maxlength="150" value="<?= adminE($donativo['detalle']) ?>">
</label>
<label>Estado
    <select name="estado" required>
        <?php foreach ($opcionesEstadoDonativo as $opcion): ?>
            <option value="<?= adminE($opcion) ?>"<?= $donativo['estado'] === $opcion ? ' selected' : '' ?>><?= adminE($opcion) ?></option>
        <?php endforeach; ?>
    </select>
</label>
