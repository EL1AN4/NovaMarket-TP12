
<?php

require_once "config/seguridad.php";
verificarSesion();

require_once "config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método de solicitud no permitido.");
}

// Recibir los datos del formulario
$id = $_POST["id"] ?? null;
$nombre = trim($_POST["nombre"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");
$precio = $_POST["precio"] ?? "";
$stock = $_POST["stock"] ?? "";
$descripcion = trim($_POST["descripcion"] ?? "");

// Validar los datos recibidos
if (
    $nombre === "" ||
    $categoria === "" ||
    !is_numeric($precio) ||
    $precio <= 0 ||
    filter_var($stock, FILTER_VALIDATE_INT) === false ||
    $stock < 0
) {
    die("Los datos ingresados no son validos.");
}

try {

    if ($id !== null) {

        // Actualizar un producto existente
        $consulta = $conexion->prepare(
            "UPDATE productos
             SET nombre = :nombre,
                 categoria = :categoria,
                 precio = :precio,
                 stock = :stock,
                 descripcion = :descripcion
             WHERE id = :id"
        );

        $consulta->execute([
            "nombre" => $nombre,
            "categoria" => $categoria,
            "precio" => $precio,
            "stock" => $stock,
            "descripcion" => $descripcion,
            "id" => $id
        ]);

    } else {

        // Registrar un producto nuevo
        $consulta = $conexion->prepare(
            "INSERT INTO productos (nombre, categoria, precio, stock, descripcion)
             VALUES (:nombre, :categoria, :precio, :stock, :descripcion)"
        );

        $consulta->execute([
            "nombre" => $nombre,
            "categoria" => $categoria,
            "precio" => $precio,
            "stock" => $stock,
            "descripcion" => $descripcion
        ]);

        // Preparar la notificación del nuevo producto
        $_SESSION["notificacion_pendiente"] = [
            "titulo" => "Nuevo producto registrado",
            "mensaje" => "Se agregó el producto: " . $nombre,
            "tipo" => "success"
        ];
    }

    // Volver al listado de productos
    header("Location: index.php");
    exit;

} catch (PDOException $error) {

    die("Error al guardar el producto.");

}

?>
