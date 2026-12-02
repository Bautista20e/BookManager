
<?php

require_once __DIR__ . "/../../models/Titulo.php";

$titulo = new Titulo();
$titulos = $titulo->getAll();

$tituloPagina = "Listado de títulos";

require_once __DIR__ . "/../../includes/header.php";

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de títulos</h2>

    <a href="<?= $baseUrl ?>/views/titulos/crear.php" class="btn btn-primary">
        Nuevo título
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Fecha de publicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($titulos as $fila): ?>

                        <tr>
                            <td><?= htmlspecialchars($fila["id_titulo"]) ?></td>

                            <td><?= htmlspecialchars($fila["titulo"]) ?></td>

                            <td><?= htmlspecialchars($fila["tipo"]) ?></td>

                            <td><?= htmlspecialchars($fila["nombre_pub"]) ?></td>

                            <td>
                                <?= $fila["precio"] !== null
                                    ? "$" . number_format((float)$fila["precio"], 2)
                                    : "Sin precio" ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila["fecha_pub"]) ?>
                            </td>

                            <td>
                                <a href="editar.php?id=<?= urlencode($fila["id_titulo"]) ?>"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="eliminar.php?id=<?= urlencode($fila["id_titulo"]) ?>"
                                   class="btn btn-danger btn-sm">
                                    Eliminar
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (count($titulos) === 0): ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No hay títulos registrados.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
