
<?php

require_once "config/seguridad.php";
verificarSesion();

require_once "config/conexion.php";

// Obtener estadísticas generales del inventario
$estadisticas = $conexion->query("
    SELECT
        COUNT(*) AS total_productos,
        COALESCE(SUM(stock), 0) AS total_unidades,
        COALESCE(SUM(precio * stock), 0) AS valor_inventario,
        COALESCE(SUM(CASE WHEN stock <= 5 AND stock > 0 THEN 1 ELSE 0 END), 0) AS stock_bajo,
        COALESCE(SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END), 0) AS sin_stock
    FROM productos
")->fetch(PDO::FETCH_ASSOC);

// Obtener productos agrupados por categoría
$consultaCategorias = $conexion->query("
    SELECT categoria, COUNT(*) AS cantidad
    FROM productos
    GROUP BY categoria
    ORDER BY cantidad DESC
");

$categorias = $consultaCategorias->fetchAll(PDO::FETCH_ASSOC);

$etiquetasCategorias = [];
$datosCategorias = [];

foreach ($categorias as $categoria) {
    $etiquetasCategorias[] = $categoria["categoria"] ?: "Sin categoría";
    $datosCategorias[] = (int) $categoria["cantidad"];
}

$productosDisponibles =
    (int) $estadisticas["total_productos"]
    - (int) $estadisticas["stock_bajo"]
    - (int) $estadisticas["sin_stock"];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NovaMarket - Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php require "includes/sidebar.php"; ?>

    <main class="main-content">

        <?php require "includes/header.php"; ?>

        <!-- Bienvenida -->
        <section class="dashboard-intro mb-4">
            <h2>
                ¡Hola,
                <?= htmlspecialchars($_SESSION["usuario"]["nombre"], ENT_QUOTES, "UTF-8") ?>!
            </h2>

            <p>Este es el resumen general de tu inventario.</p>
        </section>

        <!-- Estadísticas -->
        <section class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon stat-icon-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div>
                        <p>Total de productos</p>
                        <h3><?= (int) $estadisticas["total_productos"] ?></h3>
                        <small>Productos registrados</small>
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon stat-icon-blue">
                        <i class="bi bi-boxes"></i>
                    </div>

                    <div>
                        <p>Unidades disponibles</p>
                        <h3><?= (int) $estadisticas["total_unidades"] ?></h3>
                        <small>Unidades en inventario</small>
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon stat-icon-purple">
                        <i class="bi bi-currency-dollar"></i>
                    </div>

                    <div>
                        <p>Valor del inventario</p>
                        <h3>
                            $<?= number_format(
                                (float) $estadisticas["valor_inventario"],
                                2,
                                ",",
                                "."
                            ) ?>
                        </h3>
                        <small>Precio por stock disponible</small>
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon stat-icon-orange">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                    <div>
                        <p>Stock bajo o agotado</p>

                        <h3>
                            <?= (int) $estadisticas["stock_bajo"]
                                + (int) $estadisticas["sin_stock"] ?>
                        </h3>

                        <small>
                            <?= (int) $estadisticas["stock_bajo"] ?> con stock bajo ·
                            <?= (int) $estadisticas["sin_stock"] ?> sin stock
                        </small>
                    </div>

                </div>
            </div>

        </section>

        <!-- Gráfico y resumen del inventario -->
        <section class="row g-3 mb-4">

            <div class="col-12 col-lg-8">
                <div class="dashboard-card h-100">

                    <div class="section-heading">
                        <div>
                            <h5>Productos por categoría</h5>
                            <p>Distribución de los productos registrados</p>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas id="graficoCategorias"></canvas>
                    </div>

                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="dashboard-card h-100">

                    <div class="section-heading">
                        <div>
                            <h5>Estado del inventario</h5>
                            <p>Disponibilidad de productos</p>
                        </div>
                    </div>

                    <div class="stock-summary">

                        <div class="stock-summary-item">
                            <span class="stock-dot stock-dot-green"></span>
                            <span>Stock disponible</span>
                            <strong><?= $productosDisponibles ?></strong>
                        </div>

                        <div class="stock-summary-item">
                            <span class="stock-dot stock-dot-orange"></span>
                            <span>Stock bajo</span>
                            <strong><?= (int) $estadisticas["stock_bajo"] ?></strong>
                        </div>

                        <div class="stock-summary-item">
                            <span class="stock-dot stock-dot-red"></span>
                            <span>Sin stock</span>
                            <strong><?= (int) $estadisticas["sin_stock"] ?></strong>
                        </div>

                    </div>

                    <div class="stock-summary-note">
                        <i class="bi bi-info-circle"></i>
                        Se considera stock bajo cuando hay 5 unidades o menos.
                    </div>

                </div>
            </div>

        </section>

        <!-- Acceso al listado -->
        <section class="dashboard-card">

            <div class="section-heading flex-wrap">

                <div>
                    <h5>Gestión de productos</h5>
                    <p>Consultá y administrá los productos registrados en NovaMarket.</p>
                </div>

                <a href="productos.php" class="btn btn-primary-custom">
                    <i class="bi bi-box-seam"></i>
                    Ir a productos
                </a>

            </div>

            <div class="d-flex flex-wrap gap-2">

                <span class="badge text-bg-light border p-2">
                    <i class="bi bi-box-seam me-1"></i>
                    <?= (int) $estadisticas["total_productos"] ?> productos
                </span>

                <span class="badge text-bg-light border p-2">
                    <i class="bi bi-boxes me-1"></i>
                    <?= (int) $estadisticas["total_unidades"] ?> unidades
                </span>

            </div>

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Datos del gráfico
        const etiquetasCategorias = <?= json_encode(
            $etiquetasCategorias,
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;

        const datosCategorias = <?= json_encode($datosCategorias) ?>;

        const contextoCategorias = document.getElementById("graficoCategorias");

        new Chart(contextoCategorias, {
            type: "doughnut",

            data: {
                labels: etiquetasCategorias,

                datasets: [{
                    data: datosCategorias,

                    backgroundColor: [
                        "#14b8a6",
                        "#3b82f6",
                        "#8b5cf6",
                        "#f59e0b",
                        "#ec4899",
                        "#64748b",
                        "#0d9488"
                    ],

                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: "bottom",

                        labels: {
                            usePointStyle: true,
                            padding: 18,

                            font: {
                                family: "Inter"
                            }
                        }
                    }
                }
            }
        });

        // Menú lateral responsive
        const menuToggle = document.getElementById("menuToggle");
        const sidebar = document.getElementById("sidebar");

        menuToggle.addEventListener("click", function () {
            sidebar.classList.toggle("show");
        });

        document.addEventListener("click", function (evento) {

            if (
                window.innerWidth <= 992 &&
                !sidebar.contains(evento.target) &&
                !menuToggle.contains(evento.target)
            ) {
                sidebar.classList.remove("show");
            }

        });
    </script>

</body>
</html>
