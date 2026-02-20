<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricula = trim($_POST['matricula']);
    $nombre = trim($_POST['nombre']);
    $apellido_paterno = trim($_POST['apellido_paterno']);
    $apellido_materno = trim($_POST['apellido_materno']);
    $carrera_id = $_POST['carrera_id'];
    $turno = $_POST['turno'];
    $grupo_id = $_POST['grupo_id'];

    // Verificar si la matrícula ya existe
    $stmt_check = $conn->prepare("SELECT matricula FROM alumnos WHERE matricula = ?");
    $stmt_check->bind_param("s", $matricula);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        // Redirigir con mensaje de error
        header("Location: panel.php?mensaje=alumno_no_agregado");
        exit;
    }
    $stmt_check->close();

    // Insertar alumno
    $stmt = $conn->prepare("INSERT INTO alumnos (matricula, nombre, apellido_paterno, apellido_materno, carrera_id, turno, grupo_id) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssisi", $matricula, $nombre, $apellido_paterno, $apellido_materno, $carrera_id, $turno, $grupo_id);

    if ($stmt->execute()) {
        // Insertar también en formularios
        $conn->query("INSERT INTO formularios (matricula, datos_personales, datos_familiares, datos_academicos, datos_medicos, caracteristicas_personales, test_autoestima) 
                      VALUES ('$matricula', 0, 0, 0, 0, 0, 0)");

        
        header("Location: panel.php?mensaje=alumno_agregado");
        exit;
    } else {
        header("Location: panel.php?mensaje=alumno_no_agregado");
        exit;
    }
}
?>
