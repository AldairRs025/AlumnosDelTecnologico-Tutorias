<?php
include '../conexion.php'; // Ajusta la ruta según tu estructura

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['matricula'])) {
        $matricula = $_POST['matricula'];

        // Preparamos la eliminación
        $stmt = $conn->prepare("DELETE FROM alumnos WHERE matricula = ?");
        $stmt->bind_param("s", $matricula);

        if ($stmt->execute()) {
            header("Location: panel.php?mensaje=alumno_eliminado");
            exit();
        } else {
            echo "Error al eliminar el alumno: " . $conn->error;
        }
    } else {
        echo "No se proporcionó la matrícula del alumno.";
    }
} else {
    echo "Método no permitido.";
}
?>
