
<?php

require_once __DIR__ . "/models/Tienda.php";
require_once __DIR__ . "/models/Titulo.php";

$tienda = new Tienda();
$titulo = new Titulo();

$totalTiendas = count($tienda->getAll());
$totalTitulos = count($titulo->getAll());

$tituloPagina = "Panel principal";

require_once __DIR__ . "/includes/header.php";

?>

<style>
    .bienvenida {
        background: linear-gradient(120deg, #172554, #2563eb);
        color: white;
        border-radius: 15px;
        padding: 35px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .bienvenida h2 {
        font-weight: 700;
    }

    .bienvenida p {
        color: #dbeafe;
        margin-bottom: 0;
    }

    .tarjeta-estadistica {
        border: none;
        border-radius: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .tarjeta-estadistica:hover,
    .tarjeta-acceso:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.10);
    }

    .icono-estadistica {
        width: 55px;
        height: 55px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    .tarjeta-acceso {
        border: none;
        border-radius: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
        height: 100%;
    }

    .tarjeta-acceso a {
        text-decoration: none;
    }

    .titulo-seccion {
        font-weight: 700;
        color: #212529;
    }

    .texto-secundario {
        color: #6c757d;
    }
</style>

<!-- Bienvenida -->
<div class="bienvenida shadow-sm">

    <span class="badge bg-light text-primary mb-3">
        SISTEMA DE ADMINISTRACIÓN
    </span>

    <h2>¡Bienvenido a BookManager!</h2>

    <p>
        Administra tu librería, organiza tus tiendas y mantén
        el control de tus títulos desde un solo lugar.
    </p>

</div>

<!-- Estadísticas -->
<h5 class="titulo-seccion mb-3">Resumen general</h5>

<div class="row mb-4">

    <div class="col-md-6 mb-3">
        <div class="card tarjeta-estadistica shadow-sm">
            <div class="card-body d-flex align-items-center">

                <div class="icono-estadistica bg-primary-subtle text-primary me-3">
                    <i class="fs-3">🏬</i>
                </div>

                <div>
                    <p class="texto-secundario mb-1">Tiendas registradas</p>
                    <h3 class="fw-bold mb-0">
                        <?= $totalTiendas ?>
                    </h3>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card tarjeta-estadistica shadow-sm">
            <div class="card-body d-flex align-items-center">

                <div class="icono-estadistica bg-success-subtle text-success me-3">
                    <i class="fs-3">📚</i>
                </div>

                <div>
                    <p class="texto-secundario mb-1">Títulos registrados</p>
                    <h3 class="fw-bold mb-0">
                        <?= $totalTitulos ?>
                    </h3>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- Accesos rápidos -->
<h5 class="titulo-seccion mb-3">Accesos rápidos</h5>

<div class="row">

    <div class="col-md-6 mb-4">
        <div class="card tarjeta-acceso shadow-sm">
            <div class="card-body p-4">

                <div class="icono-estadistica bg-primary-subtle text-primary mb-3">
                    🏬
                </div>

                <h5 class="fw-bold">Gestión de tiendas</h5>

                <p class="texto-secundario">
                    Administra la información de las tiendas,
                    consulta sus datos y realiza modificaciones.
                </p>

                <a href="<?= $baseUrl ?>/views/tiendas/index.php"
                   class="btn btn-primary">
                    Administrar tiendas →
                </a>

            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card tarjeta-acceso shadow-sm">
            <div class="card-body p-4">

                <div class="icono-estadistica bg-success-subtle text-success mb-3">
                    📖
                </div>

                <h5 class="fw-bold">Gestión de títulos</h5>

                <p class="texto-secundario">
                    Registra nuevos libros, consulta el catálogo
                    y administra la información de cada título.
                </p>

                <a href="<?= $baseUrl ?>/views/titulos/index.php"
                   class="btn btn-success">
                    Administrar títulos →
                </a>

            </div>
        </div>
    </div>

</div>

<div class="text-center text-secondary small mt-3 mb-2">
    BookManager · Sistema de administración de librería
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
