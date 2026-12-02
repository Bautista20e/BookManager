
<?php

$host = $_SERVER['HTTP_HOST'] ?? '';

$baseUrl = (strpos($host, 'localhost') !== false)
    ? '/BookManager'
    : '';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tituloPagina ?? "BookManager") ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
    min-height: calc(100vh - 56px);
    background: linear-gradient(
        180deg,
        #1e2f6f 0%,
        #22439a 50%,
        #2f66e8 100%
    );
}

        .sidebar a {
            color: #ced4da;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }

        .sidebar a:hover {
            background-color: #343a40;
            color: white;
        }

        .contenido {
            padding: 25px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= $baseUrl ?>/">
            BookManager
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar p-0">

            <h6 class="text-white px-3 mt-4 mb-3">
                MENÚ PRINCIPAL
            </h6>

            <a href="<?= $baseUrl ?>/">
                Inicio
            </a>

            <a href="<?= $baseUrl ?>/views/tiendas/index.php">
                Tiendas
            </a>

            <a href="<?= $baseUrl ?>/views/titulos/index.php">
                Títulos
            </a>

        </aside>

        <main class="col-md-9 col-lg-10 contenido">
