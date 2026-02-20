<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
  include '../conexion.php';
}

if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 2) {
  header("Location: ../index.php");
  exit();
}

$grup_id = $_SESSION['id'];
$grup = $conn->query("SELECT * FROM grupos WHERE id = $grup_id")->fetch_assoc();

$grupo_id = $_GET['grupo_id'] ?? null;
$desde = $_GET['desde'] ?? null;
$hasta = $_GET['hasta'] ?? null;

if (!$grupo_id) {
  echo "Grupo no especificado.";
  exit;
}

$filtro_fecha = "";
if ($desde && $hasta) {
  $filtro_fecha = "AND f.updated_at BETWEEN '$desde 00:00:00' AND '$hasta 23:59:59'";
}

$alumnos = $conn->query("
    SELECT a.*, c.nombre AS carrera,
           f.datos_personales, f.datos_familiares,
           f.datos_academicos, f.datos_medicos,
           f.caracteristicas_personales, f.test_autoestima,
           f.updated_at, f.comentario
    FROM alumnos a
    LEFT JOIN formularios f ON a.matricula = f.matricula
    LEFT JOIN carreras c ON a.carrera_id = c.id
    WHERE a.grupo_id = $grupo_id $filtro_fecha
");

// Si hay alumnos, guardamos la carrera en sesión
if ($alumno = $alumnos->fetch_assoc()) {
    $_SESSION['carrera'] = $alumno['carrera'] ?? '';
    // Regresamos el puntero del result set al inicio
    $alumnos->data_seek(0);
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Lista de alumnos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="../img/2023-04-20_16-10-48_TESOEM.png" type="../img/2023-04-20_16-10-48_TESOEM.png" />
  <style>
    .divider {
      height: 5px;
      background-color: #8a1538;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 20px;
      background: white;
      flex-wrap: wrap;
    }

    .header img {
      height: 70px;
    }

    .header-title {
      color: #8a1538;
      font-size: 1.4rem;
      font-weight: bold;
      text-align: center;
      flex: 1;
    }

    .logos {
      margin: auto;
    }

    .logos2 {
      margin: auto;
      margin-bottom: 0;
      margin-top: -100px;
    }
  </style>
</head>

<body style="background:white;">
  <br />
  <div class="divider"></div>
  <div class="header">
    <div class="logos" id="logos">
      <img src="../img/logos-inst.png" alt="Logos Institucionales">
    </div>
  </div>
  <div class="divider"></div>
  <div class="header-title" id="titulo" style="padding:10px;">Tecnológico de Estudios Superiores del Oriente del
    Logos Institucionales</div>

  <div class="container mt-4">
    <h2 class="mb-3">Lista de alumnos del grupo <?= htmlspecialchars($grup['nombre']) ?></h2>

    <form method="get" class="row g-3 mb-3">
      <input type="hidden" name="grupo_id" value="<?= $grupo_id ?>">
      <div class="col-md-3">
        <label class="form-label">Desde</label>
        <input type="date" name="desde" class="form-control" value="<?= $desde ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="<?= $hasta ?>">
      </div>
      <div class="col-md-6 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="consultar_alumnos.php?grupo_id=<?= $grupo_id ?>" class="btn btn-secondary">Limpiar</a>
      </div>
    </form>

    <a href="agregar_alumno.php?grupo_id=<?= $grupo_id ?>" class="btn btn-primary mb-3">Agregar Alumno</a>

    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>Matrícula</th>
          <th>Nombre</th>
          <th>Apellido Paterno</th>
          <th>Apellido Materno</th>
          <th>Turno</th>
          <th>Carrera</th>
          <th>Formulario</th>
          <th>Estado</th>
          <th>Última Actualización</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $alumnos->fetch_assoc()) {
          $completo = (
            $row['datos_personales'] &&
            $row['datos_familiares'] &&
            $row['datos_academicos'] &&
            $row['datos_medicos'] &&
            $row['caracteristicas_personales'] &&
            $row['test_autoestima']
          );
          ?>
          <tr>
            <td><?= $row['matricula'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['apellido_paterno'] ?></td>
            <td><?= $row['apellido_materno'] ?></td>
            <td><?= $row['turno'] ?></td>
            <td><?= $row['carrera'] ?></td>
            <td>
              <?php
              $label = $completo ? 'Actualizar' : 'Llenar';
              $btnClass = $completo ? 'btn-warning' : 'btn-primary';
              // echo '<a href="formulario_alumno.php?matricula=' . $row['matricula'] . '" class="btn ' . $btnClass . ' btn-sm">' . $label . '</a>';
              echo '<a href="formulario_alumno.php?matricula=' . $row['matricula'] . '&grupo_id=' . $grupo_id . '" class="btn ' . $btnClass . ' btn-sm">' . $label . '</a>';
              ?>
            </td>
            <td>
              <?php
              if ($completo) {
                echo '<span class="badge bg-success">Completo</span>';
              } else {
                echo '<span class="badge bg-danger">Pendiente</span>';
              }
              ?>
            </td>
            <td><?= $row['updated_at'] ? $row['updated_at'] : "--" ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <a href="panel.php" class="btn btn-secondary">Volver</a>
  </div>

  <!-- Pie de página -->
  <footer style="margin-top:30px; text-align:center;" >
    <div class="logos2" id="logos">
      <img src="../img/pie.png" alt="Logos Institucionales" style="width: 70%; height: 100%; margin-top: 100px">
    </div>
  </footer>

</body>

</html>