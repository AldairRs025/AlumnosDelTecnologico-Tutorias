<?php
include("../conexion.php");

$carrera_id = $_GET['carrera_id'];

$query = "SELECT id, nombre FROM grupos WHERE carrera_id = $carrera_id ORDER BY nombre";
$result = $conn->query($query);

$grupos = [];
while($row = $result->fetch_assoc()){
    $grupos[] = $row;
}

echo json_encode($grupos);
?>
