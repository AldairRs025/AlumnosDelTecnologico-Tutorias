<?php
include '../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];

    $sql = "UPDATE carreras SET nombre=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nombre, $id);

    if ($stmt->execute()) {
        header("Location: panel.php?mensaje=carrera_actualizada");
        exit();
    } else {
        echo "Error al actualizar la carrera: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: panel.php");
    exit();
}
?>
