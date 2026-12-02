
<?php

require_once __DIR__ . "/../../models/Tienda.php";

$tituloPagina = "Listado de Tiendas";

$tienda = new Tienda();
$tiendas = $tienda->getAll();

require_once __DIR__ . "/../../includes/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Tiendas</h1>
        <p class="text-muted mb-0">Administración de tiendas registradas</p>
    </div>

    <a href="<?= $baseUrl ?>/views/tiendas/crear.php" class="btn btn-primary">
        Nueva tienda
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <strong>Listado de tiendas</strong>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código postal</th>
                        <th>Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($tiendas) > 0): ?>

                        <?php foreach ($tiendas as $fila): ?>
                            <tr>
                                <td><?= htmlspecialchars($fila["id_tienda"]) ?></td>
                                <td><?= htmlspecialchars($fila["nombre_tienda"]) ?></td>
                                <td><?= htmlspecialchars($fila["direcc_tienda"]) ?></td>
                                <td><?= htmlspecialchars($fila["ciudad"]) ?></td>
                                <td><?= htmlspecialchars($fila["estado"]) ?></td>
                                <td><?= htmlspecialchars($fila["pais"]) ?></td>
                                <td><?= htmlspecialchars($fila["cod_postal"]) ?></td>
                                <td><?= htmlspecialchars($fila["terminos"]) ?></td>

                                <td>
                                    <a href="editar.php?id=<?= urlencode($fila["id_tienda"]) ?>"
                                       class="btn btn-sm btn-warning">
                                        Editar
                                    </a>

                                    <a href="eliminar.php?id=<?= urlencode($fila["id_tienda"]) ?>"
                                       class="btn btn-sm btn-danger">
                                        Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                No hay tiendas registradas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
