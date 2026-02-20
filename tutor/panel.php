<?php
session_start();
require_once("../conexion.php");

// Verificar que el usuario sea tutor (id_rol = 2)
if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 2) {
    header("Location: ../index.php");
    exit();
}

$tutor_id = $_SESSION['id'];

// Obtener datos del tutor
$sql = "SELECT * FROM tutores WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $tutor_id);
$stmt->execute();
$result = $stmt->get_result();
$tutor = $result->fetch_assoc();
$stmt->close();

// Obtener grupos asignados al tutor
$sql_grupos = "SELECT g.id, g.nombre FROM grupos g 
               INNER JOIN tutor_grupo tg ON g.id = tg.grupo_id 
               WHERE tg.tutor_id = ?";
$stmt = $conn->prepare($sql_grupos);
$stmt->bind_param("i", $tutor_id);
$stmt->execute();
$grupos = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel del Tutor</title>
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

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="card-title">Bienvenido,
                    <?php echo strtoupper($tutor['nombre'] . " " . $tutor['ap_paterno'] . " " . $tutor['ap_materno']); ?>
                </h2>
                <p>Grupos asignados:</p>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nombre del Grupo</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        while ($grupo = $grupos->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>{$contador}</td>";
                            echo "<td>{$grupo['nombre']}</td>";
                            echo "<td><a href='consultar_alumnos.php?grupo_id={$grupo['id']}' class='btn btn-info'>Consultar Alumnos</a></td>";
                            echo "</tr>";
                            $contador++;
                        }
                        ?>
                    </tbody>
                </table>

                <!-- Botones -->
                <a href="../logout.php" class="btn btn-danger">Cerrar sesión</a>
                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalPassword">
                    Actualizar Contraseña
                </button>
            </div>
        </div>
    </div>

    <!-- Pie de página -->
    <footer style="margin-top:30px; text-align:center;">
        <div class="logos2" id="logos">
            <img src="../img/pie.png" alt="Logos Institucionales" style="width: 70%; height: 100%; margin-top: 100px">
        </div>
    </footer>

    <!-- Modal Actualizar Contraseña -->
    <div class="modal fade" id="modalPassword" tabindex="-1" aria-labelledby="modalPasswordLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="actualizar_password.php">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPasswordLabel">Actualizar Contraseña</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required
                                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.,;:#\-_]).{8,}$"
                                title="La contraseña debe tener mínimo 8 caracteres, incluir mayúsculas, minúsculas, números y un carácter especial.">
                        </div>
                        <div class="mb-3">
                            <label for="confirmar_password" class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" id="confirmar_password"
                                name="confirmar_password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ***********************SweetAlert CREAR, EDITAR Y ELIMINAR*************************** -->
    <!-- **Cambio de contraseña** -->
    <?php if (isset($_GET['mensaje'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if ($_GET['mensaje'] === 'exito_actualizar'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Datos actualizados.',
                    text: 'Se ha actualizado la contraseña exitoxamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'error_actualizar'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error.',
                    text: 'Error al actualizar la contraseña!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php endif; ?>
        </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>