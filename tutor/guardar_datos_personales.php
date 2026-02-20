<?php
require_once("../conexion.php");
$grupo_id = $_POST['grupo_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricula = $_POST['matricula'];
    $nombre = $_POST['nombre'];
    $estatura = $_POST['estatura'];
    $carrera = $_POST['carrera'];
    $peso = $_POST['peso'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $sexo = $_POST['sexo'];
    $edad = $_POST['edad'];
    $estado_civil = $_POST['estado_civil'];
    $trabaja = $_POST['trabaja'];
    $lugar_nacimiento = $_POST['lugar_nacimiento'];
    $domicilio_actual = $_POST['domicilio_actual'];
    $telefono = $_POST['telefono'];
    $cp = $_POST['cp'];
    $email = $_POST['email'];

    // Guardar o actualizar datos personales
    $sql = "INSERT INTO datos_personales 
        (matricula, nombre, estatura, carrera, peso, fecha_nacimiento, sexo, edad, estado_civil, trabaja, lugar_nacimiento, domicilio_actual, telefono, cp, email) 
        VALUES ('$matricula', '$nombre', '$estatura', '$carrera', '$peso', '$fecha_nacimiento', '$sexo', '$edad', '$estado_civil', '$trabaja', '$lugar_nacimiento', '$domicilio_actual', '$telefono', '$cp', '$email')
        ON DUPLICATE KEY UPDATE 
            nombre=VALUES(nombre),
            estatura=VALUES(estatura),
            carrera=VALUES(carrera),
            peso=VALUES(peso),
            fecha_nacimiento=VALUES(fecha_nacimiento),
            sexo=VALUES(sexo),
            edad=VALUES(edad),
            estado_civil=VALUES(estado_civil),
            trabaja=VALUES(trabaja),
            lugar_nacimiento=VALUES(lugar_nacimiento),
            domicilio_actual=VALUES(domicilio_actual),
            telefono=VALUES(telefono),
            cp=VALUES(cp),
            email=VALUES(email)";

    if ($conn->query($sql) === TRUE) {
        // Actualizar tabla formularios
        $check = $conn->query("SELECT matricula FROM formularios WHERE matricula = '$matricula'");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE formularios SET datos_personales = 1, updated_at = NOW() WHERE matricula = '$matricula'");
        } else {
            $conn->query("INSERT INTO formularios (matricula, datos_personales) VALUES ('$matricula', 1)");
        }

        header("Location: formulario_alumno.php?matricula=$matricula&grupo_id=$grupo_id");
        exit();

    } else {
        echo "Error: " . $conn->error;
    }
}
?>