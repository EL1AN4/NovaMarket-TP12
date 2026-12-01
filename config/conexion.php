
<?php

$host = getenv("DB_HOST") ?: "localhost";
$dbname = getenv("DB_NAME") ?: "novamarket_tp9";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASS") ?: "";

$entorno = getenv("APP_ENV") ?: "local";

try {
    $conexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $error) {

    if ($entorno === "production") {
        error_log("Error de conexión a la base de datos: " . $error->getMessage());
        die("No se pudo conectar con la base de datos.");
    }

    die("Error de conexión: " . $error->getMessage());
}
