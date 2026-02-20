<?php
include '../conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM grupos WHERE id = ?");
    $stmt->bind_param("i", $id);

    try {
        if ($stmt->execute()) {
            header("Location: panel.php?mensaje=grupo_eliminado");
        } else {
            header("Location: panel.php?mensaje=error_eliminar_grupo");
        }
    } catch (mysqli_sql_exception $e) {
        // Error por clave foránea (grupo tiene tutores asignados)
        header("Location: panel.php?mensaje=error_dependencias_grupo");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: panel.php");
    exit();
}
?>
