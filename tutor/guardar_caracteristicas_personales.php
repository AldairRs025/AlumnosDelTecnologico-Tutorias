<?php
// Incluir conexión
include("../conexion.php");
$grupo_id = $_POST['grupo_id'];

// Validamos matrícula
if (!isset($_POST['matricula']) || empty($_POST['matricula'])) {
    die("⚠️ Error: No se recibió la matrícula.");
}

$matricula = $_POST['matricula'];

// Lista de campos de la tabla caracteristicas_personales
$campos = [
    "relacion_companeros",
    "porque_relacion_companeros",
    "relacion_amigos",
    "tiene_pareja",
    "relacion_pareja",
    "relacion_profesores",
    "relacion_autoridades",
    "tiempo_libre",
    "actividad_recreativa",

    "puntual",
    "puntual_obs",
    "timido",
    "timido_obs",
    "alegre",
    "alegre_obs",
    "agresivo",
    "agresivo_obs",
    "abierto_ideas",
    "abierto_ideas_obs",
    "reflexivo",
    "reflexivo_obs",
    "constante",
    "constante_obs",
    "optimista",
    "optimista_obs",
    "impulsivo",
    "impulsivo_obs",
    "silencioso",
    "silencioso_obs",
    "generoso",
    "generoso_obs",
    "inquieto",
    "inquieto_obs",
    "cambios_humor",
    "cambios_humor_obs",
    "dominante",
    "dominante_obs",
    "egoista",
    "egoista_obs",
    "sumiso",
    "sumiso_obs",
    "confiado",
    "confiado_obs",
    "imaginativo",
    "imaginativo_obs",
    "iniciativa",
    "iniciativa_obs",
    "sociable",
    "sociable_obs",
    "responsable",
    "responsable_obs",
    "perseverante",
    "perseverante_obs",
    "motivado",
    "motivado_obs",
    "activo",
    "activo_obs",
    "independiente",
    "independiente_obs",

    // Autopercepción / psicopedagógico
    "como_te_gustaria_ser",
    "recibes_ayuda_tareas",
    "problemas_personales",
    "rendimiento_escolar",
    "asignaturas_actuales",
    "asignatura_preferida",
    "asignatura_sobresales",
    "asignatura_desagrada",
    "asignatura_bajo_promedio",
    "porque_vienes_tecnologico",
    "motivacion_tecnologico",
    "promedio_anterior",
    "asignaturas_reprobadas",
    "cuales_reprobadas",
    "planes_inmediatos",
    "metas_vida",
    "entrevistador",
    "yo_soy",
    "mi_caracter",
    "me_gusta",
    "aspiro_vida",
    "miedo",
    "pienso_lograr"
];

// Recoger valores desde POST
$valores = [];
foreach ($campos as $campo) {
    $valores[$campo] = $conn->real_escape_string($_POST[$campo] ?? '');
}

// Construir consulta dinámica
$sql = "INSERT INTO caracteristicas_personales (matricula, " . implode(",", $campos) . ")
        VALUES ('$matricula', '" . implode("','", $valores) . "')
        ON DUPLICATE KEY UPDATE ";

$updates = [];
foreach ($campos as $campo) {
    $updates[] = "$campo=VALUES($campo)";
}
$sql .= implode(",", $updates);

if ($conn->query($sql) === TRUE) {
    // Actualizar tabla formularios
    $check = $conn->query("SELECT matricula FROM formularios WHERE matricula = '$matricula'");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE formularios SET caracteristicas_personales = 1, updated_at = NOW() WHERE matricula = '$matricula'");
    } else {
        $conn->query("INSERT INTO formularios (matricula, caracteristicas_personales) VALUES ('$matricula', 1)");
    }

    header("Location: formulario_alumno.php?matricula=$matricula&grupo_id=$grupo_id");
    exit();
} else {
    echo "❌ Error al guardar: " . $conn->error;
}
?>