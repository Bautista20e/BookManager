
<?php

require_once __DIR__ . "/../../models/Tienda.php";

$tituloPagina = "Eliminar Tienda";
$error = "";

if (!isset($_GET["id"]) || trim($_GET["id"]) === "") {
    header("Location: index.php");
    exit;
}

$id = trim($_GET["id"]);

$tienda = new Tienda();
$datosTienda = $tienda->getById($id);

if (!$datosTienda) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        $tienda->delete($id);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        $error = "No se pudo eliminar la tienda. Puede estar relacionada con otros registros.";
    }
}

require_once __DIR__ . "/../../includes/header.php";
?>

<div class="mb-4">
    <h1 class="h3">Eliminar tienda</h1>
    <p class="text-muted">Confirma si deseas eliminar esta tienda.</p>
</div>

<?php if ($error !== ""): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="alert alert-warning">
            ¿Estás seguro de que deseas eliminar esta tienda? Esta acción no se puede deshacer.
        </div>

        <table class="table table-bordered">
            <tr>
                <th>Código</th>
                <td><?= htmlspecialchars($datosTienda["id_tienda"]) ?></td>
            </tr>

            <tr>
                <th>Nombre</th>
                <td><?= htmlspecialchars($datosTienda["nombre_tienda"]) ?></td>
            </tr>

            <tr>
                <th>Dirección</th>
                <td><?= htmlspecialchars($datosTienda["direcc_tienda"]) ?></td>
            </tr>

            <tr>
                <th>Ciudad</th>
                <td><?= htmlspecialchars($datosTienda["ciudad"]) ?></td>
            </tr>
        </table>

        <form method="POST">
            <button type="submit" class="btn btn-danger">
                Sí, eliminar tienda
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
