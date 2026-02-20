<?php
include '../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);

    if (!empty($nombre)) {
        $sql = "INSERT INTO carreras (nombre) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nombre);

        if ($stmt->execute()) {
            header("Location: panel.php?mensaje=carrera_agregada");
            exit();
        } else {
            echo "Error al agregar la carrera: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "El nombre de la carrera no puede estar vacío.";
    }

    $conn->close();
} else {
    header("Location: panel.php");
    exit();
}
?>
