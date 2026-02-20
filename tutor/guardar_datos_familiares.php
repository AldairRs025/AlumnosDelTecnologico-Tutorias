<?php
require_once("../conexion.php");
$grupo_id = $_POST['grupo_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricula = $_POST['matricula'];
    $vivienda = $_POST['vivienda'];
    $tipo = $_POST['tipo'];
    $tipo_otro = $_POST['tipo_otro'];
    $num_personas = $_POST['num_personas'];
    $parentesco = $_POST['parentesco'];
    $nombre_padre = $_POST['nombre_padre'];
    $edad_padre = $_POST['edad_padre'];
    $trabaja_padre = $_POST['trabaja_padre'];
    $profesion_padre = $_POST['profesion_padre'];
    $tipo_trabajo_padre = $_POST['tipo_trabajo_padre'];
    $domicilio_padre = $_POST['domicilio_padre'];
    $telefono_padre = $_POST['telefono_padre'];
    $nombre_madre = $_POST['nombre_madre'];
    $profesion_madre = $_POST['profesion_madre'];
    $tipo_trabajo_madre = $_POST['tipo_trabajo_madre'];
    $domicilio_madre = $_POST['domicilio_madre'];
    $telefono_madre = $_POST['telefono_madre'];
    $ingresos_familia = $_POST['ingresos_familia'];
    $ingresos_propios = $_POST['ingresos_propios'];
    $relacion_familia = $_POST['relacion_familia'];
    $dificultades_familia = $_POST['dificultades_familia'];
    $tipo_dificultades = $_POST['tipo_dificultades'];
    $actitud_familia = $_POST['actitud_familia'];
    $relacion_padre = $_POST['relacion_padre'];
    $actitud_padre = $_POST['actitud_padre'];
    $relacion_madre = $_POST['relacion_madre'];
    $actitud_madre = $_POST['actitud_madre'];
    $ligado_afectivamente = $_POST['ligado_afectivamente'];
    $porque_ligado = $_POST['porque_ligado'];
    $quien_educacion = $_POST['quien_educacion'];
    $quien_influye_carrera = $_POST['quien_influye_carrera'];
    $otros_datos_familiares = $_POST['otros_datos_familiares'];

    // Insertar o actualizar datos familiares
    $sql = "INSERT INTO datos_familiares 
        (matricula, vivienda, tipo, tipo_otro, num_personas, parentesco, nombre_padre, edad_padre, trabaja_padre, profesion_padre, tipo_trabajo_padre, domicilio_padre, telefono_padre, nombre_madre, profesion_madre, tipo_trabajo_madre, domicilio_madre, telefono_madre, ingresos_familia, ingresos_propios, relacion_familia, dificultades_familia, tipo_dificultades, actitud_familia, relacion_padre, actitud_padre, relacion_madre, actitud_madre, ligado_afectivamente, porque_ligado, quien_educacion, quien_influye_carrera, otros_datos_familiares) 
        VALUES ('$matricula', '$vivienda', '$tipo', '$tipo_otro', '$num_personas', '$parentesco', '$nombre_padre', '$edad_padre', '$trabaja_padre', '$profesion_padre', '$tipo_trabajo_padre', '$domicilio_padre', '$telefono_padre', '$nombre_madre', '$profesion_madre', '$tipo_trabajo_madre', '$domicilio_madre', '$telefono_madre', '$ingresos_familia', '$ingresos_propios', '$relacion_familia', '$dificultades_familia', '$tipo_dificultades', '$actitud_familia', '$relacion_padre', '$actitud_padre', '$relacion_madre', '$actitud_madre', '$ligado_afectivamente', '$porque_ligado', '$quien_educacion', '$quien_influye_carrera', '$otros_datos_familiares') 
        ON DUPLICATE KEY UPDATE 
            vivienda=VALUES(vivienda),
            tipo=VALUES(tipo),
            tipo_otro=VALUES(tipo_otro),
            num_personas=VALUES(num_personas),
            parentesco=VALUES(parentesco),
            nombre_padre=VALUES(nombre_padre),
            edad_padre=VALUES(edad_padre),
            trabaja_padre=VALUES(trabaja_padre),
            profesion_padre=VALUES(profesion_padre),
            tipo_trabajo_padre=VALUES(tipo_trabajo_padre),
            domicilio_padre=VALUES(domicilio_padre),
            telefono_padre=VALUES(telefono_padre),
            nombre_madre=VALUES(nombre_madre),
            profesion_madre=VALUES(profesion_madre),
            tipo_trabajo_madre=VALUES(tipo_trabajo_madre),
            domicilio_madre=VALUES(domicilio_madre),
            telefono_madre=VALUES(telefono_madre),
            ingresos_familia=VALUES(ingresos_familia),
            ingresos_propios=VALUES(ingresos_propios),
            relacion_familia=VALUES(relacion_familia),
            dificultades_familia=VALUES(dificultades_familia),
            tipo_dificultades=VALUES(tipo_dificultades),
            actitud_familia=VALUES(actitud_familia),
            relacion_padre=VALUES(relacion_padre),
            actitud_padre=VALUES(actitud_padre),
            relacion_madre=VALUES(relacion_madre),
            actitud_madre=VALUES(actitud_madre),
            ligado_afectivamente=VALUES(ligado_afectivamente),
            porque_ligado=VALUES(porque_ligado),
            quien_educacion=VALUES(quien_educacion),
            quien_influye_carrera=VALUES(quien_influye_carrera),
            otros_datos_familiares=VALUES(otros_datos_familiares)";

    if ($conn->query($sql) === TRUE) {
        // Actualizar tabla formularios
        $check = $conn->query("SELECT matricula FROM formularios WHERE matricula = '$matricula'");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE formularios SET datos_familiares = 1, updated_at = NOW() WHERE matricula = '$matricula'");
        } else {
            $conn->query("INSERT INTO formularios (matricula, datos_familiares) VALUES ('$matricula', 1)");
        }

        header("Location: formulario_alumno.php?matricula=$matricula&grupo_id=$grupo_id");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
