<?php
require_once("../conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_id'], $_POST['csrf_token'])) {
    
    // Validar token CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF detectado ❌");
    }

    $admin_id = intval($_POST['admin_id']);

    $sql = "DELETE FROM administradores WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);

    if ($stmt->execute()) {
        header("Location: panel.php?mensaje=admin_eliminado");
    } else {
        header("Location: panel.php?mensaje=admin_error_eliminar");
    }
    $stmt->close();
}
$conn->close();
?>
