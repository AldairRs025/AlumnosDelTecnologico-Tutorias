<?php
include '../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $carrera_id = $_POST['carrera_id'];
    $turno = $_POST['turno'];

    if (!empty($nombre) && !empty($carrera_id) && !empty($turno)  ) {
        $sql = "INSERT INTO grupos (nombre, carrera_id, turno) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sis", $nombre, $carrera_id, $turno);

        if ($stmt->execute()) {
            header("Location: panel.php?mensaje=grupo_agregado");
            exit();
        } else {
            echo "Error al agregar el grupo: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Todos los campos son obligatorios.";
    }

    $conn->close();
} else {
    header("Location: panel.php?mensaje=error");
    exit();
}
?>
