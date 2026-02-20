<?php
include '../conexion.php';

$carrera_id = $_GET['carrera_id'] ?? null;
$turno = $_GET['turno'] ?? null;

if ($carrera_id && $turno) {
    $stmt = $conn->prepare("SELECT id, nombre FROM grupos WHERE carrera_id = ? AND turno = ?");
    $stmt->bind_param("is", $carrera_id, $turno);
    $stmt->execute();
    $result = $stmt->get_result();

    $grupos = [];
    while ($row = $result->fetch_assoc()) {
        $grupos[] = $row;
    }

    echo json_encode($grupos);
}
?>
