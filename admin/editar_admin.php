<?php
require_once("../conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_id'], $_POST['csrf_token'])) {
    
    // Validar token CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF detectado ❌");
    }

    $admin_id = intval($_POST['admin_id']);
    $nombre = trim($_POST['nombre']);
    $rol = intval($_POST['id_rol']);
    $contrasena = trim($_POST['contrasena']);

    if (!empty($contrasena)) {
        // Hashear nueva contraseña
        $hash = password_hash($contrasena, PASSWORD_BCRYPT);
        $sql = "UPDATE administradores SET nombre = ?, contrasena = ?, id_rol = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssii", $nombre, $hash, $rol, $admin_id);
    } else {
        // No actualizar contraseña
        $sql = "UPDATE administradores SET nombre = ?, id_rol = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $nombre, $rol, $admin_id);
    }

    if ($stmt->execute()) {
        header("Location: panel.php?mensaje=admin_actualizado");
    } else {
        header("Location: panel.php?mensaje=admin_error_actualizar");
    }
    $stmt->close();
}
$conn->close();
?>