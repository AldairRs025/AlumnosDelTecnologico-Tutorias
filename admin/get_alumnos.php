<?php
include("../conexion.php");

$carrera_id = $_GET['carrera_id'];
$grupo_id   = $_GET['grupo_id'];

$query = "SELECT matricula, nombre, apellido_paterno, apellido_materno 
          FROM alumnos 
          WHERE carrera_id = $carrera_id AND grupo_id = $grupo_id
          ORDER BY nombre, apellido_paterno, apellido_materno";

$result = $conn->query($query);

$alumnos = [];
while($row = $result->fetch_assoc()){
    $alumnos[] = $row;
}

echo json_encode($alumnos);
?>
