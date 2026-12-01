<?php

require_once "config/seguridad.php";
verificarSesion();

require_once "config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método de solicitud no permitido.");
}

// Obtener el ID del producto
$id = $_POST['id'] ?? null;

// Validar el ID recibido
if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("ID de producto no valido.");
}

try {

    // Eliminar el producto de la base de datos
    $consulta = $conexion->prepare(
        "DELETE FROM productos WHERE id = :id"
    );

    $consulta->execute(['id' => $id]);

    // Volver al listado de productos
    header("Location: index.php");
    exit;

} catch (PDOException $error) {

    die("Error al eliminar el producto.");

}

?>
