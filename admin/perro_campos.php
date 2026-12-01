<?php
$perroActual = isset($perro) && is_array($perro) ? $perro : [];
$perroActual += [
    'nombre' => '',
    'edad' => '',
    'sexo' => '',
    'tamano' => '',
    'foto' => '',
    'historia' => '',
    'salud' => '',
    'vacunas_aplicadas' => '',
    'vacunas_faltantes' => '',
    'necesidades' => '',
    'estado' => 'Disponible',
];
?>
<label>Nombre
    <input name="nombre" maxlength="100" value="<?= adminE($perroActual['nombre']) ?>" required>
</label>
<label>Edad en años
    <input name="edad" type="number" min="0" max="40" value="<?= adminE($perroActual['edad']) ?>">
</label>
<label>Sexo
    <select name="sexo">
        <?php foreach ($opcionesSexo as $opcion): ?>
            <option value="<?= adminE($opcion) ?>"<?= $perroActual['sexo'] === $opcion ? ' selected' : '' ?>><?= $opcion === '' ? 'No especificado' : adminE($opcion) ?></option>
        <?php endforeach; ?>
    </select>
</label>
<label>Tamaño
    <select name="tamano">
        <?php foreach ($opcionesTamano as $opcion): ?>
            <option value="<?= adminE($opcion) ?>"<?= $perroActual['tamano'] === $opcion ? ' selected' : '' ?>><?= $opcion === '' ? 'No especificado' : adminE($opcion) ?></option>
        <?php endforeach; ?>
    </select>
</label>
<label>Foto (ruta relativa, por ejemplo img/perrito.jpg)
    <input name="foto" maxlength="255" value="<?= adminE($perroActual['foto']) ?>">
</label>
<label>Estado
    <select name="estado" required>
        <?php foreach ($opcionesEstadoPerro as $opcion): ?>
            <option value="<?= adminE($opcion) ?>"<?= $perroActual['estado'] === $opcion ? ' selected' : '' ?>><?= adminE($opcion) ?></option>
        <?php endforeach; ?>
    </select>
</label>
<label>Historia
    <textarea name="historia" maxlength="5000" rows="3"><?= adminE($perroActual['historia']) ?></textarea>
</label>
<label>Salud
    <textarea name="salud" maxlength="2000" rows="2"><?= adminE($perroActual['salud']) ?></textarea>
</label>
<label>Vacunas aplicadas
    <textarea name="vacunas_aplicadas" maxlength="2000" rows="2"><?= adminE($perroActual['vacunas_aplicadas']) ?></textarea>
</label>
<label>Vacunas faltantes
    <textarea name="vacunas_faltantes" maxlength="2000" rows="2"><?= adminE($perroActual['vacunas_faltantes']) ?></textarea>
</label>
<label>Necesidades
    <textarea name="necesidades" maxlength="2000" rows="2"><?= adminE($perroActual['necesidades']) ?></textarea>
</label>
