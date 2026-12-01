
<?php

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
    private $conexion;

    public function __construct(PDO $conexion)
    {
        $this->clientes = new SplObjectStorage();
        $this->conexion = $conexion;
    }

    public function onOpen(ConnectionInterface $conexion)
    {
        $this->clientes->attach($conexion);

        echo "Cliente conectado: {$conexion->resourceId}\n";
    }

    public function onMessage(ConnectionInterface $emisor, $mensaje)
    {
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

            $consulta = $this->conexion->prepare(
                "INSERT INTO notificaciones (titulo, mensaje, tipo)
                 VALUES (:titulo, :mensaje, :tipo)"
            );

            $consulta->execute([
                ":titulo" => $titulo,
                ":mensaje" => $contenido,
                ":tipo" => $tipo
            ]);

            $id = $this->conexion->lastInsertId();

            $consulta = $this->conexion->prepare(
                "SELECT id, titulo, mensaje, tipo, leida, fecha_creacion
                 FROM notificaciones
                 WHERE id = :id"
            );

            $consulta->execute([":id" => $id]);

            $notificacion = $consulta->fetch(PDO::FETCH_ASSOC);

            $respuesta = json_encode($notificacion);

            foreach ($this->clientes as $cliente) {
                $cliente->send($respuesta);
            }

            echo "Notificación guardada y enviada: {$titulo}\n";

        } catch (Exception $error) {
            echo "Error al procesar la notificación: "
                . $error->getMessage() . "\n";
        }
    }

    public function onClose(ConnectionInterface $conexion)
    {
        $this->clientes->detach($conexion);

        echo "Cliente desconectado: {$conexion->resourceId}\n";
    }

    public function onError(ConnectionInterface $conexion, Exception $error)
    {
        echo "Error: {$error->getMessage()}\n";

        $conexion->close();
    }
}

$puerto = (int) (getenv("PORT") ?: 8080);

$servidor = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ServidorNotificaciones($conexion)
        )
    ),
    $puerto,
    "0.0.0.0"
);

echo "Servidor WebSocket iniciado en el puerto {$puerto}...\n";

$servidor->run();

?>
