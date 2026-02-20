<?php
session_start();
require_once("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tutor_id = $_SESSION['id'];
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar_password'];

    // Validar coincidencia
    if ($password !== $confirmar) {
        echo "<script>alert('Las contraseñas no coinciden ❌'); window.location.href='panel.php';</script>";
        exit;
    }

    // Validar seguridad de la contraseña
    $regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.,;:#\-_]).{8,}$/";
    if (!preg_match($regex, $password)) {
        echo "<script>alert('La contraseña debe tener mínimo 8 caracteres, incluir mayúsculas, minúsculas, números y un carácter especial ❌'); window.location.href='panel.php';</script>";
        exit;
    }

    // Hashear contraseña
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $sql = "UPDATE tutores SET contrasena = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $hash, $tutor_id);

    if ($stmt->execute()) {
        header("Location: panel.php?mensaje=exito_actualizar");
    } else {
        header("Location: panel.php?mensaje=error_actualizar");
    }

    $stmt->close();
    $conn->close();
}
?>