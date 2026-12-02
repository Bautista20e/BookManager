
<?php

require_once __DIR__ . "/../../models/Tienda.php";

$tituloPagina = "Editar Tienda";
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

    $datos = [
        "nombre_tienda" => trim($_POST["nombre_tienda"] ?? ""),
        "direcc_tienda" => trim($_POST["direcc_tienda"] ?? ""),
        "ciudad" => trim($_POST["ciudad"] ?? ""),
        "estado" => trim($_POST["estado"] ?? ""),
        "pais" => trim($_POST["pais"] ?? ""),
        "cod_postal" => trim($_POST["cod_postal"] ?? ""),
        "terminos" => trim($_POST["terminos"] ?? "")
    ];

    foreach ($datos as $valor) {
        if ($valor === "") {
            $error = "Todos los campos son obligatorios.";
            break;
        }
    }

    if ($error === "") {
        try {
            $tienda->update($id, $datos);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = "No se pudo actualizar la tienda.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $error !== "") {
    $datosTienda = array_merge($datosTienda, $datos);
}

require_once __DIR__ . "/../../includes/header.php";
?>

<div class="mb-4">
    <h1 class="h3">Editar tienda</h1>
    <p class="text-muted">Modifica la información de la tienda seleccionada.</p>
</div>

<?php if ($error !== ""): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Código de tienda</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($datosTienda["id_tienda"]) ?>"
                           disabled>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($datosTienda["nombre_tienda"]) ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($datosTienda["direcc_tienda"]) ?>">
                </div>

                <div class="col-md-5 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad"
                           class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($datosTienda["ciudad"]) ?>">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado"
                           class="form-control" maxlength="2" required
                           value="<?= htmlspecialchars($datosTienda["estado"]) ?>">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais"
                           class="form-control" maxlength="3" required
                           value="<?= htmlspecialchars($datosTienda["pais"]) ?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal"
                           class="form-control" maxlength="5" required
                           value="<?= htmlspecialchars($datosTienda["cod_postal"]) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos"
                           class="form-control" maxlength="6" required
                           value="<?= htmlspecialchars($datosTienda["terminos"]) ?>">
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
