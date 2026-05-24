<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <h2>LISTA DE BUSES</h2>
    <a href="<?= site_url('Vehiculos/crear') ?>" class="btn btn-warning">Nuevo vehiculo</a>
    <table border="1px" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Placa</th>
                <th>Anio fabricacion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($Vehiculos as $p):  ?>
                <tr>
                    <th><?= $p['id'] ?></th>
                    <th><?= $p['marca'] ?></th>
                    <th><?= $p['modelo'] ?></th>
                    <th><?= $p['placa'] ?></th>
                    <th><?= $p['anio_fabricacion'] ?></th>
                    <td>
                        <a class="btn btn-danger" href="<?= site_url('Vehiculos/eliminar/'.$p['id']) ?> ">Eliminar</a>
                        <a class="btn btn-info" href="<?= site_url('Vehiculos/editar/'.$p['id']) ?>">Editar</a>
                    </td>
                </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</body>
</html>