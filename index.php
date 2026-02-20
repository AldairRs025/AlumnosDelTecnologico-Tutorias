<?php
session_start();
include 'conexion.php';

// Configuración de seguridad
$max_intentos = 5;       // Intentos permitidos
$tiempo_bloqueo = 300;   // 300 segundos = 5 minutos

// Inicializar variables de sesión si no existen
if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}
if (!isset($_SESSION['ultimo_intento'])) {
    $_SESSION['ultimo_intento'] = time();
}

$mensaje_error = "";
$inputs_bloqueados = false; // por defecto están habilitados

// Verificar si el usuario está bloqueado
$mensaje_error = "";
if ($_SESSION['intentos'] >= $max_intentos) {
    $tiempo_restante = $tiempo_bloqueo - (time() - $_SESSION['ultimo_intento']);
    if ($tiempo_restante > 0) {
        $minutos = ceil($tiempo_restante / 60);
        $mensaje_error = "Has superado el número máximo de intentos. Vuelve a intentar en $minutos minutos.";
        $inputs_bloqueados = true;
    } else {
        // Reiniciar intentos después del tiempo de bloqueo
        $_SESSION['intentos'] = 0;
        $inputs_bloqueados = false;
    }
}

if (isset($_POST['login'])) {
    $nombre = trim($_POST['nombre']);
    $contrasena = trim($_POST['contrasena']);

    // Función para verificar usuario en una tabla
    function verificar_usuario($conn, $tabla, $nombre, $contrasena)
    {
        $query = $conn->prepare("SELECT * FROM $tabla WHERE nombre = ?");
        $query->bind_param("s", $nombre);
        $query->execute();
        $resultado = $query->get_result();

        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            if (password_verify($contrasena, $usuario['contrasena']) || $contrasena === $usuario['contrasena']) {
                return $usuario;
            }
        }
        return false;
    }

    // Intentar en administradores
    $usuario = verificar_usuario($conn, 'administradores', $nombre, $contrasena);
    if (!$usuario) {
        // Intentar en tutores
        $usuario = verificar_usuario($conn, 'tutores', $nombre, $contrasena);
    }

    if ($usuario) {
        // Login correcto → reiniciamos intentos
        $_SESSION['intentos'] = 0;
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['id_rol'] = $usuario['id_rol'];

        if ($usuario['id_rol'] == 1) {
            header("Location: admin/panel.php");
            exit();
        } elseif ($usuario['id_rol'] == 2) {
            header("Location: tutor/panel.php");
            exit();
        }
    } else {
        // Login fallido → aumentar intentos
        $_SESSION['intentos']++;
        $_SESSION['ultimo_intento'] = time();
        header("Location: index.php?mensaje=Datos_invalidos");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tutorías - TESOEM</title>
    <link rel="icon" href="img/2023-04-20_16-10-48_TESOEM.png" type="img/2023-04-20_16-10-48_TESOEM.png" />
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="style4.css" rel="stylesheet" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .login-container {
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            margin: 2rem auto;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 1.5rem;
            color: #8a1538;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .login-button {
            width: 100%;
            padding: 0.75rem;
            background-color: #8a1538;
            border: none;
            color: white;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
        }

        .login-button:hover {
            background-color: #a11b45;
        }

        .subheader {
            background-color: #ffc4c4;
            text-align: center;
            padding: 10px;
            font-weight: bold;
        }
    </style>
    <style>
        .logos {
            margin: auto;
        }

        .logos2 {
            margin: auto;
            margin-bottom: 0;
            margin-top: -100px;
        }
    </style>
</head>

<body style="background:white;">
    <br />
    <div class="divider"></div>
    <div class="header">
        <div class="logos" id="logos">
            <img src="img/logos-inst.png" alt="Logos Institucionales">
        </div>
    </div>
    <div class="divider"></div>
    <div class="header-title" id="titulo" style="padding:10px;">Tecnológico de Estudios Superiores del Oriente del
        Logos Institucionales</div>
    <!-- <div class="subheader">Tutorías</div> -->
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if (!empty($mensaje_error)): ?>
            <div style="color:red; text-align:center; margin-bottom:10px;">
                <?php echo $mensaje_error; ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div id="error-message" class="error-message" style="display: none;">
                ¡El usuario o la contraseña es incorrecta!.
            </div>
            <style>
                .error-message {
                    background-color: #d32f2f;
                    color: white;
                    padding: 10px 20px;
                    margin-bottom: 20px;
                    border-radius: 8px;
                    text-align: center;
                    font-weight: bold;
                }
            </style>
            <script>
                const params = new URLSearchParams(window.location.search);
                if (params.get("mensaje") === "Datos_invalidos") {
                    document.getElementById("error-message").style.display = "block";
                    document.querySelector("input[name='nombre']").value = "";
                    document.querySelector("input[name='contrasena']").value = "";
                }

                if (params.get("mensaje") === "bloqueado") {
                    const tiempo = Math.ceil(params.get("tiempo") / 60);
                    const errorDiv = document.getElementById("error-message");
                    errorDiv.style.display = "block";
                    errorDiv.innerText = "Has superado el número máximo de intentos. Vuelve a intentar en " + tiempo + " minutos.";

                    // Opcional: también deshabilitar el formulario
                    document.querySelector("input[name='nombre']").disabled = true;
                    document.querySelector("input[name='contrasena']").disabled = true;
                    document.querySelector("button[type='submit']").disabled = true;
                }
            </script>

            <div class="form-group">
                <label for="matricula">Usuario</label>
                <input type="text" name="nombre" <?php echo $inputs_bloqueados ? 'disabled' : ''; ?> required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="contrasena" <?php echo $inputs_bloqueados ? 'disabled' : ''; ?> required>
            </div>
            <button class="login-button" type="submit" name="login" <?php echo $inputs_bloqueados ? 'disabled' : ''; ?>>Ingresar</button>
        </form>
    </div><br><br><br><br><br>

    <!-- Pie de página -->
    <footer style="margin-top:30px; text-align:center;">
        <div class="logos2" id="logos">
            <img src="img/pie.png" alt="Logos Institucionales" style="width: 70%; height: 100%;">
        </div>
    </footer>
</body>

</html>