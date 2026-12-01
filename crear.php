
<?php

require_once "config/seguridad.php";
verificarSesion();

require_once "config/conexion.php";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nuevo producto - NovaMarket</title>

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

        <!-- Encabezado de la página -->
        <section class="dashboard-intro mb-4">

            <a href="productos.php" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Volver a productos
            </a>

            <h2 class="mt-3">Nuevo producto</h2>

            <p>
                Completá los datos para registrar un nuevo producto en el inventario.
            </p>

        </section>

        <!-- Formulario -->
        <section class="dashboard-card">

            <div class="section-heading mb-4">

                <div>
                    <h5>Información del producto</h5>
                    <p>Ingresá los datos correspondientes para continuar.</p>
                </div>

                <div class="form-heading-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

            </div>

            <form action="guardar.php" method="POST">

                <div class="row g-3">

                    <div class="col-12">

                        <label for="nombre" class="form-label">
                            Nombre del producto
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            maxlength="100"
                            placeholder="Ej. Notebook Lenovo IdeaPad"
                            required
                        >

                    </div>

                    <div class="col-12">

                        <label for="categoria" class="form-label">
                            Categoría
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="categoria"
                            name="categoria"
                            maxlength="50"
                            placeholder="Ej. Computadoras"
                            required
                        >

                    </div>

                    <div class="col-12 col-md-6">

                        <label for="precio" class="form-label">
                            Precio
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">$</span>

                            <input
                                type="number"
                                class="form-control"
                                id="precio"
                                name="precio"
                                min="0.01"
                                step="0.01"
                                placeholder="250000"
                                required
                            >
                        </div>

                    </div>

                    <div class="col-12 col-md-6">

                        <label for="stock" class="form-label">
                            Stock disponible
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="stock"
                            name="stock"
                            min="0"
                            step="1"
                            placeholder="10"
                            required
                        >

                    </div>

                    <div class="col-12">

                        <label for="descripcion" class="form-label">
                            Descripción
                        </label>

                        <textarea
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            rows="4"
                            placeholder="Escribí una breve descripción del producto..."
                        ></textarea>

                    </div>

                </div>

                <div class="form-actions mt-4 pt-3">

                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-lg"></i>
                        Guardar producto
                    </button>

                    <a href="productos.php" class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </div>

            </form>

        </section>

    </main>

    <script>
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
