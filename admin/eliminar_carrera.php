<?php
include '../conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM carreras WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    try {
        if ($stmt->execute()) {
            header("Location: panel.php?mensaje=carrera_eliminada");
        } else {
            header("Location: panel.php?mensaje=carrera_error_eliminar");
        }
    } catch (mysqli_sql_exception $e) {
        // Error por clave foránea (registro relacionado)
        header("Location: panel.php?mensaje=carrera_error_dependencias");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: panel.php");
    exit();
}
?>
