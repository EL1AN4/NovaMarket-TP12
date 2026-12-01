
<?php

require_once __DIR__ . "/../config/seguridad.php";
require_once __DIR__ . "/../config/conexion.php";

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "error" => "Método no permitido."
    ]);

    exit;
}

if (!isset($_SESSION["usuario"])) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "error" => "No hay una sesión activa."
    ]);

    exit;
}

try {
    $consulta = $conexion->prepare(
        "UPDATE notificaciones
         SET leida = 1
         WHERE leida = 0"
    );

    $consulta->execute();

    echo json_encode([
        "success" => true,
        "mensaje" => "Notificaciones marcadas como leídas."
    ]);

} catch (PDOException $error) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "error" => "No se pudieron actualizar las notificaciones."
    ]);
}

?>
