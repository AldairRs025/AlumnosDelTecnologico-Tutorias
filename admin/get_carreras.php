<?php
include("../conexion.php"); // asegúrate de tener tu conexión

$query = "SELECT id, nombre FROM carreras ORDER BY nombre";
$result = $conn->query($query);

$carreras = [];
while($row = $result->fetch_assoc()){
    $carreras[] = $row;
}

echo json_encode($carreras);
?>
