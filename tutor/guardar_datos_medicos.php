<?php
require_once("../conexion.php");
$grupo_id = $_POST['grupo_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricula = $_POST['matricula'] ?? null;
    $prescripcion = $_POST['prescripcion'] ?? '';
    $deficiencia = $_POST['deficiencia'] ?? '';
    $observaciones_higiene = $_POST['observaciones_higiene'] ?? '';

    if (!$matricula) {
        die("⚠️ Error: No se recibió matrícula.");
    }

    // Indicadores psicofisiológicos
    $campos = [
        'manos_pies_hinchados',
        'dolores_vientre',
        'dolores_cabeza_vomitos',
        'perdida_equilibrio',
        'fatiga_agotamiento',
        'perdida_vista_oido',
        'dificultades_dormir',
        'pesadillas_nocturnas',
        'incontinencia',
        'tartamudeos',
        'miedos_intensos'
    ];

    $valores = [];
    foreach ($campos as $campo) {
        $valores[$campo] = $_POST[$campo] ?? 'NUNCA';
    }

    // Insertar o actualizar datos médicos
    $sql = "INSERT INTO datos_medicos 
        (matricula, prescripcion, deficiencia, observaciones_higiene, 
        manos_pies_hinchados, dolores_vientre, dolores_cabeza_vomitos, 
        perdida_equilibrio, fatiga_agotamiento, perdida_vista_oido, 
        dificultades_dormir, pesadillas_nocturnas, incontinencia, 
        tartamudeos, miedos_intensos) 
        VALUES (
            '$matricula', '$prescripcion', '$deficiencia', '$observaciones_higiene',
            '{$valores['manos_pies_hinchados']}', '{$valores['dolores_vientre']}', '{$valores['dolores_cabeza_vomitos']}',
            '{$valores['perdida_equilibrio']}', '{$valores['fatiga_agotamiento']}', '{$valores['perdida_vista_oido']}',
            '{$valores['dificultades_dormir']}', '{$valores['pesadillas_nocturnas']}', '{$valores['incontinencia']}',
            '{$valores['tartamudeos']}', '{$valores['miedos_intensos']}'
        )
        ON DUPLICATE KEY UPDATE 
            prescripcion=VALUES(prescripcion),
            deficiencia=VALUES(deficiencia),
            observaciones_higiene=VALUES(observaciones_higiene),
            manos_pies_hinchados=VALUES(manos_pies_hinchados),
            dolores_vientre=VALUES(dolores_vientre),
            dolores_cabeza_vomitos=VALUES(dolores_cabeza_vomitos),
            perdida_equilibrio=VALUES(perdida_equilibrio),
            fatiga_agotamiento=VALUES(fatiga_agotamiento),
            perdida_vista_oido=VALUES(perdida_vista_oido),
            dificultades_dormir=VALUES(dificultades_dormir),
            pesadillas_nocturnas=VALUES(pesadillas_nocturnas),
            incontinencia=VALUES(incontinencia),
            tartamudeos=VALUES(tartamudeos),
            miedos_intensos=VALUES(miedos_intensos)";

    if ($conn->query($sql) === TRUE) {
        // Actualizar tabla formularios
        $check = $conn->query("SELECT matricula FROM formularios WHERE matricula = '$matricula'");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE formularios SET datos_medicos = 1, updated_at = NOW() WHERE matricula = '$matricula'");
        } else {
            $conn->query("INSERT INTO formularios (matricula, datos_medicos) VALUES ('$matricula', 1)");
        }

        header("Location: formulario_alumno.php?matricula=$matricula&grupo_id=$grupo_id");
        exit();
    } else {
        echo "❌ Error al guardar: " . $conn->error;
    }
}
?>
