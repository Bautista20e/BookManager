
<?php

require_once __DIR__ . "/../../models/Titulo.php";

$titulo = new Titulo();

$id = $_GET["id"] ?? "";
$datosTitulo = $titulo->getById($id);

if (!$datosTitulo) {
    die("El título solicitado no existe.");
}

$publicadores = $titulo->getPublicadores();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $datos = [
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
        $datos["titulo"] === "" ||
        $datos["tipo"] === "" ||
        $datos["id_pub"] === "" ||
        $datos["notas"] === "" ||
        $datos["fecha_pub"] === "" ||
        $datos["contrato"] === ""
    ) {
        $error = "Completa todos los campos obligatorios.";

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
            $titulo->update($id, $datos);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = "No se pudieron actualizar los datos del título.";
        }
    }

    $datosTitulo = array_merge($datosTitulo, $datos);
}

$fechaFormulario = date(
    "Y-m-d\TH:i",
    strtotime($datosTitulo["fecha_pub"])
);

$tituloPagina = "Editar título";

require_once __DIR__ . "/../../includes/header.php";

?>

<h2 class="mb-4">Editar título</h2>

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
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($datosTitulo["id_titulo"]) ?>"
                           disabled>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60"
                           value="<?= htmlspecialchars($datosTitulo["titulo"]) ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15"
                           value="<?= htmlspecialchars($datosTitulo["tipo"]) ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Editorial</label>
                    <select name="id_pub" class="form-select" required>
                        <?php foreach ($publicadores as $editorial): ?>
                            <option value="<?= htmlspecialchars($editorial["id_pub"]) ?>"
                                <?= $datosTitulo["id_pub"] === $editorial["id_pub"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($editorial["nombre_pub"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" class="form-control"
                           min="0" step="0.01"
                           value="<?= htmlspecialchars((string)($datosTitulo["precio"] ?? "")) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control"
                           step="0.01"
                           value="<?= htmlspecialchars((string)($datosTitulo["avance"] ?? "")) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control"
                           min="0" step="1"
                           value="<?= htmlspecialchars((string)($datosTitulo["total_ventas"] ?? "")) ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control"
                              maxlength="255" required><?= htmlspecialchars($datosTitulo["notas"]) ?></textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="datetime-local" name="fecha_pub"
                           class="form-control"
                           value="<?= htmlspecialchars($fechaFormulario) ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select" required>
                        <option value="1" <?= $datosTitulo["contrato"] === "1" ? "selected" : "" ?>>Sí</option>
                        <option value="0" <?= $datosTitulo["contrato"] === "0" ? "selected" : "" ?>>No</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Actualizar título
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
