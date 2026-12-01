<?php

define("NOVAMARKET_WEBSOCKET", true);

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../config/conexion.php";

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

class ServidorNotificaciones implements MessageComponentInterface
{
    private $clientes;

    public function __construct()
    {
        $this->clientes = new SplObjectStorage();
    }

    public function onOpen(ConnectionInterface $conexion)
    {
        $this->clientes->attach($conexion);

        echo "Cliente conectado: {$conexion->resourceId}\n";
    }

    public function onMessage(ConnectionInterface $emisor, $mensaje)
    {
        $conexion = null;

        try {

            $datos = json_decode($mensaje, true);

            if (
                !is_array($datos) ||
                empty($datos["titulo"]) ||
                empty($datos["mensaje"])
            ) {
                echo "Notificación inválida recibida.\n";
                return;
            }

            $titulo = trim($datos["titulo"]);
            $contenido = trim($datos["mensaje"]);
            $tipo = $datos["tipo"] ?? "info";

            // Crear una conexión nueva para cada notificación.
            $conexion = obtenerConexion();

            $consulta = $conexion->prepare(
                "INSERT INTO notificaciones (titulo, mensaje, tipo)
                 VALUES (:titulo, :mensaje, :tipo)"
            );

            $consulta->execute([
                ":titulo" => $titulo,
                ":mensaje" => $contenido,
                ":tipo" => $tipo
            ]);

            $id = $conexion->lastInsertId();

            $consulta = $conexion->prepare(
                "SELECT id, titulo, mensaje, tipo, leida, fecha_creacion
                 FROM notificaciones
                 WHERE id = :id"
            );

            $consulta->execute([":id" => $id]);

            $notificacion = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$notificacion) {
                throw new RuntimeException(
                    "No se pudo recuperar la notificación guardada."
                );
            }

            $respuesta = json_encode($notificacion);

            if ($respuesta === false) {
                throw new RuntimeException(
                    "No se pudo convertir la notificación a JSON."
                );
            }

            // Cerrar la conexión con TiDB antes de enviar los mensajes.
            $conexion = null;

            foreach ($this->clientes as $cliente) {
                $cliente->send($respuesta);
            }

            echo "Notificación guardada y enviada: {$titulo}\n";

        } catch (Throwable $error) {

            $conexion = null;

            echo "Error al procesar la notificación: "
                . $error->getMessage() . "\n";
        }
    }

    public function onClose(ConnectionInterface $conexion)
    {
        $this->clientes->detach($conexion);

        echo "Cliente desconectado: {$conexion->resourceId}\n";
    }

    public function onError(
        ConnectionInterface $conexion,
        Exception $error
    ) {
        echo "Error WebSocket: {$error->getMessage()}\n";

        $conexion->close();
    }
}

$puerto = (int) (getenv("PORT") ?: 8080);

$servidor = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ServidorNotificaciones()
        )
    ),
    $puerto,
    "0.0.0.0"
);

echo "Servidor WebSocket iniciado en el puerto {$puerto}...\n";

$servidor->run();

?>
