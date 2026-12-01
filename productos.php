
<?php

require_once "config/seguridad.php";
verificarSesion();

require_once "config/conexion.php";

// Consultar productos
$consulta = $conexion->query("
    SELECT *
    FROM productos
    ORDER BY id DESC
");

$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Obtener categorías disponibles
$consultaCategorias = $conexion->query("
    SELECT DISTINCT categoria
    FROM productos
    WHERE categoria IS NOT NULL AND categoria <> ''
    ORDER BY categoria ASC
");

$categorias = $consultaCategorias->fetchAll(PDO::FETCH_COLUMN);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NovaMarket - Productos</title>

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

        <!-- Presentación -->
        <section class="dashboard-intro mb-4">

            <h2>Gestión de productos</h2>

            <p>
                Consultá, buscá y administrá los productos de NovaMarket.
            </p>

        </section>

        <!-- Listado -->
        <section class="dashboard-card" id="productos">

            <div class="section-heading flex-wrap">

                <div>
                    <h5>Listado de productos</h5>

                    <p>
                        Total de productos registrados:
                        <strong><?= count($productos) ?></strong>
                    </p>
                </div>

                <a href="crear.php" class="btn btn-primary-custom">
                    <i class="bi bi-plus-lg"></i>
                    Nuevo producto
                </a>

            </div>

            <!-- Buscador y filtros -->
            <div class="row g-3 mb-3">

                <div class="col-12 col-md-5">

                    <div class="search-box">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            id="buscarProducto"
                            class="form-control"
                            placeholder="Buscar por nombre o descripción..."
                        >
                    </div>

                </div>

                <div class="col-12 col-md-3">

                    <select id="filtroCategoria" class="form-select">

                        <option value="">Todas las categorías</option>

                        <?php foreach ($categorias as $categoria): ?>

                            <option value="<?= htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") ?>">
                                <?= htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-12 col-md-4">

                    <select id="filtroStock" class="form-select">

                        <option value="">Todos los estados</option>
                        <option value="disponible">Stock disponible</option>
                        <option value="bajo">Stock bajo</option>
                        <option value="agotado">Sin stock</option>

                    </select>

                </div>

            </div>

            <!-- Tabla -->
            <div class="table-responsive">

                <table class="table align-middle dashboard-table" id="tablaProductos">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($productos) > 0): ?>

                            <?php foreach ($productos as $producto): ?>

                                <?php
                                $stock = (int) $producto["stock"];

                                if ($stock === 0) {
                                    $estadoStock = "agotado";
                                } elseif ($stock <= 5) {
                                    $estadoStock = "bajo";
                                } else {
                                    $estadoStock = "disponible";
                                }
                                ?>

                                <tr
                                    class="product-row"
                                    data-categoria="<?= htmlspecialchars($producto["categoria"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                                    data-stock="<?= $estadoStock ?>"
                                >

                                    <td class="text-secondary">
                                        #<?= (int) $producto["id"] ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($producto["nombre"], ENT_QUOTES, "UTF-8") ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="category-badge">
                                            <?= htmlspecialchars($producto["categoria"] ?? "", ENT_QUOTES, "UTF-8") ?>
                                        </span>
                                    </td>

                                    <td class="fw-semibold">
                                        $<?= number_format(
                                            (float) $producto["precio"],
                                            2,
                                            ",",
                                            "."
                                        ) ?>
                                    </td>

                                    <td>

                                        <?php if ($stock === 0): ?>

                                            <span class="stock-badge stock-empty">
                                                Sin stock
                                            </span>

                                        <?php elseif ($stock <= 5): ?>

                                            <span class="stock-badge stock-low">
                                                <?= $stock ?> unidades
                                            </span>

                                        <?php else: ?>

                                            <span class="stock-badge stock-available">
                                                <?= $stock ?> unidades
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="description-cell">
                                        <?= htmlspecialchars(
                                            $producto["descripcion"] ?? "",
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>
                                    </td>

                                    <td>

                                        <div class="d-flex align-items-center gap-2">

                                            <a
                                                href="editar.php?id=<?= (int) $producto["id"] ?>"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Editar producto"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form
                                                action="eliminar.php"
                                                method="POST"
                                                onsubmit="return confirm('¿Estás seguro de eliminar este producto?');"
                                                class="mb-0"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $producto["id"] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar producto"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">
                                    No hay productos registrados.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <p
                    id="sinResultados"
                    class="text-secondary text-center py-3 d-none"
                >
                    No se encontraron productos con los filtros seleccionados.
                </p>

            </div>

            <div class="table-footer">
                Productos encontrados:
                <strong id="totalResultados"><?= count($productos) ?></strong>
            </div>

        </section>

    </main>

    <script>
        // Elementos de búsqueda y filtros
        const buscador = document.getElementById("buscarProducto");
        const filtroCategoria = document.getElementById("filtroCategoria");
        const filtroStock = document.getElementById("filtroStock");

        const filas = document.querySelectorAll(".product-row");
        const mensajeSinResultados = document.getElementById("sinResultados");
        const totalResultados = document.getElementById("totalResultados");

        // Aplicar búsqueda y filtros
        function filtrarProductos() {

            const texto = buscador.value.toLowerCase().trim();
            const categoriaSeleccionada = filtroCategoria.value.toLowerCase();
            const stockSeleccionado = filtroStock.value;

            let resultados = 0;

            filas.forEach(function (fila) {

                const contenido = fila.textContent.toLowerCase();
                const categoria = fila.dataset.categoria.toLowerCase();
                const stock = fila.dataset.stock;

                const coincideTexto = contenido.includes(texto);

                const coincideCategoria =
                    categoriaSeleccionada === "" ||
                    categoria === categoriaSeleccionada;

                const coincideStock =
                    stockSeleccionado === "" ||
                    stock === stockSeleccionado;

                const mostrar =
                    coincideTexto &&
                    coincideCategoria &&
                    coincideStock;

                fila.style.display = mostrar ? "" : "none";

                if (mostrar) {
                    resultados++;
                }

            });

            totalResultados.textContent = resultados;

            mensajeSinResultados.classList.toggle(
                "d-none",
                resultados !== 0
            );
        }

        buscador.addEventListener("input", filtrarProductos);
        filtroCategoria.addEventListener("change", filtrarProductos);
        filtroStock.addEventListener("change", filtrarProductos);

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
