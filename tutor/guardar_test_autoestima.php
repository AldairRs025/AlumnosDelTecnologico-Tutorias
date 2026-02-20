<?php
require_once("../conexion.php");
$grupo_id = $_POST['grupo_id'];

// Verificar que llega la matrícula
if (!isset($_POST['matricula']) || empty(trim($_POST['matricula']))) {
    die("⚠️ Error: No se recibió la matrícula del alumno.");
}

$matricula = trim($_POST['matricula']);

// ✅ Verificar si existe el alumno en la tabla alumnos
$sql_check_alumno = "SELECT matricula FROM alumnos WHERE matricula = ?";
$stmt_check = $conn->prepare($sql_check_alumno);
$stmt_check->bind_param("s", $matricula);
$stmt_check->execute();
$result_alumno = $stmt_check->get_result();

if ($result_alumno->num_rows == 0) {
    die("⚠️ Error: La matrícula <b>$matricula</b> no existe en la tabla de alumnos. 
         Primero debes registrar al alumno.");
}
$stmt_check->close();

// Capturar respuestas del test (p1..p10)
$respuestas = [];
for ($i = 1; $i <= 10; $i++) {
    $respuestas["p$i"] = $_POST["p$i"] ?? null;
}

// Verificar si ya existe un test guardado para este alumno
$sql_check = "SELECT matricula FROM test_autoestima WHERE matricula = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update
    $sql_update = "UPDATE test_autoestima 
                   SET p1=?, p2=?, p3=?, p4=?, p5=?, p6=?, p7=?, p8=?, p9=?, p10=? 
                   WHERE matricula=?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param(
        "sssssssssss",
        $respuestas['p1'],
        $respuestas['p2'],
        $respuestas['p3'],
        $respuestas['p4'],
        $respuestas['p5'],
        $respuestas['p6'],
        $respuestas['p7'],
        $respuestas['p8'],
        $respuestas['p9'],
        $respuestas['p10'],
        $matricula
    );
    $stmt_update->execute();
    $stmt_update->close();
} else {
    // Insert
    $sql_insert = "INSERT INTO test_autoestima (matricula, p1, p2, p3, p4, p5, p6, p7, p8, p9, p10) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param(
        "sssssssssss",
        $matricula,
        $respuestas['p1'],
        $respuestas['p2'],
        $respuestas['p3'],
        $respuestas['p4'],
        $respuestas['p5'],
        $respuestas['p6'],
        $respuestas['p7'],
        $respuestas['p8'],
        $respuestas['p9'],
        $respuestas['p10']
    );
    $stmt_insert->execute();
    $stmt_insert->close();
}
$stmt->close();

// ✅ Actualizar tabla formularios
$check = $conn->query("SELECT matricula FROM formularios WHERE matricula = '$matricula'");
if ($check->num_rows > 0) {
    $conn->query("UPDATE formularios SET test_autoestima = 1 WHERE matricula = '$matricula'");
} else {
    $conn->query("INSERT INTO formularios (matricula, test_autoestima) VALUES ('$matricula', 1)");
}

header("Location: formulario_alumno.php?matricula=$matricula&grupo_id=$grupo_id");
exit();
?>