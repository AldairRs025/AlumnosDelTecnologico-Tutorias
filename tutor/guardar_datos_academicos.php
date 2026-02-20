<?php
include("../conexion.php"); // Ajusta si tu conexión es diferente

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricula = $_POST['matricula'];
    $grupo_id = $_POST['grupo_id'];

    // ======================
    // DATOS ACADÉMICOS NORMALES
    // ======================
    $primaria_nombre = $_POST['primaria_nombre'] ?? null;
    $primaria_ubicacion = $_POST['primaria_ubicacion'] ?? null;
    $secundaria_nombre = $_POST['secundaria_nombre'] ?? null;
    $secundaria_ubicacion = $_POST['secundaria_ubicacion'] ?? null;
    $bachillerato_nombre = $_POST['bachillerato_nombre'] ?? null;
    $bachillerato_ubicacion = $_POST['bachillerato_ubicacion'] ?? null;
    $superiores_nombre = $_POST['superiores_nombre'] ?? null;
    $superiores_ubicacion = $_POST['superiores_ubicacion'] ?? null;

    $sql = "INSERT INTO datos_academicos 
        (matricula, primaria_nombre, primaria_ubicacion, secundaria_nombre, secundaria_ubicacion, bachillerato_nombre, bachillerato_ubicacion, superiores_nombre, superiores_ubicacion) 
        VALUES ('$matricula','$primaria_nombre','$primaria_ubicacion','$secundaria_nombre','$secundaria_ubicacion','$bachillerato_nombre','$bachillerato_ubicacion','$superiores_nombre','$superiores_ubicacion')
        ON DUPLICATE KEY UPDATE
            primaria_nombre=VALUES(primaria_nombre),
            primaria_ubicacion=VALUES(primaria_ubicacion),
            secundaria_nombre=VALUES(secundaria_nombre),
            secundaria_ubicacion=VALUES(secundaria_ubicacion),
            bachillerato_nombre=VALUES(bachillerato_nombre),
            bachillerato_ubicacion=VALUES(bachillerato_ubicacion),
            superiores_nombre=VALUES(superiores_nombre),
            superiores_ubicacion=VALUES(superiores_ubicacion)";
    mysqli_query($conn, $sql);

    // ======================
    // DATOS COMPLEMENTARIOS
    // ======================
    $credito_cultural = $_POST['credito_cultural'] ?? "NO";
    $credito_cultural_cual = $_POST['credito_cultural_cual'] ?? "";
    $credito_deportivo = $_POST['credito_deportivo'] ?? "NO";
    $credito_deportivo_cual = $_POST['credito_deportivo_cual'] ?? "";
    $num_creditos = $_POST['num_creditos_complementarios'] ?? 0;
    $servicio_social = $_POST['servicio_social'] ?? "NO";
    $empresa_servicio = $_POST['empresa_servicio'] ?? "";
    $residencias = $_POST['residencias'] ?? "NO";
    $empresa_residencias = $_POST['empresa_residencias'] ?? "";
    $ingles_modulo = $_POST['ingles_modulo'] ?? "";

    // Eliminar registro previo de este alumno
    $del2 = "DELETE FROM datos_complementarios WHERE matricula='$matricula'";
    mysqli_query($conn, $del2);

    $sql2 = "INSERT INTO datos_complementarios
        (matricula, credito_cultural, credito_cultural_cual, credito_deportivo, credito_deportivo_cual, num_creditos, servicio_social, empresa_servicio, residencias, empresa_residencias, ingles_modulo)
        VALUES ('$matricula','$credito_cultural','$credito_cultural_cual','$credito_deportivo','$credito_deportivo_cual','$num_creditos','$servicio_social','$empresa_servicio','$residencias','$empresa_residencias','$ingles_modulo')";
    mysqli_query($conn, $sql2);

    // ======================
    // MATERIAS REPROBADAS
    // ======================
    if (isset($_POST['nombre_materia'])) {
        $nombres = $_POST['nombre_materia'];
        $semestres = $_POST['semestre_materia'];

        // Eliminar registros previos de este alumno
        $del = "DELETE FROM materias_reprobadas WHERE matricula='$matricula'";
        mysqli_query($conn, $del);

        for ($i = 0; $i < count($nombres); $i++) {
            $materia = mysqli_real_escape_string($conn, $nombres[$i]);
            $sem = mysqli_real_escape_string($conn, $semestres[$i]);

            if (!empty($materia)) {
                $sql3 = "INSERT INTO materias_reprobadas (matricula, materia, semestre)
                         VALUES ('$matricula','$materia','$sem')";
                mysqli_query($conn, $sql3);
            }
        }
    }

    // ======================
    // CONFIRMACIÓN
    // ======================
    header("Location: formulario_alumno.php?matricula=$matricula&grupo_id=$grupo_id");
    exit();
}
?>
