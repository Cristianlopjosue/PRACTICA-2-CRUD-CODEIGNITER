<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>

<h2><?= isset($Vehiculos) ? 'Editar' : 'Nuevo' ?></h2>

<?php
    $accion = isset($Vehiculos)
        ? site_url('Vehiculos/actualizar/'.$Vehiculos['id'])
        : site_url('Vehiculos/guardar');
?>

<?= form_open($accion) ?>

<div>
    <label>Marca</label>

    <input type="text"
            name="marca"
            value="<?= isset($Vehiculos) ? $Vehiculos['marca'] : set_value('marca') ?>"
            required>

    <br><br>

    <label>Modelo</label>

    <input type="text"
            name="modelo"
            value="<?= isset($Vehiculos) ? $Vehiculos['modelo'] : set_value('modelo') ?>"
            required>

    <br><br>

    <label>Placa</label>

    <input type="text"
            name="placa"
            value="<?= isset($Vehiculos) ? $Vehiculos['placa'] : set_value('placa') ?>"
            required>

    <br><br>

    <label>Anio fabricacion</label>

    <input type="date"
            name="anio_fabricacion"
            value="<?= isset($Vehiculos) ? $Vehiculos['anio_fabricacion'] : set_value('anio_fabricacion') ?>"
            required>

    <br><br>

    <button type="submit">Guardar</button>

    <a href="<?= site_url('Vehiculos') ?>">Cancelar</a>
</div>

<?= form_close() ?>

</body>
</html>