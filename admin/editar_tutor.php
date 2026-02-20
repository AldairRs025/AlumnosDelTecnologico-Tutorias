<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- MODO GUARDAR CAMBIOS ---
    $id = intval($_POST['id']);
    $nombre = $_POST['nombre'] ?? '';
    $ap_paterno = $_POST['ap_paterno'] ?? '';
    $ap_materno = $_POST['ap_materno'] ?? '';
    $turno = $_POST['turno'] ?? '';
    $correo_institucional = $_POST['correo_institucional'] ?? '';
    $correo_personal = $_POST['correo_personal'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $jefe = $_POST['jefe'] ?? '';
    }

    $carreras = isset($_POST['carrera_id']) ? $_POST['carrera_id'] : [];

    $contrasena = $_POST['contrasena'] ?? '';

    // Encriptar contraseña si no está vacía
    if (!empty($contrasena)) {
        $contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

    // Actualizar datos básicos
    $conn->query("UPDATE tutores SET 
        nombre='$nombre',
        ap_paterno='$ap_paterno',
        ap_materno='$ap_materno',
        turno='$turno',
        correo_institucional='$correo_institucional',
        correo_personal='$correo_personal',
        num_telefonico='$telefono',
        jefe_inmediato='$jefe',
        contrasena='$contrasena'
        WHERE id=$id
    ");

    // Actualizar carreras
    $conn->query("DELETE FROM tutor_carreras WHERE tutor_id=$id");
    if (!empty($carreras) && is_array($carreras)) {
        foreach ($carreras as $carrera_id) {
            $conn->query("INSERT INTO tutor_carreras (tutor_id, carrera_id) VALUES ($id, $carrera_id)");
        }
    }

    header("Location: panel.php?mensaje=actualizado");
    exit();
} else {
    // --- MODO MOSTRAR FORMULARIO ---
    if (!isset($_GET['id'])) {
        die("ID de tutor no especificado.");
    }
    $id = intval($_GET['id']);

    // Obtener datos del tutor
    $tutor_res = $conn->query("SELECT * FROM tutores WHERE id=$id LIMIT 1");
    if ($tutor_res->num_rows === 0) {
        die("Tutor no encontrado.");
    }
    $tutor = $tutor_res->fetch_assoc();

    // Obtener todas las carreras
    $carreras_res = $conn->query("SELECT * FROM carreras");

    // Obtener carreras asignadas al tutor
    $asignadas_res = $conn->query("SELECT carrera_id FROM tutor_carreras WHERE tutor_id=$id");
    $carreras_asignadas = [];
    while ($row = $asignadas_res->fetch_assoc()) {
        $carreras_asignadas[] = $row['carrera_id'] ?? '';
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Editar Tutor</title>
    </head>

    <body>
        <h2>Editar Tutor</h2>
        <form method="POST" action="editar_tutor.php">
            <input type="hidden" name="id" value="<?php echo $tutor['id']; ?>">

            Nombre: <input type="text" name="nombre" value="<?php echo $tutor['nombre']; ?>"><br>
            Apellido Paterno: <input type="text" name="ap_paterno" value="<?php echo $tutor['ap_paterno']; ?>"><br>
            Apellido Materno: <input type="text" name="ap_materno" value="<?php echo $tutor['ap_materno']; ?>"><br>
            Turno: <input type="text" name="turno" value="<?php echo $tutor['turno']; ?>"><br>
            Correo Institucional: <input type="email" name="correo_institucional"
                value="<?php echo $tutor['correo_institucional']; ?>"><br>
            Correo Personal: <input type="email" name="correo_personal"
                value="<?php echo $tutor['correo_personal']; ?>"><br>
            Teléfono: <input type="text" name="telefono" value="<?php echo $tutor['num_telefonico']; ?>"><br>
            Jefe: <input type="text" name="jefe" value="<?php echo $tutor['jefe_inmediato']; ?>"><br>

            Carreras: <br>
            <select name="carrera_id[]" multiple size="5">
                <?php while ($car = $carreras_res->fetch_assoc()) { ?>
                    <option value="<?php echo $car['id']; ?>" <?php echo in_array($car['id'], $carreras_asignadas) ? 'selected' : ''; ?>>
                        <?php echo $car['nombre']; ?>
                    </option>
                <?php } ?>
            </select><br>

            Contraseña: <input type="password" name="contrasena" value="<?php echo $tutor['contrasena']; ?>"><br><br>
            <input type="submit" value="Guardar Cambios">
        </form>
    </body>

    </html>
<?php } ?>