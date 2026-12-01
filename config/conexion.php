<?php

function obtenerConexion(): PDO
{
    $entorno = getenv("APP_ENV") ?: "local";

    if ($entorno === "production") {

        $host = getenv("DB_HOST");
        $puerto = getenv("DB_PORT") ?: "4000";
        $dbname = getenv("DB_NAME") ?: "novamarket_tp9";
        $username = getenv("DB_USER");
        $password = getenv("DB_PASS");
        $certificado = getenv("DB_SSL_CA") ?: __DIR__ . "/../certs/ca.pem";

        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_SSL_CA => $certificado,
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
            PDO::ATTR_PERSISTENT => false
        ];

    } else {

        $host = "localhost";
        $puerto = "3306";
        $dbname = "novamarket_tp9";
        $username = "root";
        $password = "";

        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_PERSISTENT => false
        ];
    }

    return new PDO(
        "mysql:host=$host;port=$puerto;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $opciones
    );
}

// La aplicación web obtiene su conexión habitual.
// El servidor WebSocket crea conexiones independientes al procesar mensajes.

if (!defined("NOVAMARKET_WEBSOCKET")) {

    try {

        $conexion = obtenerConexion();

    } catch (PDOException $error) {

        if ((getenv("APP_ENV") ?: "local") === "production") {
            error_log(
                "Error de conexión a la base de datos: "
                . $error->getMessage()
            );

            die("No se pudo conectar con la base de datos.");
        }

        die("Error de conexión: " . $error->getMessage());
    }
}
