<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir datos del formulario
    $alumno_id     = $_POST['alumno_id'] ?? null;
    $nueva_carrera = $_POST['nueva_carrera'] ?? null;
    $turno         = $_POST['turno'] ?? null;
    $nuevo_grupo   = $_POST['nuevo_grupo'] ?? null;

    // Validar que no haya campos vacíos
    if (!$alumno_id || !$nueva_carrera || !$turno || !$nuevo_grupo) {
        die("Faltan datos para realizar la actualización.");
    }

    // Consulta para actualizar el alumno
    $stmt = $conn->prepare("UPDATE alumnos 
                            SET carrera_id = ?, grupo_id = ?, turno = ? 
                            WHERE matricula = ?");
    $stmt->bind_param("iiss", $nueva_carrera, $nuevo_grupo, $turno, $alumno_id);

    if ($stmt->execute()) {
        header("Location: panel.php?mensaje=cambio_carrera");
        exit;
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}
?>
