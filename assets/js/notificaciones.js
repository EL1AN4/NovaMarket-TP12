
const direccionWebSocket =
    window.NOVAMARKET_WEBSOCKET_URL || "ws://localhost:8080";

let conexionWebSocket;
let notificaciones = [];

document.addEventListener("DOMContentLoaded", () => {
    const botonNotificaciones = document.getElementById("notificationButton");
    const panelNotificaciones = document.getElementById("notificationPanel");
    const listaNotificaciones = document.getElementById("notificationList");
    const contadorNotificaciones = document.getElementById("notificationCount");
    const botonMarcarLeidas = document.getElementById("markAllRead");

    botonNotificaciones.addEventListener("click", () => {
        const estaAbierto = !panelNotificaciones.hidden;

        panelNotificaciones.hidden = estaAbierto;
        botonNotificaciones.setAttribute("aria-expanded", String(!estaAbierto));
    });

    document.addEventListener("click", (evento) => {
        const contenedor = document.querySelector(".notification-wrapper");

        if (!contenedor.contains(evento.target)) {
            panelNotificaciones.hidden = true;
            botonNotificaciones.setAttribute("aria-expanded", "false");
        }
    });

    cargarNotificaciones();
    conectarWebSocket();

    window.addEventListener("notificacionRecibida", (evento) => {
        const nuevaNotificacion = evento.detail;

        if (!nuevaNotificacion.id) {
            return;
        }

        if (!notificaciones.some(
            (notificacion) => Number(notificacion.id) === Number(nuevaNotificacion.id)
        )) {
            notificaciones.unshift(nuevaNotificacion);
            notificaciones = notificaciones.slice(0, 20);
            mostrarNotificaciones();
        }
    });

    botonMarcarLeidas.addEventListener("click", marcarTodasComoLeidas);

    function actualizarContador() {
        const pendientes = notificaciones.filter(
            (notificacion) => Number(notificacion.leida) === 0
        ).length;

        contadorNotificaciones.textContent = pendientes > 99 ? "99+" : pendientes;
        contadorNotificaciones.hidden = pendientes === 0;
    }

    function mostrarNotificaciones() {
        listaNotificaciones.innerHTML = "";

        if (notificaciones.length === 0) {
            listaNotificaciones.innerHTML = `
                <div class="notification-empty">
                    No hay notificaciones disponibles.
                </div>
            `;

            actualizarContador();
            return;
        }

        notificaciones.forEach((notificacion) => {
            const elemento = document.createElement("div");
            elemento.className = "notification-item";

            if (Number(notificacion.leida) === 0) {
                elemento.classList.add("unread");
            }

            const iconos = {
                info: "bi-info-circle",
                success: "bi-check-circle",
                warning: "bi-exclamation-triangle",
                danger: "bi-x-circle"
            };

            const icono = iconos[notificacion.tipo] || iconos.info;

            const contenido = document.createElement("div");
            contenido.className = "notification-icon";
            contenido.innerHTML = `<i class="bi ${icono}"></i>`;

            const detalles = document.createElement("div");
            detalles.className = "notification-content";

            const titulo = document.createElement("strong");
            titulo.textContent = notificacion.titulo;

            const mensaje = document.createElement("p");
            mensaje.textContent = notificacion.mensaje;

            const fecha = document.createElement("small");
            fecha.textContent = notificacion.fecha_creacion;

            detalles.append(titulo, mensaje, fecha);
            elemento.append(contenido, detalles);
            listaNotificaciones.appendChild(elemento);
        });

        actualizarContador();
    }

    async function cargarNotificaciones() {
        try {
            const respuesta = await fetch("api/notificaciones.php");

            if (!respuesta.ok) {
                throw new Error("No se pudieron cargar las notificaciones.");
            }

            const datos = await respuesta.json();

            if (!datos.success) {
                throw new Error(datos.error || "Error al recuperar los datos.");
            }

            notificaciones = datos.notificaciones;
            mostrarNotificaciones();

        } catch (error) {
            console.error("Error al cargar notificaciones:", error);

            listaNotificaciones.innerHTML = `
                <div class="notification-empty">
                    No se pudieron cargar las notificaciones.
                </div>
            `;
        }
    }

    async function marcarTodasComoLeidas() {
        try {
            const respuesta = await fetch("api/marcar_notificaciones_leidas.php", {
                method: "POST"
            });

            const datos = await respuesta.json();

            if (!respuesta.ok || !datos.success) {
                throw new Error(datos.error || "No se pudieron actualizar las notificaciones.");
            }

            notificaciones = notificaciones.map((notificacion) => ({
                ...notificacion,
                leida: 1
            }));

            mostrarNotificaciones();

            console.log(datos.mensaje);

        } catch (error) {
            console.error("Error al marcar notificaciones:", error);
            alert("No se pudieron marcar las notificaciones como leídas.");
        }
    }
});

function conectarWebSocket() {
    conexionWebSocket = new WebSocket(direccionWebSocket);

    conexionWebSocket.addEventListener("open", () => {
        console.log("Conexión WebSocket establecida.");

        const elementoPendiente = document.getElementById("pendingNotification");

        if (elementoPendiente) {
            try {
                const datos = JSON.parse(elementoPendiente.dataset.notification);

                conexionWebSocket.send(JSON.stringify(datos));
                elementoPendiente.remove();

                console.log("Notificación automática enviada.");
            } catch (error) {
                console.error("No se pudo enviar la notificación pendiente:", error);
            }
        }
    });

    conexionWebSocket.addEventListener("message", (evento) => {
        let datos;

        try {
            datos = JSON.parse(evento.data);
        } catch (error) {
            datos = { mensaje: evento.data };
        }

        console.log("Notificación recibida:", datos);

        window.dispatchEvent(
            new CustomEvent("notificacionRecibida", {
                detail: datos
            })
        );
    });

    conexionWebSocket.addEventListener("error", () => {
        console.error("Error en la conexión WebSocket.");
    });

    conexionWebSocket.addEventListener("close", () => {
        console.log("Conexión WebSocket cerrada.");
    });
}
