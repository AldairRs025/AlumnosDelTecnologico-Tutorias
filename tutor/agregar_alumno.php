
<?php
// session_start();
// include '../conexion.php';
// if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'tutor') exit();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include '../conexion.php';
}

if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 2) {
    header("Location: ../index.php");
    exit();
}

$grupo_id = $_GET['grupo_id'] ?? null;
if (!$grupo_id) {
    echo "Grupo no especificado.";
    exit();
}

// Obtener grupo y carrera relacionada
$stmt = $conn->prepare("SELECT g.nombre AS grupo, g.carrera_id, c.nombre AS carrera FROM grupos g
                        JOIN carreras c ON g.carrera_id = c.id
                        WHERE g.id = ?");
$stmt->bind_param("i", $grupo_id);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();
$carrera_id = $info['carrera_id'];
$carrera_nombre = $info['carrera'];
$grupo_nombre = $info['grupo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricula = $_POST['matricula'];
    $nombre = $_POST['nombre'];
    $ap_paterno = $_POST['ap_paterno'];
    $ap_materno = $_POST['ap_materno'];
    $turno = $_POST['turno'];

    $stmt = $conn->prepare("INSERT INTO alumnos (matricula, nombre, apellido_paterno, apellido_materno, grupo_id, turno, carrera_id)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssisi", $matricula, $nombre, $ap_paterno, $ap_materno, $grupo_id, $turno, $carrera_id);
    $stmt->execute();

    echo "<script>alert('Alumno agregado exitosamente'); window.location.href='lista_alumnos.php?grupo_id=$grupo_id';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Alumno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="card p-4 shadow-sm">
        <h4 class="text-center mb-4">Agregar Alumno al grupo <?= htmlspecialchars($grupo_nombre) ?></h4>
        <form method="post">
            <div class="mb-3">
                <label for="matricula" class="form-label">Matrícula</label>
                <input type="text" class="form-control" name="matricula" id="matricula" required>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" id="nombre" required>
            </div>
            <div class="mb-3">
                <label for="ap_paterno" class="form-label">Apellido Paterno</label>
                <input type="text" class="form-control" name="ap_paterno" id="ap_paterno" required>
            </div>
            <div class="mb-3">
                <label for="ap_materno" class="form-label">Apellido Materno</label>
                <input type="text" class="form-control" name="ap_materno" id="ap_materno" required>
            </div>
            <div class="mb-3">
                <label for="turno" class="form-label">Turno</label>
                <input type="text" class="form-control" name="turno" id="turno" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Carrera</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($carrera_nombre) ?>" disabled>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="lista_alumnos.php?grupo_id=<?= $grupo_id ?>" class="btn btn-secondary mt-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
