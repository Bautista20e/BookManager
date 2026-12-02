
<?php

require_once __DIR__ . "/../../models/Tienda.php";

$tituloPagina = "Registrar Tienda";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $datos = [
        "id_tienda" => trim($_POST["id_tienda"] ?? ""),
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
            $tienda = new Tienda();
            $tienda->create($datos);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = "No se pudo registrar la tienda. Verifica que el código no esté repetido.";
        }
    }
}

require_once __DIR__ . "/../../includes/header.php";
?>

<div class="mb-4">
    <h1 class="h3">Registrar tienda</h1>
    <p class="text-muted">Completa los datos de la nueva tienda.</p>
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
                    <label for="id_tienda" class="form-label">Código de tienda</label>
                    <input type="text" name="id_tienda" id="id_tienda"
                           class="form-control" maxlength="4" required
                           value="<?= htmlspecialchars($_POST["id_tienda"] ?? "") ?>">
                </div>

                <div class="col-md-8 mb-3">
                    <label for="nombre_tienda" class="form-label">Nombre</label>
                    <input type="text" name="nombre_tienda" id="nombre_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($_POST["nombre_tienda"] ?? "") ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label for="direcc_tienda" class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" id="direcc_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($_POST["direcc_tienda"] ?? "") ?>">
                </div>

                <div class="col-md-5 mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" id="ciudad"
                           class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($_POST["ciudad"] ?? "") ?>">
                </div>

                <div class="col-md-2 mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <input type="text" name="estado" id="estado"
                           class="form-control" maxlength="2" required
                           value="<?= htmlspecialchars($_POST["estado"] ?? "") ?>">
                </div>

                <div class="col-md-2 mb-3">
                    <label for="pais" class="form-label">País</label>
                    <input type="text" name="pais" id="pais"
                           class="form-control" maxlength="3" required
                           value="<?= htmlspecialchars($_POST["pais"] ?? "") ?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="cod_postal" class="form-label">Código postal</label>
                    <input type="text" name="cod_postal" id="cod_postal"
                           class="form-control" maxlength="5" required
                           value="<?= htmlspecialchars($_POST["cod_postal"] ?? "") ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="terminos" class="form-label">Términos</label>
                    <input type="text" name="terminos" id="terminos"
                           class="form-control" maxlength="6" required
                           placeholder="Net 30"
                           value="<?= htmlspecialchars($_POST["terminos"] ?? "") ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Guardar tienda
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>
    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
