<?php
// session_start();
// include '../conexion.php';
// if ($_SESSION['rol'] !== 'admin') exit();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include '../conexion.php';
}
if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 1) exit();

$id = $_GET['id'] ?? null;
if ($id) {
    $conn->query("DELETE FROM tutor_grupo WHERE tutor_id = $id");
    $conn->query("DELETE FROM tutores WHERE id = $id");
}

header("Location: panel.php?mensaje=eliminado");
exit();
?>
