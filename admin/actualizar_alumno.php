<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si todos los campos existen en POST
    if (
        isset($_POST['matricula']) &&
        isset($_POST['nombre']) &&
        isset($_POST['apellido_paterno']) &&
        isset($_POST['apellido_materno'])
    ) {
        // Limpiar entradas
        $matricula = trim($_POST['matricula']);
        $nombre = trim($_POST['nombre']);
        $apellido_paterno = trim($_POST['apellido_paterno']);
        $apellido_materno = trim($_POST['apellido_materno']);

        // Validar que no estén vacíos
        if ($matricula !== '' && $nombre !== '' && $apellido_paterno !== '' && $apellido_materno !== '') {
            // Preparar la consulta
            $stmt = $conn->prepare("
                UPDATE alumnos 
                SET nombre = ?, apellido_paterno = ?, apellido_materno = ?
                WHERE matricula = ?
            ");
            $stmt->bind_param("ssss", $nombre, $apellido_paterno, $apellido_materno, $matricula);

            if ($stmt->execute()) {
                // Redirigir con éxito
                header("Location: panel.php?mensaje=alumno_actualizado");
                exit;
            } else {
                echo "Error al actualizar el alumno: " . $conn->error;
            }

            $stmt->close();
        } else {
            echo "Todos los campos son obligatorios.";
        }
    } else {
        echo "Faltan datos en el formulario.";
    }
} else {
    echo "Método no permitido.";
}

$conn->close();
?>

