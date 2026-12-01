
<?php

// Iniciar la sesión si todavía no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario haya iniciado sesión
function verificarSesion()
{
    if (!isset($_SESSION["usuario"])) {
        header("Location: login.php");
        exit;
    }
}

// Verificar que el usuario tenga uno de los roles permitidos
function verificarRol($rolesPermitidos)
{
    verificarSesion();

    $rol = $_SESSION["usuario"]["rol"];

    if (!in_array($rol, $rolesPermitidos, true)) {
        http_response_code(403);
        die("No tenés permisos para acceder a esta página.");
    }
}

?>
