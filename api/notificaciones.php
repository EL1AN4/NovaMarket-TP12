
<?php

require_once __DIR__ . "/../config/seguridad.php";
require_once __DIR__ . "/../config/conexion.php";

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["usuario"])) {
    http_response_code(401);

    echo json_encode([
        "error" => "No hay una sesión activa."
    ]);

    exit;
}

try {
    $consulta = $conexion->prepare(
        "SELECT id, titulo, mensaje, tipo, leida, fecha_creacion
         FROM notificaciones
         ORDER BY fecha_creacion DESC
         LIMIT 20"
    );

    $consulta->execute();

    $notificaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "notificaciones" => $notificaciones
    ]);

} catch (PDOException $error) {
    http_response_code(500);

    echo json_encode([
        "error" => "No se pudieron recuperar las notificaciones."
    ]);
}

?>
