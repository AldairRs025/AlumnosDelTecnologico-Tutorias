
<?php
// session_start();
// include '../conexion.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include '../conexion.php';
}

if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 2) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricula = $_POST['matricula'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $grupo_id = $_POST['grupo_id'];
    $turno = $_POST['turno'];
    $carrera_id = $_POST['carrera_id'];

    // Verificar si ya existe la matrícula
    $check = $conn->prepare("SELECT * FROM alumnos WHERE matricula = ?");
    $check->bind_param("s", $matricula);
    $check->execute();
    $resultado = $check->get_result();

    if ($resultado->num_rows > 0) {
        $_SESSION['formulario_lleno'] = "⚠️ Ya existe un alumno con esa matrícula.";
        header("Location: consultar_alumnos.php?grupo_id=" . $grupo_id);
        exit();
    }

    // Insertar nuevo alumno
    $stmt = $conn->prepare("INSERT INTO alumnos (matricula, nombre, apellido_paterno, apellido_materno, grupo_id, turno, carrera_id)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssisi", $matricula, $nombre, $apellido_paterno, $apellido_materno, $grupo_id, $turno, $carrera_id);

    if ($stmt->execute()) {
        $_SESSION['formulario_lleno'] = "✅ Alumno agregado correctamente.";
        header("Location: consultar_alumnos.php?grupo_id=" . $grupo_id);
        exit();
    } else {
        echo "Error al guardar el alumno: " . $stmt->error;
    }
}
?>
