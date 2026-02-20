<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include '../conexion.php';
}
if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 1) exit();

$tutor_id = $_POST['tutor_id'] ?? null;
$grupos = $_POST['grupos'] ?? [];

if (!$tutor_id) {
    header("Location: panel.php?msg=error_id");
    exit();
}

// Eliminar anteriores
$conn->query("DELETE FROM tutor_grupo WHERE tutor_id = $tutor_id");

// Insertar nuevos si están disponibles
$stmt = $conn->prepare("INSERT INTO tutor_grupo (tutor_id, grupo_id) VALUES (?, ?)");

foreach ($grupos as $grupo_id) {
    $check = $conn->prepare("SELECT COUNT(*) as total FROM tutor_grupo WHERE grupo_id = ? AND tutor_id != ?");
    $check->bind_param("ii", $grupo_id, $tutor_id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();
    $check->close();

    if ($res['total'] == 0) {
        $stmt->bind_param("ii", $tutor_id, $grupo_id);
        $stmt->execute();
    }
}
$stmt->close();

header("Location: panel.php?mensaje=grupos_asignados");
exit();
