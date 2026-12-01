
<?php

require_once "config/seguridad.php";
verificarRol(["administrador"]);

require_once "config/conexion.php";

$mensaje = "";
$tipoMensaje = "";

if (empty($_SESSION["token_usuarios"])) {
    $_SESSION["token_usuarios"] = bin2hex(random_bytes(32));
}

// Registrar un nuevo empleado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["token"] ?? "";

    if (!hash_equals($_SESSION["token_usuarios"], $token)) {

        $mensaje = "La solicitud no es válida. Actualizá la página.";
        $tipoMensaje = "danger";

    } else {

        $nombre = trim($_POST["nombre"] ?? "");
        $apellido = trim($_POST["apellido"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($nombre === "" || $apellido === "") {

            $mensaje = "Completá el nombre y el apellido.";
            $tipoMensaje = "danger";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $mensaje = "Ingresá un correo electrónico válido.";
            $tipoMensaje = "danger";

        } elseif (strlen($password) < 10) {

            $mensaje = "La contraseña debe tener al menos 10 caracteres.";
            $tipoMensaje = "danger";

        } else {

            try {

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $consulta = $conexion->prepare(
                    "INSERT INTO usuarios
                    (nombre, apellido, email, password, rol)
                    VALUES (:nombre, :apellido, :email, :password, 'empleado')"
                );

                $consulta->execute([
                    ":nombre" => $nombre,
                    ":apellido" => $apellido,
                    ":email" => $email,
                    ":password" => $passwordHash
                ]);

                $mensaje = "Empleado registrado correctamente.";
                $tipoMensaje = "success";

            } catch (PDOException $error) {

                if ($error->getCode() === "23000") {
                    $mensaje = "Ese correo electrónico ya está registrado.";
                } else {
                    $mensaje = "No se pudo registrar el empleado.";
                }

                $tipoMensaje = "danger";
            }
        }
    }
}

// Consultar los usuarios registrados
$consulta = $conexion->query(
    "SELECT id, nombre, apellido, email, rol, activo, fecha_creacion
    FROM usuarios
    ORDER BY id DESC"
);

$usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Usuarios | NovaMarket</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include "includes/sidebar.php"; ?>

    <main class="main-content">

        <?php include "includes/header.php"; ?>

        <div class="form-page-header">
            <div>
                <h1 class="fw-bold mb-1">Gestión de usuarios</h1>

                <p class="text-secondary mb-0">
                    Administrá las cuentas y los accesos al sistema.
                </p>
            </div>
        </div>

        <div class="users-page-content">

            <?php if ($mensaje !== ""): ?>

                <div
                    class="alert alert-<?= htmlspecialchars($tipoMensaje, ENT_QUOTES, "UTF-8") ?> alert-dismissible fade show"
                    role="alert"
                >
                    <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Cerrar"
                    ></button>
                </div>

            <?php endif; ?>

            <!-- Formulario de registro -->
            <section class="dashboard-card users-form-card mb-4">

                <div class="users-card-heading">

                    <div class="form-heading-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Registrar empleado</h5>

                        <p class="text-secondary mb-0">
                            Creá una nueva cuenta para acceder a NovaMarket.
                        </p>
                    </div>

                </div>

                <form method="POST" action="usuarios.php">

                    <input
                        type="hidden"
                        name="token"
                        value="<?= htmlspecialchars($_SESSION["token_usuarios"], ENT_QUOTES, "UTF-8") ?>"
                    >

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">
                                Nombre
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                maxlength="80"
                                autocomplete="given-name"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label">
                                Apellido
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="apellido"
                                name="apellido"
                                maxlength="80"
                                autocomplete="family-name"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                maxlength="120"
                                autocomplete="email"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                minlength="10"
                                autocomplete="new-password"
                                required
                            >

                            <div class="form-text">
                                La contraseña debe tener al menos 10 caracteres.
                            </div>
                        </div>

                    </div>

                    <div class="form-actions pt-3 mt-2">

                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-person-plus me-2"></i>
                            Registrar empleado
                        </button>

                    </div>

                </form>

            </section>

            <!-- Tabla de usuarios -->
            <section class="dashboard-card users-table-card">

                <div class="users-card-heading">

                    <div class="form-heading-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Usuarios registrados</h5>

                        <p class="text-secondary mb-0">
                            Cuentas existentes y estado de acceso.
                        </p>
                    </div>

                    <span class="users-count">
                        <?= count($usuarios) ?>
                        <?= count($usuarios) === 1 ? "usuario" : "usuarios" ?>
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table users-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($usuarios) > 0): ?>

                                <?php foreach ($usuarios as $usuario): ?>

                                    <tr>

                                        <td>
                                            <div class="user-name-cell">

                                                <div class="user-avatar">
                                                    <?= htmlspecialchars(
                                                        strtoupper(substr($usuario["nombre"], 0, 1)),
                                                        ENT_QUOTES,
                                                        "UTF-8"
                                                    ) ?>
                                                </div>

                                                <span>
                                                    <?= htmlspecialchars(
                                                        $usuario["nombre"] . " " . $usuario["apellido"],
                                                        ENT_QUOTES,
                                                        "UTF-8"
                                                    ) ?>
                                                </span>

                                            </div>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                $usuario["email"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            ) ?>
                                        </td>

                                        <td>

                                            <?php if ($usuario["rol"] === "administrador"): ?>

                                                <span class="user-role admin-role">
                                                    <i class="bi bi-shield-check"></i>
                                                    Administrador
                                                </span>

                                            <?php else: ?>

                                                <span class="user-role employee-role">
                                                    <i class="bi bi-person"></i>
                                                    Empleado
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>

                                            <?php if ($usuario["activo"]): ?>

                                                <span class="user-status active-status">
                                                    <span></span>
                                                    Activo
                                                </span>

                                            <?php else: ?>

                                                <span class="user-status inactive-status">
                                                    <span></span>
                                                    Inactivo
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const menuToggle = document.getElementById("menuToggle");
        const sidebar = document.getElementById("sidebar");

        if (menuToggle && sidebar) {
            menuToggle.addEventListener("click", () => {
                sidebar.classList.toggle("active");
            });
        }
    </script>

</body>

</html>
