
<?php
$paginaActual = basename($_SERVER["PHP_SELF"]);
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">N</div>
        <div>
            <h5>NovaMarket</h5>
            <small>Panel de administración</small>
        </div>
    </div>

    <div class="sidebar-section">
        <span class="sidebar-label">MENÚ PRINCIPAL</span>

        <a
            href="index.php"
            class="sidebar-link <?= $paginaActual === 'index.php' ? 'active' : '' ?>"
        >
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <a
            href="productos.php"
            class="sidebar-link <?= $paginaActual === 'productos.php' ? 'active' : '' ?>"
        >
            <i class="bi bi-box-seam"></i>
            <span>Productos</span>
        </a>

        <?php if ($_SESSION["usuario"]["rol"] === "administrador"): ?>

            <a
                href="usuarios.php"
                class="sidebar-link <?= $paginaActual === 'usuarios.php' ? 'active' : '' ?>"
            >
                <i class="bi bi-people"></i>
                <span>Usuarios</span>
            </a>

        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="sidebar-link">
            <i class="bi bi-box-arrow-left"></i>
            <span>Cerrar sesión</span>
        </a>
    </div>

</aside>
