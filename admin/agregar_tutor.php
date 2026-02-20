<?php
// agregar_tutor_final.php
// Versión corregida: evita "Undefined array key", usa la variable de conexión correcta y muestra la contraseña en un popup.
// Coloca este archivo en la carpeta admin/ y asegúrate de que ../conexion.php existe y define $conn (o $mysqli).

require_once __DIR__ . '/../conexion.php'; // ruta relativa desde admin/

/* Normalizar la variable de conexión que use tu conexion.php */
if (!isset($conn)) {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $conn = $mysqli;
    } elseif (isset($db) && $db instanceof mysqli) {
        $conn = $db;
    }
}

/* Si no hay conexión definida, mostrar error claro */
if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo "<h2>Error de configuración</h2>";
    echo "<p>No se detectó una conexión válida a la base de datos. Asegúrate de que <code>../conexion.php</code> define <code>\$conn</code> (mysqli).</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tomar valores de POST con fallback para evitar "Undefined array key"
    $nombre = trim($_POST['nombre'] ?? '');
    $ap_paterno = trim($_POST['ap_paterno'] ?? $_POST['apellido_paterno'] ?? '');
    $ap_materno = trim($_POST['ap_materno'] ?? $_POST['apellido_materno'] ?? '');
    $turno = trim($_POST['turno'] ?? '');
    $correo_institucional = trim($_POST['correo_institucional'] ?? '');
    $correo_personal = trim($_POST['correo_personal'] ?? '');
    $num_telefonico = trim($_POST['num_telefonico'] ?? $_POST['telefono'] ?? '');
    $jefe_inmediato = trim($_POST['jefe_inmediato'] ?? $_POST['jefe'] ?? '');

    // Carreras puede venir como array (carreras[]) o vacío
    $carreras = [];
    if (isset($_POST['carreras'])) {
        if (is_array($_POST['carreras'])) {
            $carreras = $_POST['carreras'];
        } else {
            // si vino como cadena, intentar convertir
            $carreras = explode(',', $_POST['carreras']);
        }
    }

    // Validaciones básicas
    if ($nombre === '' || $ap_paterno === '' || $correo_institucional === '') {
        echo "<p style='color:red;'>Faltan campos obligatorios: nombre, apellido paterno o correo institucional.</p>";
        exit;
    }

    // Generar contraseña aleatoria (8 caracteres)
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password_plain = '';
    for ($i = 0; $i < 8; $i++) {
        $password_plain .= $chars[random_int(0, strlen($chars) - 1)];
    }
    $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

    // Preparar SQL (usar columnas reales de tu tabla tutores)
    $sql = "INSERT INTO tutores (nombre, ap_paterno, ap_materno, turno, correo_institucional, correo_personal, num_telefonico, jefe_inmediato, contrasena, id_rol)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 2)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "Error preparando la consulta: " . htmlspecialchars($conn->error);
        exit;
    }

    $stmt->bind_param("sssssssss", $nombre, $ap_paterno, $ap_materno, $turno, $correo_institucional, $correo_personal, $num_telefonico, $jefe_inmediato, $password_hash);

    if (!$stmt->execute()) {
        echo "Error al insertar tutor: " . htmlspecialchars($stmt->error);
        $stmt->close();
        exit;
    }

    $tutor_id = $stmt->insert_id;
    $stmt->close();

    // Insertar en tutor_carreras (si hay carreras seleccionadas)
    if (!empty($carreras)) {
        $stmt2 = $conn->prepare("INSERT INTO tutor_carreras (tutor_id, carrera_id) VALUES (?, ?)");
        if ($stmt2) {
            foreach ($carreras as $c) {
                $cid = intval($c);
                $stmt2->bind_param("ii", $tutor_id, $cid);
                $stmt2->execute();
            }
            $stmt2->close();
        } else {
            // no debe romper el flujo; solo mostrar aviso
            error_log("No se pudo preparar tutor_carreras: " . $conn->error);
        }
    }

    // Mostrar popup con la contraseña y redirigir al panel
    $pw_js = addslashes($password_plain);
    echo "<script>alert('Tutor agregado correctamente.\\nContraseña generada: {$pw_js}'); window.location.href='panel.php';</script>";
    exit;
}
?>

<!-- Formulario simple (si ya tienes uno en panel.php puedes integrarlo ahí) -->
<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required><br>
    <input type="text" name="ap_paterno" placeholder="Apellido Paterno" required><br>
    <input type="text" name="ap_materno" placeholder="Apellido Materno"><br>
    <select name="carreras[]" multiple style="min-height:100px;">
        <?php
        $r = $conn->query("SELECT id, nombre FROM carreras ORDER BY nombre");
        while ($row = $r->fetch_assoc()) {
            echo '<option value="'.htmlspecialchars($row['id']).'">'.htmlspecialchars($row['nombre']).'</option>';
        }
        ?>
    </select><br>
    <select name="turno">
        <option value="Matutino">Matutino</option>
        <option value="Vespertino">Vespertino</option>
    </select><br>
    <input type="email" name="correo_institucional" placeholder="Correo Institucional" required><br>
    <input type="email" name="correo_personal" placeholder="Correo Personal"><br>
    <input type="text" name="num_telefonico" placeholder="Teléfono"><br>
    <input type="text" name="jefe_inmediato" placeholder="Jefe Inmediato"><br>
    <button type="submit">Guardar</button>
</form>
