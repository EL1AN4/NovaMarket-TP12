
<?php

session_start();

require_once "config/conexion.php";

// Si ya inició sesión, dirigirlo al listado
if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $mensaje = "Completá todos los campos.";

    } else {

        $consulta = $conexion->prepare(
            "SELECT id, nombre, apellido, email, password, rol
            FROM usuarios
            WHERE email = :email AND activo = 1"
        );

        $consulta->execute([
            ":email" => $email
        ]);

        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario["password"])) {

            session_regenerate_id(true);

            $_SESSION["usuario"] = [
                "id" => $usuario["id"],
                "nombre" => $usuario["nombre"],
                "apellido" => $usuario["apellido"],
                "email" => $usuario["email"],
                "rol" => $usuario["rol"]
            ];

            header("Location: index.php");
            exit;

        } else {

            $mensaje = "Correo electrónico o contraseña incorrectos.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | NovaMarket</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">

    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

        <div class="card border-0 shadow-sm w-100" style="max-width: 430px;">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <h1 class="fw-bold mb-2">NovaMarket</h1>

                    <p class="text-secondary mb-0">
                        Ingresá a tu cuenta para continuar
                    </p>

                </div>

                <?php if ($mensaje !== ""): ?>

                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="login.php">

                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            maxlength="120"
                            autocomplete="username"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Iniciar sesión
                    </button>

                </form>

            </div>

        </div>

    </main>

</body>

</html>
