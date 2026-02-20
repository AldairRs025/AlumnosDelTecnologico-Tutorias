
<?php
session_start();
include '../conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../index.php");
    exit();
}

// Obtener carreras y grupos relacionados
$sql = "SELECT c.id AS carrera_id, c.nombre AS carrera_nombre, g.id AS grupo_id, g.nombre AS grupo_nombre
        FROM carreras c
        LEFT JOIN grupos g ON g.carrera_id = c.id
        ORDER BY c.nombre, g.nombre";
$resultado = $conn->query($sql);

// Organizar datos por carrera
$carreras = [];
while ($fila = $resultado->fetch_assoc()) {
    $carrera_id = $fila['carrera_id'];
    if (!isset($carreras[$carrera_id])) {
        $carreras[$carrera_id] = [
            'nombre' => $fila['carrera_nombre'],
            'grupos' => []
        ];
    }
    if (!empty($fila['grupo_id'])) {
        $carreras[$carrera_id]['grupos'][] = [
            'id' => $fila['grupo_id'],
            'nombre' => $fila['grupo_nombre']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carreras y Grupos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Listado de Carreras y Grupos</h2>
    <?php foreach ($carreras as $carrera): ?>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <?= htmlspecialchars($carrera['nombre']) ?>
            </div>
            <div class="card-body">
                <?php if (count($carrera['grupos']) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($carrera['grupos'] as $grupo): ?>
                                <tr>
                                    <td><?= htmlspecialchars($grupo['nombre']) ?></td>
                                    <td>
                                        <a href="editar_grupo.php?id=<?= $grupo['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="eliminar_grupo.php?id=<?= $grupo['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este grupo?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No hay grupos registrados para esta carrera.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</body>
</html>
