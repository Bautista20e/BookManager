
<?php

require_once __DIR__ . "/../../models/Titulo.php";

$titulo = new Titulo();

$id = $_GET["id"] ?? "";
$datosTitulo = $titulo->getById($id);

if (!$datosTitulo) {
    die("El título solicitado no existe.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        $titulo->delete($id);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        $error = "No se pudo eliminar el título. Puede estar relacionado con otros registros.";
    }
}

$tituloPagina = "Eliminar título";

require_once __DIR__ . "/../../includes/header.php";

?>

<h2 class="mb-4">Eliminar título</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="alert alert-warning">
            ¿Estás seguro de que deseas eliminar este título?
            Esta acción no se puede deshacer.
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <p>
            <strong>Código:</strong>
            <?= htmlspecialchars($datosTitulo["id_titulo"]) ?>
        </p>

        <p>
            <strong>Título:</strong>
            <?= htmlspecialchars($datosTitulo["titulo"]) ?>
        </p>

        <form method="POST">

            <button type="submit" class="btn btn-danger">
                Sí, eliminar
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
