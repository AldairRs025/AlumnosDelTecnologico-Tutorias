<?php
include '../conexion.php';

if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
    $matricula = $_POST['matricula'];
    $grupo = $_POST['grupo'];

    $stmt = $conn->prepare("
        DELETE a FROM alumnos a
        INNER JOIN grupos g ON a.grupo_id = g.id
        WHERE a.matricula LIKE CONCAT(?, '%') AND g.nombre = ?
    ");
    $stmt->bind_param("ss", $matricula, $grupo);
    if ($stmt->execute()) {
        echo "ok";
    } else {
        echo "error";
    }
    exit;
}

// Consulta normal
if (!isset($_POST['matricula']) || !isset($_POST['grupo'])) {
    echo "<p class='text-danger'>Faltan datos para realizar la búsqueda.</p>";
    exit;
}

$matricula = $_POST['matricula'];
$grupo = $_POST['grupo'];

$stmt = $conn->prepare("
    SELECT a.matricula, a.nombre, a.apellido_paterno, a.apellido_materno, g.nombre AS grupo, c.nombre AS carrera
    FROM alumnos a
    INNER JOIN grupos g ON a.grupo_id = g.id
    INNER JOIN carreras c ON a.carrera_id = c.id
    WHERE a.matricula LIKE CONCAT(?, '%') AND g.nombre = ?
");
$stmt->bind_param("ss", $matricula, $grupo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "<table class='table table-striped table-bordered'>";
    echo "<thead class='table-dark'>
            <tr>
                <th>Matrícula</th>
                <th>Nombre</th>
                <th>Grupo</th>
                <th>Carrera</th>
            </tr>
          </thead><tbody>";
    while ($row = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$row['matricula']}</td>
                <td>{$row['nombre']} {$row['apellido_paterno']} {$row['apellido_materno']}</td>
                <td>{$row['grupo']}</td>
                <td>{$row['carrera']}</td>
              </tr>";
    }
    echo "</tbody></table>";

    // Botón eliminar
    echo "<button id='btnEliminarTodos' class='btn btn-danger mt-3'>Eliminar todos</button>";
} else {
    echo "<p class='mt-4 text-danger'>No se encontraron alumnos con esos datos.</p>";
}

$stmt->close();
$conn->close();
?>
