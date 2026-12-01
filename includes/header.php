
<header class="topbar">

    <div class="topbar-left">
        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Abrir menú"
        >
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h4 class="mb-0">Panel de control</h4>
            <small class="text-secondary">
                Administración de NovaMarket
            </small>
        </div>
    </div>

    <div class="topbar-actions">

        <div class="notification-wrapper">

            <button
                type="button"
                class="notification-button"
                id="notificationButton"
                aria-label="Ver notificaciones"
                aria-expanded="false"
            >
                <i class="bi bi-bell"></i>

                <span
                    class="notification-count"
                    id="notificationCount"
                    hidden
                >
                    0
                </span>
            </button>

            <div
                class="notification-panel"
                id="notificationPanel"
                hidden
            >
                <div class="notification-panel-header">

                    <div>
                        <h6>Notificaciones</h6>
                        <small>Actividad reciente de NovaMarket</small>
                    </div>

                    <button
                        type="button"
                        id="markAllRead"
                        class="mark-all-read"
                    >
                        Marcar todas como leídas
                    </button>

                </div>

                <div
                    class="notification-list"
                    id="notificationList"
                >
                    <div class="notification-empty">
                        Cargando notificaciones...
                    </div>
                </div>

            </div>

        </div>

        <div class="topbar-user">

            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION["usuario"]["nombre"], 0, 1)) ?>
            </div>

            <div class="user-info">
                <strong>
                    <?= htmlspecialchars(
                        $_SESSION["usuario"]["nombre"] . " " . $_SESSION["usuario"]["apellido"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </strong>

                <small>
                    <?= ucfirst($_SESSION["usuario"]["rol"]) ?>
                </small>
            </div>

        </div>

    </div>

</header>

<?php if (isset($_SESSION["notificacion_pendiente"])): ?>
    <div
        id="pendingNotification"
        data-notification="<?= htmlspecialchars(
            json_encode(
                $_SESSION["notificacion_pendiente"],
                JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP
            ),
            ENT_QUOTES,
            "UTF-8"
        ) ?>"
        hidden
    ></div>

    <?php unset($_SESSION["notificacion_pendiente"]); ?>
<?php endif; ?>

<script>
    window.NOVAMARKET_WEBSOCKET_URL = <?= json_encode(
        getenv("WEBSOCKET_URL") ?: "ws://localhost:8080"
    ) ?>;
</script>

<script src="assets/js/notificaciones.js" defer></script>
