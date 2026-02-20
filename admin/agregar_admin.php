<?php
require_once "../conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $contrasena = trim($_POST['contrasena']);
    $id_rol = intval($_POST['id_rol']);

    // Encriptar la contraseña
    $hash = password_hash($contrasena, PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO administradores (nombre, contrasena, id_rol) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nombre, $hash, $id_rol);

    if ($stmt->execute()) {
        header("Location: panel.php?mensaje=admin_agregado");
        exit();
    } else {
        header("Location: panel.php?mensaje=admin_no_agregado");
    }
}
?>
