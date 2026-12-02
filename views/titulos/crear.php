
<?php

require_once __DIR__ . "/../../models/Titulo.php";

$titulo = new Titulo();
$publicadores = $titulo->getPublicadores();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $datos = [
        "id_titulo" => trim($_POST["id_titulo"]),
        "titulo" => trim($_POST["titulo"]),
        "tipo" => trim($_POST["tipo"]),
        "id_pub" => trim($_POST["id_pub"]),
        "precio" => $_POST["precio"] !== "" ? $_POST["precio"] : null,
        "avance" => $_POST["avance"] !== "" ? $_POST["avance"] : null,
        "total_ventas" => $_POST["total_ventas"] !== "" ? $_POST["total_ventas"] : null,
        "notas" => trim($_POST["notas"]),
        "fecha_pub" => $_POST["fecha_pub"],
        "contrato" => trim($_POST["contrato"])
    ];

    if (
        $datos["id_titulo"] === "" ||
        $datos["titulo"] === "" ||
        $datos["tipo"] === "" ||
        $datos["id_pub"] === "" ||
        $datos["notas"] === "" ||
        $datos["fecha_pub"] === "" ||
        $datos["contrato"] === ""
    ) {
        $error = "Completa todos los campos obligatorios.";

    } elseif (strlen($datos["id_titulo"]) > 6) {
        $error = "El código del título no puede superar 6 caracteres.";

    } elseif ($datos["precio"] !== null && (!is_numeric($datos["precio"]) || $datos["precio"] < 0)) {
        $error = "El precio debe ser un número igual o mayor que cero.";

    } elseif ($datos["avance"] !== null && !is_numeric($datos["avance"])) {
        $error = "El avance debe ser un número válido.";

    } elseif ($datos["total_ventas"] !== null && filter_var($datos["total_ventas"], FILTER_VALIDATE_INT) === false) {
        $error = "El total de ventas debe ser un número entero.";

    } elseif (!in_array($datos["contrato"], ["0", "1"], true)) {
        $error = "Selecciona una opción válida para el contrato.";

    } else {

        try {
            $titulo->create($datos);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = "No se pudo registrar el título. Verifica que el código no esté repetido.";
        }
    }
}

$tituloPagina = "Registrar título";

require_once __DIR__ . "/../../includes/header.php";

?>

<h2 class="mb-4">Registrar nuevo título</h2>

<?php if ($error !== ""): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Código del título</label>
                    <input type="text" name="id_titulo" class="form-control"
                           maxlength="6" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Editorial</label>
                    <select name="id_pub" class="form-select" required>
                        <option value="">Selecciona una editorial</option>

                        <?php foreach ($publicadores as $editorial): ?>
                            <option value="<?= htmlspecialchars($editorial["id_pub"]) ?>">
                                <?= htmlspecialchars($editorial["nombre_pub"]) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" class="form-control"
                           min="0" step="0.01">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control"
                           step="0.01">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control"
                           min="0" step="1">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control"
                              maxlength="255" required></textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="datetime-local" name="fecha_pub"
                           class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select" required>
                        <option value="">Selecciona una opción</option>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar título
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
