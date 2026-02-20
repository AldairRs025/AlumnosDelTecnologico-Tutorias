<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include '../conexion.php';
}

if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../index.php");
    exit();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <link rel="icon" href="../img/2023-04-20_16-10-48_TESOEM.png" type="../img/2023-04-20_16-10-48_TESOEM.png" />
    <link rel="stylesheet" href="../css/styles2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .divider {
            height: 5px;
            background-color: #8a1538;
        }

        .menu-btn {
            font-size: 24px;
            background: none;
            border: none;
            cursor: pointer;
            color: #8a1538;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background-color: #8a1538;
            color: white;
            padding: 20px;
            box-sizing: border-box;
            transition: transform 0.3s ease;
        }

        .sidebar.closed {
            transform: translateX(-100%);
        }

        .sidebar .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
        }

        .content {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        .content.full {
            margin-left: 0;
        }

        .tablas7 {
            margin-left: 0;
        }

        .tablas7.ocultar7 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .tablas6 {
            margin-left: 0;
        }

        .tablas6.ocultar6 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .tablas5 {
            margin-left: 0;
        }

        .tablas5.ocultar5 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .tablas4 {
            margin-left: 0;
        }

        .tablas4.ocultar4 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .tablas3 {
            margin-left: 0;
        }

        .tablas3.ocultar3 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .tablas2 {
            margin-left: 0;
        }

        .tablas2.ocultar2 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .tablas1 {
            margin-left: 0;
        }

        .tablas1.ocultar1 {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            padding: 20px;
        }

        .seccion {
            display: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #80002a;
            color: #fff;
        }

        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
    <style>
        /* **********aciones**************** */
        button {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .agregar-btn {
            background-color: #28a745;
            color: white;
        }

        .editar-btn {
            background-color: #ffc107;
        }

        .eliminar-btn {
            background-color: #dc3545;
            color: white;
        }

        /* ****************popup acciones************** */

        .popup {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .popup-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .popup-content input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .popup-close {
            float: right;
            cursor: pointer;
            font-weight: bold;
            color: #aaa;
        }

        .popup-close:hover {
            color: #000;
        }
    </style>
    <style>
        .logos {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
            margin: auto;
        }

        .logos.shifted {
            transform: translateX(100px);
        }

        .logos img {
            height: 60px;
        }

        .logos2 {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
            margin: auto;
        }

        .logos2.shifted2 {
            transform: translateX(130px);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            background: white;
        }

        .header img {
            height: 70px;
        }

        .header-title {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
            margin: auto;

            color: #8a1538;
            font-size: 1.4rem;
            font-weight: bold;
            flex: 1;
        }

        .header-title.shifted3 {
            transform: translateX(130px);
        }
    </style>
    <script>
        function mostrarSeccion(id) {
            const secciones = document.querySelectorAll('.seccion');
            secciones.forEach(s => s.style.display = 'none');
            document.getElementById(id).style.display = 'block';
        }
    </script>
</head>

<body onload="openSidebar()" style="background:white;">
    <div id="modalContainer"></div>
    <div class="sidebar" id="sidebar">
        <span class="close-btn" onclick="toggleSidebar()">✖</span>
        <p><strong>Inicio</strong></p>
        <p onclick="mostrarSeccion('admin')" style="cursor: pointer; color: white;">Administradores</p>
        <p onclick="mostrarSeccion('carreras')" style="cursor: pointer; color: white;">Carreras</p>
        <p onclick="mostrarSeccion('grupos')" style="cursor: pointer; color: white;">Grupos</p>
        <p onclick="mostrarSeccion('tutores')" style="cursor: pointer; color: white;">Tutores</p>
        <p onclick="mostrarSeccion('alumnos')" style="cursor: pointer; color: white;">Alumnos</p>
        <p onclick="mostrarSeccion('reportes')" style="cursor: pointer; color: white;">Reportes</p>
        <p onclick="mostrarSeccion('mantenimiento')" style="cursor: pointer; color: white;">Mentenimiento</p>
        <a href="../logout.php" style="cursor: pointer; color: white;">Cerrar Sesión</a>
    </div>

    <br>
    <div class="divider"></div>
    <div class="header">
        <span class="menu-btn" onclick="toggleSidebar()">☰</span>
        <div class="logos" id="logos">
            <img src="../img/logos-inst.png" alt="Logos Institucionales">
        </div>
    </div>
    <div class="divider"></div>
    <div class="header">
        <div class="header-title" id="header-title" style="padding:10px;">Tecnológico de Estudios Superiores del Oriente
            del Logos Institucionales</div>
    </div>

    <div class="content" id="mainContent">
        <img id="imagen-edificio" alt="Edificio" src="../img/Edificio.jpg"
            style="border-radius: 15px; width: 100%; max-width: 800px; display: block; margin: 0 auto;" />
    </div>

    <div id="seccion-admin" style="display:none; padding:20px;" class="tablas7">
        <h2>Lista de Administrador</h2>
        <div class="container">
            <div class="top-bar">
                <a class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarAdmin">Agregar
                    Administrador</a>
                <input type="text" id="buscadorAdmin" placeholder="Buscar Administrador..."
                    onkeyup="filtrarTablaAdmin()">
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tablaAdmin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_admin = "SELECT a.id, a.nombre, a.	contrasena, r.nombre_rol 
                                  FROM administradores a
                                  INNER JOIN roles r ON a.id_rol = r.id_rol
                                  ORDER BY a.id ASC";
                        $result_admin = $conn->query($sql_admin);

                        while ($row = $result_admin->fetch_assoc()) {
                            $admin_id = $row['id'];
                            $admin_nombre = htmlspecialchars($row['nombre']);
                            $admin_pass = htmlspecialchars($row['contrasena']);
                            $admin_rol = htmlspecialchars($row['nombre_rol']);
                            ?>
                            <tr>
                                <td><?= $admin_id ?></td>
                                <td><?= $admin_nombre ?></td>
                                <td><?= $admin_rol ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalEditarAdmin<?= $admin_id ?>">Editar</a>
                                    <a class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#modalEliminarAdmin<?= $admin_id ?>">Eliminar</a>
                                </td>
                            </tr>

                            <!-- Modal Editar Admin -->
                            <div class="modal fade" id="modalEditarAdmin<?= $admin_id ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="editar_admin.php">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Editar Administrador</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="admin_id" value="<?= $admin_id ?>">
                                                <input type="hidden" name="csrf_token"
                                                    value="<?= $_SESSION['csrf_token'] ?>">

                                                <div class="mb-3">
                                                    <label class="form-label">Nombre</label>
                                                    <input type="text" name="nombre" class="form-control"
                                                        value="<?= $admin_nombre ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Contraseña</label>
                                                    <input type="password" name="contrasena" class="form-control"
                                                        value="<?= $admin_pass ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Rol</label>
                                                    <select name="id_rol" class="form-select" required>
                                                        <option value="1" <?= ($admin_rol == 'admin') ? 'selected' : '' ?>>
                                                            Admin</option>
                                                        <option value="2" <?= ($admin_rol == 'tutor') ? 'selected' : '' ?>>
                                                            Tutor</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Eliminar Admin -->
                            <div class="modal fade" id="modalEliminarAdmin<?= $admin_id ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="eliminar_admin.php">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Eliminar Administrador</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="admin_id" value="<?= $admin_id ?>">
                                                <input type="hidden" name="csrf_token"
                                                    value="<?= $_SESSION['csrf_token'] ?>">
                                                <p>¿Seguro que deseas eliminar al administrador
                                                    <strong><?= $admin_nombre ?></strong>?
                                                </p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-danger">Eliminar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function filtrarTablaAdmin() {
                let input = document.getElementById("buscadorAdmin").value.toLowerCase();
                let filas = document.querySelectorAll("#tablaAdmin tbody tr");
                filas.forEach(fila => {
                    let texto = fila.textContent.toLowerCase();
                    fila.style.display = texto.includes(input) ? '' : 'none';
                });
            }
        </script>
    </div>

    <div id="seccion-carreras" style="display:none; padding:20px;" class="tablas6">
        <h2>Lista de Carreras</h2>
        <div class="container">
            <div class="top-bar">
                <a class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarCarrera">Agregar
                    Carrera</a>
                <input type="text" id="buscadorCarreras" placeholder="Buscar carrera..."
                    onkeyup="filtrarTablaCarreras()">
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tablaCarreras">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_carreras = "SELECT * FROM carreras ORDER BY nombre";
                        $result_carreras = $conn->query($sql_carreras);
                        while ($row = $result_carreras->fetch_assoc()) {
                            $carrera_id = $row['id'];
                            $carrera_nombre = htmlspecialchars($row['nombre']);
                            echo "<tr>";
                            echo "<td>{$carrera_nombre}</td>";
                            echo "<td class='text-nowrap'>
                            <a class='btn btn-sm btn-primary' data-bs-toggle='modal' data-bs-target='#modalEditarCarrera{$carrera_id}'>Editar</a>
                            <a class='btn btn-sm btn-danger' data-bs-toggle='modal' data-bs-target='#modalEliminarCarrera{$carrera_id}'>Eliminar</a>
                        </td>";
                            echo "</tr>";

                            // Modal Editar Carrera
                            echo "
                        <div class='modal fade' id='modalEditarCarrera{$carrera_id}' tabindex='-1' aria-labelledby='modalEditarCarreraLabel{$carrera_id}' aria-hidden='true'>
                            <div class='modal-dialog'>
                                <div class='modal-content'>
                                    <form action='editar_carrera.php' method='post'>
                                        <div class='modal-header'>
                                            <h5 class='modal-title' id='modalEditarCarreraLabel{$carrera_id}'>Editar Carrera</h5>
                                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                        </div>
                                        <div class='modal-body'>
                                            <input type='hidden' name='id' value='{$carrera_id}'>
                                            <div class='mb-3'>
                                                <label for='nombreCarrera{$carrera_id}' class='form-label'>Nombre de la Carrera</label>
                                                <input type='text' class='form-control' id='nombreCarrera{$carrera_id}' name='nombre' value='{$carrera_nombre}' required>
                                            </div>
                                        </div>
                                        <div class='modal-footer'>
                                            <button type='submit' class='btn btn-primary'>Guardar Cambios</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>";

                            // Modal Eliminar Carrera
                            echo "
                        <div class='modal fade' id='modalEliminarCarrera{$carrera_id}' tabindex='-1' aria-labelledby='modalEliminarCarreraLabel{$carrera_id}' aria-hidden='true'>
                            <div class='modal-dialog'>
                                <div class='modal-content'>
                                    <form action='eliminar_carrera.php' method='get'>
                                        <div class='modal-header'>
                                            <h5 class='modal-title' id='modalEliminarCarreraLabel{$carrera_id}'>Eliminar Carrera</h5>
                                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                        </div>
                                        <div class='modal-body'>
                                            ¿Estás seguro de que deseas eliminar la carrera <strong>{$carrera_nombre}</strong>?
                                            <input type='hidden' name='id' value='{$carrera_id}'>
                                        </div>
                                        <div class='modal-footer'>
                                            <button type='submit' class='btn btn-danger'>Eliminar</button>
                                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancelar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function filtrarTablaCarreras() {
                let input = document.getElementById("buscadorCarreras").value.toLowerCase();
                let filas = document.querySelectorAll("#tablaCarreras tbody tr");
                filas.forEach(fila => {
                    let texto = fila.textContent.toLowerCase();
                    fila.style.display = texto.includes(input) ? '' : 'none';
                });
            }
        </script>
    </div>

    <div id="seccion-grupos" style="display:none; padding:20px;" class="tablas5">
        <h2>Lista de Grupos</h2>
        <div class="container">
            <div class="top-bar">
                <a class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarGrupos">Agregar
                    Grupo</a>

                <!-- Modal para Agregar Grupo -->

                <input type="text" id="buscadorGrupos" placeholder="Buscar grupo..." onkeyup="filtrarTabla3()">
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tablaGrupos">
                    <thead>
                        <tr>
                            <th>Grupo</th>
                            <th>Carrera</th>
                            <th>Carrera</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_grupos = "SELECT g.id AS grupo_id, g.nombre AS grupo, g.turno, c.nombre AS carrera FROM grupos g LEFT JOIN carreras c ON g.carrera_id = c.id ORDER BY g.nombre";
                        $result_grupos = $conn->query($sql_grupos);
                        $modales_grupos = "";
                        while ($row = $result_grupos->fetch_assoc()) {
                            $grupo_id = $row['grupo_id'];
                            $grupo_nombre = htmlspecialchars($row['grupo']);
                            $carrera_nombre = htmlspecialchars($row['carrera']);
                            $turno_nombre = htmlspecialchars($row['turno']);
                            echo "<tr>";
                            echo "<td>{$grupo_nombre}</td>";
                            echo "<td>{$carrera_nombre}</td>";
                            echo "<td>{$turno_nombre}</td>";
                            echo "<td class='text-nowrap'>
                    <a class='btn btn-sm btn-primary' data-bs-toggle='modal' data-bs-target='#modalEditarGrupo{$grupo_id}'>Editar</a>
                    <a class='btn btn-sm btn-danger' data-bs-toggle='modal' data-bs-target='#modalEliminarGrupo{$grupo_id}'>Eliminar</a>
                  
                    </td>";
                            echo "</tr>";

                            // Modal Editar Grupo
                            echo "
            <div class='modal fade' id='modalEditarGrupo{$grupo_id}' tabindex='-1' aria-labelledby='modalEditarGrupoLabel{$grupo_id}' aria-hidden='true'>
              <div class='modal-dialog'>
                <div class='modal-content'>
                  <form action='editar_grupo.php' method='post'>
                    <div class='modal-header'>
                      <h5 class='modal-title' id='modalEditarGrupoLabel{$grupo_id}'>Editar Grupo</h5>
                      <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                    </div>
                    <div class='modal-body'>
                      <input type='hidden' name='id' value='{$grupo_id}'>
                      <div class='mb-3'>
                        <label for='nombreGrupo{$grupo_id}' class='form-label'>Nombre del Grupo</label>
                        <input type='text' class='form-control' id='nombreGrupo{$grupo_id}' name='nombre' value='{$grupo_nombre}' required>
                      </div>
                    </div>
                    <div class='modal-footer'>
                      <button type='submit' class='btn btn-primary'>Guardar Cambios</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>";

                            // Modal Eliminar Grupo
                            echo "
            <div class='modal fade' id='modalEliminarGrupo{$grupo_id}' tabindex='-1' aria-labelledby='modalEliminarGrupoLabel{$grupo_id}' aria-hidden='true'>
              <div class='modal-dialog'>
                <div class='modal-content'>
                  <form action='eliminar_grupo.php' method='get'>
                    <div class='modal-header'>
                      <h5 class='modal-title' id='modalEliminarGrupoLabel{$grupo_id}'>Eliminar Grupo</h5>
                      <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                    </div>
                    <div class='modal-body'>
                      ¿Estás seguro de que deseas eliminar el grupo <strong>{$grupo_nombre}</strong>?
                      <input type='hidden' name='id' value='{$grupo_id}'>
                    </div>
                    <div class='modal-footer'>
                      <button type='submit' class='btn btn-danger'>Eliminar</button>
                      <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancelar</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function filtrarTabla3() {
                let input = document.getElementById("buscadorGrupos").value.toLowerCase();
                let filas = document.querySelectorAll("#tablaGrupos tbody tr");
                filas.forEach(fila => {
                    let texto = fila.textContent.toLowerCase();
                    fila.style.display = texto.includes(input) ? '' : 'none';
                });
            }
        </script>
    </div>

    <div id="seccion-tutores" style="display:none; padding:20px;" class="tablas4">
        <h2>Lista de Tutores</h2>
        <div class="container">
            <!-- <h2>Panel de Administrador</h2> -->
            <div class="top-bar">
                <a class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarTutor">Agregar
                    Tutor</a>

                <input type="text" id="buscadorTutor" placeholder="Buscar tutor..." onkeyup="filtrarTabla1()">
                <!-- <a href="../logout.php" class="btn btn-secondary cerrar-sesion">Cerrar Sesión</a> -->
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tablaTutores">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Carrera</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $tutores = $conn->query("
                            SELECT t.id, t.nombre, t.ap_paterno, t.ap_materno, t.correo_institucional,
                                GROUP_CONCAT(c.nombre SEPARATOR ', ') AS carreras
                            FROM tutores t
                            LEFT JOIN tutor_carreras tc ON t.id = tc.tutor_id
                            LEFT JOIN carreras c ON tc.carrera_id = c.id
                            GROUP BY t.id
                        ");
                        while ($t = $tutores->fetch_assoc()) {
                            echo '<tr>
                            <td>' . $t['nombre'] . ' ' . $t['ap_paterno'] . ' ' . $t['ap_materno'] . '</td>
                            <td>' . $t['correo_institucional'] . '</td>
                            <td>' . $t['carreras'] . '</td>
                            <td>
                                <a href="#" onclick="abrirModalTutor(\'editar_tutor.php?id=' . $t['id'] . '&multiple=1\')" class="btn btn-sm btn-primary">Editar</a>
                                <a href="#" class="btn btn-sm btn-danger" onclick="confirmarEliminacion(' . $t['id'] . ')">Eliminar</a>
                                <a href="javascript:void(0)" class="btn btn-sm btn-success" onclick="cargarModal(' . $t['id'] . ')">Asignar Grupos</a>
                            </td>
                        </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function filtrarTabla1() {
                let input = document.getElementById("buscadorTutor").value.toLowerCase();
                let filas = document.querySelectorAll("#tablaTutores tbody tr");
                filas.forEach(fila => {
                    let texto = fila.textContent.toLowerCase();
                    fila.style.display = texto.includes(input) ? '' : 'none';
                });
            }
        </script>

        <!-- Modal Bootstrap -->
        <div class="modal fade" id="grupoModal" tabindex="-1" aria-labelledby="grupoModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" id="modalContent">
                    <!-- Aquí se cargará el contenido por AJAX -->
                </div>
            </div>
        </div>

        <script>
            function cargarModal(tutorId) {
                fetch('asignar_grupos_modal.php?id=' + tutorId)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalContent').innerHTML = html;
                        var modal = new bootstrap.Modal(document.getElementById('grupoModal'));
                        modal.show();
                    });
            }
        </script>

        <!-- Modal Bootstrap para Agregar/Editar -->
        <div class="modal fade" id="tutorModal" tabindex="-1" aria-labelledby="tutorModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="modalTutorContent">
                    <!-- Se carga vía AJAX -->
                </div>
            </div>
        </div>

        <script>
            function abrirModalTutor(url) {
                fetch(url)
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('modalTutorContent').innerHTML = html;
                        var modal = new bootstrap.Modal(document.getElementById('tutorModal'));
                        modal.show();
                    });
            }
        </script>

        <!-- Modal de Confirmación de Eliminación -->
        <div class="modal fade" id="confirmarEliminarModal" tabindex="-1" aria-labelledby="confirmarEliminarLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="confirmarEliminarLabel">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        ¿Estás seguro de que deseas eliminar este tutor? Esta acción no se puede deshacer.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <a id="btnConfirmarEliminar" href="#" class="btn btn-danger">Eliminar</a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function confirmarEliminacion(tutorId) {
                document.getElementById('btnConfirmarEliminar').href = 'eliminar_tutor.php?id=' + tutorId;
                var modal = new bootstrap.Modal(document.getElementById('confirmarEliminarModal'));
                modal.show();
            }
        </script>

        <!-- Modal Agregar Tutor -->
        <div class="modal fade" id="modalAgregarTutor" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="agregar_tutor.php">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Agregar Tutor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
                        <input type="text" name="ap_paterno" class="form-control mb-2" placeholder="Apellido Paterno"
                            required>
                        <input type="text" name="ap_materno" class="form-control mb-2" placeholder="Apellido Materno"
                            required>
                        <select name="carreras[]" multiple class="form-select mb-2" required>
                            <option value="">Selecciona Carrera</option>
                            <?php
                            include '../conexion.php';
                            $carreras = $conn->query("SELECT * FROM carreras");
                            while ($c = $carreras->fetch_assoc()):
                                ?>
                                <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
                            <?php endwhile; ?>
                        </select>
                        <select name="turno" class="form-select mb-2" required>
                            <option value="">Turno</option>
                            <option value="Matutino">Matutino</option>
                            <option value="Vespertino">Vespertino</option>
                        </select>
                        <input type="email" name="correo_institucional" class="form-control mb-2"
                            placeholder="Correo Institucional" required>
                        <input type="email" name="correo_personal" class="form-control mb-2"
                            placeholder="Correo Personal" required>
                        <input type="text" name="telefono" class="form-control mb-2" placeholder="Teléfono" required>
                        <input type="text" name="jefe" class="form-control mb-2" placeholder="Jefe Inmediato" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>

        <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
    </div>

    <div id="seccion-alumnos" style="display:none; padding:20px;" class="tablas3">
        <h2>Lista de Alumnos</h2>
        <div class="container">
            <div class="top-bar">
                <a class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarAlumno">Agregar
                    Alumno</a>
                <input type="text" id="buscadorAlum" placeholder="Buscar alumno..." onkeyup="filtrarTabla2()">
            </div>
        </div>
        <table class="table table-bordered table-striped" id="tablaAlumnos">
            <thead>
                <tr>
                    <th>Matrícula</th>
                    <th>Nombre</th>
                    <th>Grupo</th>
                    <th>Turno</th>
                    <th>Carrera</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT a.*, c.nombre AS carrera, g.nombre AS grupo_nombre FROM alumnos a LEFT JOIN carreras c ON a.carrera_id = c.id LEFT JOIN grupos g ON a.grupo_id = g.id ORDER BY a.nombre";
                $result = $conn->query($query);

                $result = $conn->query($query);

                $modales = ''; // Almacena todos los modales aquí
                
                while ($row = $result->fetch_assoc()) {
                    $matricula = htmlspecialchars($row['matricula']);
                    $alumno_id = $matricula;
                    $nombre = htmlspecialchars($row['nombre'] . ' ' . $row['apellido_paterno'] . ' ' . $row['apellido_materno']);
                    $nombre2 = htmlspecialchars($row['nombre']);
                    $apellido_paterno = htmlspecialchars($row['apellido_paterno']);
                    $apellido_materno = htmlspecialchars($row['apellido_materno']);
                    $grupo = htmlspecialchars($row['grupo_nombre']);
                    $turno = htmlspecialchars($row['turno']);
                    $carrera = htmlspecialchars($row['carrera']);

                    echo "<tr>
                            <td>{$matricula}</td>
                            <td>{$nombre}</td>
                            <td>{$grupo}</td>
                            <td>{$turno}</td>
                            <td>{$carrera}</td>
                            <td>
                                <a class='btn btn-sm btn-primary' data-bs-toggle='modal' data-bs-target='#modalActualizarAlumno{$alumno_id}'>
                                    Editar
                                </a>
                                <a class='btn btn-sm btn-danger' data-bs-toggle='modal' data-bs-target='#modalEliminarAlumno{$alumno_id}'>
                                    Eliminar
                                </a>
                                <a class='btn btn-sm btn-warning' data-bs-toggle='modal' data-bs-target='#modalCambiarCarrera{$alumno_id}'>
                                    Cambiar Carrera o Grupo
                                </a>
                            </td>
                        </tr>";

                    // Guardamos el modal en variable
                    $modal = "
                    <div class='modal fade' id='modalCambiarCarrera{$alumno_id}' tabindex='-1' aria-labelledby='modalCambiarCarreraLabel{$alumno_id}' aria-hidden='true'>
                        <div class='modal-dialog'>
                            <form method='POST' action='cambiar_carrera.php'>
                                <input type='hidden' name='alumno_id' value='{$alumno_id}'>
                                <div class='modal-content'>

                                    <div class='modal-header'>
                                        <h5 class='modal-title' id='modalCambiarCarreraLabel{$alumno_id}'>Cambiar Carrera o Grupo</h5>
                                        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                    </div>

                                    <div class='modal-body'>
                                        <div class='mb-3'>
                                            <label for='carreraSelect{$alumno_id}' class='form-label'>Asignar Carrera</label>
                                            <select class='form-select carrera-select' name='nueva_carrera' id='carreraSelect{$alumno_id}' data-grupo-select='grupoSelect{$alumno_id}' required>
                                                <option value=''>Selecciona una carrera</option>";
                    $sql_carreras = "SELECT id, nombre FROM carreras ORDER BY nombre";
                    $result_carreras = $conn->query($sql_carreras);
                    while ($carrera_row = $result_carreras->fetch_assoc()) {
                        $carrera_id = htmlspecialchars($carrera_row['id']);
                        $carrera_nombre = htmlspecialchars($carrera_row['nombre']);
                        $modal .= "<option value='{$carrera_id}'>{$carrera_nombre}</option>";
                    }
                    $modal .= "
                                            </select>
                                        </div>

                                        <div class='mb-3'>
                                            <label for='turnoSelect{$alumno_id}' class='form-label'>Turno</label>
                                            <select class='form-select turno-select' name='turno' id='turnoSelect{$alumno_id}' data-grupo-select='grupoSelect{$alumno_id}' required>
                                                <option value=''>Selecciona un turno</option>
                                                <option value='Matutino'>Matutino</option>
                                                <option value='Vespertino'>Vespertino</option>
                                            </select>
                                        </div>

                                        <div class='mb-3'>
                                            <label for='grupoSelect{$alumno_id}' class='form-label'>Nuevo Grupo</label>
                                            <select class='form-select' name='nuevo_grupo' id='grupoSelect{$alumno_id}' required>
                                                <option value=''>Selecciona un grupo</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class='modal-footer'>
                                        <button type='submit' class='btn btn-primary'>Guardar cambios</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>";

                    // Modal Actualizar Alumno
                    $modal .= "
                    <div class='modal fade' id='modalActualizarAlumno{$alumno_id}' tabindex='-1' aria-labelledby='modalActualizarAlumnoLabel{$alumno_id}' aria-hidden='true'>
                        <div class='modal-dialog'>
                            <form method='POST' action='actualizar_alumno.php'>
                                <input type='hidden' name='matricula' value='{$matricula}'>
                                <div class='modal-content'>
                                    <div class='modal-header'>
                                        <h5 class='modal-title' id='modalActualizarAlumnoLabel{$alumno_id}'>Actualizar Alumno</h5>
                                        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                    </div>
                                    <div class='modal-body'>
                                        <div class='mb-3'>
                                            <label class='form-label'>Nombre</label>
                                            <input type='text' name='nombre' class='form-control' value='{$nombre2}' required>
                                        </div>
                                        <div class='mb-3'>
                                            <label class='form-label'>Apellido Paterno</label>
                                            <input type='text' name='apellido_paterno' class='form-control' value='{$apellido_paterno}' required>
                                        </div>
                                        <div class='mb-3'>
                                            <label class='form-label'>Apellido Materno</label>
                                            <input type='text' name='apellido_materno' class='form-control' value='{$apellido_materno}' required>
                                        </div>
                                    </div>
                                    <div class='modal-footer'>
                                        <button type='submit' class='btn btn-success'>Guardar cambios</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>";

                    // Modal Eliminar Alumno
                    $modal .= "
                    <div class='modal fade' id='modalEliminarAlumno{$alumno_id}' tabindex='-1' aria-labelledby='modalEliminarAlumnoLabel{$alumno_id}' aria-hidden='true'>
                        <div class='modal-dialog'>
                            <form method='POST' action='eliminar_alumno.php'>
                                <input type='hidden' name='matricula' value='{$matricula}'>
                                <div class='modal-content'>
                                    <div class='modal-header'>
                                        <h5 class='modal-title' id='modalEliminarAlumnoLabel{$alumno_id}'>Eliminar Alumno</h5>
                                        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                    </div>
                                    <div class='modal-body'>
                                        <p>¿Estás seguro de que deseas eliminar al alumno <strong>{$nombre2}</strong>?</p>
                                    </div>
                                    <div class='modal-footer'>
                                        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancelar</button>
                                        <button type='submit' class='btn btn-danger'>Eliminar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>";

                    $modales .= $modal; // Agregamos el modal a la lista
                }
                ?>
            </tbody>
        </table>

        <?php
        // Imprimir todos los modales aquí
        echo $modales;
        ?>

        <script>
            function filtrarTabla2() {
                let input = document.getElementById("buscadorAlum").value.toLowerCase();
                let filas = document.querySelectorAll("#tablaAlumnos tbody tr");
                filas.forEach(fila => {
                    let texto = fila.textContent.toLowerCase();
                    fila.style.display = texto.includes(input) ? '' : 'none';
                });
            }
        </script>

        <!-- Modal Agregar Alumno -->
        <div class="modal fade" id="modalAgregarAlumno" tabindex="-1" aria-labelledby="modalAgregarAlumnoLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="agregar_alumno.php">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalAgregarAlumnoLabel">Agregar Alumno</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <input type="text" name="matricula" class="form-control mb-2" placeholder="Matricula"
                                required>
                            <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
                            <input type="text" name="apellido_paterno" class="form-control mb-2"
                                placeholder="apellido Paterno" required>
                            <input type="text" name="apellido_materno" class="form-control mb-2"
                                placeholder="Apellido Materno" required>
                            <input type="email" name="correo" class="form-control mb-2" placeholder="Correo" required>
                            <div class="mb-2">
                                <select name="turno" class="form-select turno-select" id="turnoSelectAgregar"
                                    data-grupo-select="grupoSelectAgregar" required>
                                    <option value="">Selecciona un turno</option>
                                    <option value="Matutino">Matutino</option>
                                    <option value="Vespertino">Vespertino</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <select name="carrera_id" class="form-select carrera-select" id="carreraSelectAgregar"
                                    data-turno-select="turnoSelectAgregar" data-grupo-select="grupoSelectAgregar"
                                    required>
                                    <option value="">Selecciona una carrera</option>
                                    <?php
                                    $sql_carreras = "SELECT id, nombre FROM carreras ORDER BY nombre";
                                    $result_carreras = $conn->query($sql_carreras);
                                    while ($carrera = $result_carreras->fetch_assoc()) {
                                        echo "<option value='{$carrera['id']}'>" . htmlspecialchars($carrera['nombre']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-2">
                                <select name="grupo_id" class="form-select" id="grupoSelectAgregar" required>
                                    <option value="">Selecciona un grupo</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Agregar Alumno</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script>
            document.querySelectorAll('.carrera-select, .turno-select').forEach(select => {
                select.addEventListener('change', function () {
                    const carreraSelect = document.querySelector(`#${this.dataset.carreraSelect || this.id}`);
                    const turnoSelect = document.querySelector(`#${this.dataset.turnoSelect || this.id}`);
                    const grupoSelect = document.querySelector(`#${this.dataset.grupoSelect}`);

                    const carrera_id = carreraSelect ? carreraSelect.value : document.querySelector('.carrera-select').value;
                    const turno = turnoSelect ? turnoSelect.value : document.querySelector('.turno-select').value;

                    if (carrera_id && turno) {
                        fetch(`get_grupos.php?carrera_id=${carrera_id}&turno=${turno}`)
                            .then(response => response.json())
                            .then(data => {
                                grupoSelect.innerHTML = '<option value="">Selecciona un grupo</option>';
                                data.forEach(grupo => {
                                    grupoSelect.innerHTML += `<option value="${grupo.id}">${grupo.nombre}</option>`;
                                });
                            });
                    }
                });
            });
        </script>
    </div>

    <div id="seccion-reportes" style="display:none; padding:20px;" class="tablas2">
        <h2>Generar Reportes de Tutores y Grupos</h2>
        <div class="container">
            <div class="top-bar">
                <a class="btn btn-primary mb-3" href="generar_reportes.php" target="_blank">Generar archivo PDF</a>
            </div>
        </div><br><br>
        <h2>Resultados del test de autestima</h2>
        <!-- Select para carrera -->
        <label for="carrera">Carrera:</label>
        <select id="carrera"></select>

        <!-- Select para grupo -->
        <label for="grupo">Grupo:</label>
        <select id="grupo"></select>

        <button id="btnConsultar">Consultar</button>

        <div id="contenido-reportes" style="margin-top:20px;"></div>
    </div>

    <div id="seccion-mantenimiento" style="display:none; padding:20px;" class="tablas1">
        <h2>Consultar alumnos egresados</h2>

        <form id="formMantenimiento" class="mb-4">
            <div class="mb-3">
                <label for="matricula" class="form-label">Matrícula:</label>
                <input type="text" id="matricula" name="matricula" class="form-control">
            </div>
            <div class="mb-3">
                <label for="grupo" class="form-label">Grupo:</label>
                <input type="text" id="grupo" name="grupo" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>

        <!-- Aquí se mostrarán los resultados -->
        <div id="resultadoMantenimiento"></div>
    </div>

    <div class="header">
        <div class="logos2" id="logos2">
            <img src="../img/pie.png" alt="Logos Institucionales" style="width: 100%; height: 100px;">
        </div>
    </div>

    <!-- Popup Genérico -->
    <div id="popup" class="popup">
        <div class="popup-content">
            <span class="popup-close" onclick="cerrarPopup()">&times;</span>
            <form id="popup-form" method="POST">
                <input type="hidden" name="modo" id="modo">
                <label>Matrícula</label>
                <input type="text" name="matricula" id="matricula" required>
                <label>Rol</label>
                <input type="text" name="rol" id="rol" required>
                <label>Carrera</label>
                <input type="text" name="carrera" id="carrera" required>
                <label>Contraseña</label>
                <input type="password" name="contrasena" id="contrasena">
                <button type="submit" class="agregar-btn">Guardar</button>
            </form>
        </div>
    </div>

    <script>
        function mostrarPopup(modo, matricula = '', rol = '', carrera = '') {
            document.getElementById('popup').style.display = 'block';
            document.getElementById('popup-form').action = modo === 'agregar' ? 'guardar_agregado.php' : 'guardar_actualizacion.php';
            document.getElementById('modo').value = modo;
            document.getElementById('matricula').value = matricula;
            document.getElementById('rol').value = rol;
            document.getElementById('carrera').value = carrera;
            document.getElementById('contrasena').value = '';
            document.getElementById('matricula').readOnly = (modo === 'actualizar');
        }

        function cerrarPopup() {
            document.getElementById('popup').style.display = 'none';
        }
    </script>

    <!-- ***************************MOSTRAR EL CONTENIDO DE CADA SECCION DEL MENU************* -->
    <script>
        function mostrarSeccion(seccion) {
            // Ocultar todas las secciones
            document.querySelectorAll("div[id^='seccion-']").forEach(div => div.style.display = "none");

            // Mostrar la sección seleccionada
            document.getElementById("seccion-" + seccion).style.display = "block";

            // Ocultar imagen del edificio
            const imagen = document.getElementById("imagen-edificio");
            if (imagen) {
                imagen.style.display = "none";
            }
        }
    </script>

    <!-- ***********************DESPLAZAR CONTENIDO CON EL MENU*************************** -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('mainContent');
            const logos = document.getElementById('logos');
            const logos3 = document.getElementById('header-title');
            const tablas7 = document.getElementById('seccion-admin');

            const tablas6 = document.getElementById('seccion-carreras');
            const tablas5 = document.getElementById('seccion-grupos');
            const tablas4 = document.getElementById('seccion-tutores');
            const tablas3 = document.getElementById('seccion-alumnos');
            const tablas2 = document.getElementById('seccion-reportes');
            const tablas1 = document.getElementById('seccion-mantenimiento');

            sidebar.classList.toggle('closed');
            content.classList.toggle('full');
            logos.classList.toggle('shifted');
            logos2.classList.toggle('shifted2');
            logos3.classList.toggle('shifted3');
            tablas7.classList.toggle('ocultar7');

            tablas6.classList.toggle('ocultar6');
            tablas5.classList.toggle('ocultar5');
            tablas4.classList.toggle('ocultar4');
            tablas3.classList.toggle('ocultar3');
            tablas2.classList.toggle('ocultar2');
            tablas1.classList.toggle('ocultar1');
        }

        function openSidebar() {
            document.getElementById('sidebar').classList.remove('closed');
            document.getElementById('mainContent').classList.remove('full');
            document.getElementById('logos').classList.add('shifted');
            document.getElementById('logos2').classList.add('shifted2');
            document.getElementById('header-title').classList.add('shifted3');
            document.getElementById('seccion-admin').classList.add('ocultar7');

            document.getElementById('seccion-carreras').classList.add('ocultar6');
            document.getElementById('seccion-grupos').classList.add('ocultar5');
            document.getElementById('seccion-tutores').classList.add('ocultar4');
            document.getElementById('seccion-alumnos').classList.add('ocultar3');
            document.getElementById('seccion-reportes').classList.add('ocultar2');
            document.getElementById('seccion-mantenimiento').classList.add('ocultar1');
        }
    </script>

    <!-- **************************************************************************************************** -->
    <br><br>

    <!-- Modal Agregar Administrador -->
    <div class="modal fade" id="modalAgregarAdmin" tabindex="-1" aria-labelledby="modalAgregarAdminLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarAdminLabel">Agregar Administrador</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form action="agregar_admin.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="contrasena" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="contrasena" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_rol" class="form-label">Rol</label>
                            <select class="form-select" name="id_rol" required>
                                <option value="1">Administrador</option>
                                <!-- <option value="2">Tutor</option> -->
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Carrera -->
    <div class="modal fade" id="modalAgregarCarrera" tabindex="-1" aria-labelledby="modalAgregarCarreraLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="agregar_carrera.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAgregarCarreraLabel">Agregar Nueva Carrera</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombreCarrera" class="form-label">Nombre de la carrera</label>
                            <input type="text" class="form-control" id="nombreCarrera" name="nombre" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Grupo -->
    <div class="modal fade" id="modalAgregarGrupos" tabindex="-1" aria-labelledby="modalAgregarGruposLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="agregar_grupo.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAgregarGruposLabel">Agregar Grupo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombreGrupo" class="form-label">Nombre del Grupo</label>
                            <input type="text" class="form-control" id="nombreGrupo" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="carreraSelect" class="form-label">Selecciona la Carrera</label>
                            <select class="form-select" id="carreraSelect" name="carrera_id" required>
                                <?php
                                include '../conexion.php';
                                $query = "SELECT id, nombre FROM carreras ORDER BY nombre";
                                $result = $conn->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['id']}'>" . htmlspecialchars($row['nombre']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="turnoSelect" class="form-label">Turno</label>
                            <select class="form-select" id="turnoSelect" name="turno" required>
                                <option value="">Selecciona un turno</option>
                                <option value="Matutino">Matutino</option>
                                <option value="Vespertino">Vespertino</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- AJAX for Assign Groups modal and SweetAlert response -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('click', function (e) {
            if (e.target && e.target.matches('.btn-asignar, .btn-asignar *')) {
                // find the button element
                var btn = e.target.closest('.btn-asignar');
                if (!btn) return;
                var tutorId = btn.getAttribute('data-id');
                var nombre = btn.getAttribute('data-nombre') || '';
                // load modal HTML
                fetch('asignar_grupos_modal.php?id=' + encodeURIComponent(tutorId) + '&nombre=' + encodeURIComponent(nombre))
                    .then(r => r.text())
                    .then(html => {
                        var container = document.getElementById('modalContainer');
                        container.innerHTML = html;
                        // show bootstrap modal (assumes bootstrap is loaded in page)
                        var modalEl = container.querySelector('.modal');
                        if (modalEl) {
                            var modal = new bootstrap.Modal(modalEl);
                            modal.show();
                        }
                    });
            }
        });

        // Delegate submit for dynamic form with id formAsignar
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form && form.id === 'formAsignar') {
                e.preventDefault();
                var formData = new FormData(form);
                fetch('asignar_grupos.php', { method: 'POST', body: formData })
                    .then(r => r.text())
                    .then(text => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Grupos asignados',
                            text: text,
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            willClose: () => {
                                // remove modal from DOM after closing
                                var container = document.getElementById('modalContainer');
                                if (container) container.innerHTML = '';
                            }
                        });
                        // hide bootstrap modal if present
                        var modalEl = document.querySelector('.modal.show');
                        if (modalEl) {
                            var modalInstance = bootstrap.Modal.getInstance(modalEl);
                            if (modalInstance) modalInstance.hide();
                        }
                    }).catch(err => {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo asignar los grupos.' });
                    });
            }
        });
    </script>

    <!-- ***********************AGREGAR ALUMNO*************************** -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function cargarGrupos(carreraSelectId, turnoSelectId, grupoSelectId) {
                let carreraId = document.getElementById(carreraSelectId).value;
                let turno = document.getElementById(turnoSelectId).value;
                let grupoSelect = document.getElementById(grupoSelectId);

                if (carreraId && turno) {
                    fetch("get_grupos.php?carrera_id=" + carreraId + "&turno=" + turno)
                        .then(response => response.json())
                        .then(data => {
                            grupoSelect.innerHTML = '<option value="">Selecciona un grupo</option>';
                            data.forEach(grupo => {
                                grupoSelect.innerHTML += `<option value="${grupo.id}">${grupo.nombre}</option>`;
                            });
                        })
                        .catch(error => console.error("Error:", error));
                } else {
                    grupoSelect.innerHTML = '<option value="">Selecciona un grupo</option>';
                }
            }

            // Evento para el select de Carrera
            document.getElementById("carreraSelectNuevo").addEventListener("change", function () {
                cargarGrupos("carreraSelectNuevo", "turnoSelectNuevo", "grupoSelectNuevo");
            });

            // Evento para el select de Turno
            document.getElementById("turnoSelectNuevo").addEventListener("change", function () {
                cargarGrupos("carreraSelectNuevo", "turnoSelectNuevo", "grupoSelectNuevo");
            });
        });
    </script>

    <!-- ***********************CAMBIO DE CARRERA*************************** -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.carrera-select, .turno-select').forEach(function (select) {
                select.addEventListener('change', function () {
                    const parent = this.closest('.modal-body');
                    const carreraSelect = parent.querySelector('.carrera-select');
                    const turnoSelect = parent.querySelector('.turno-select');
                    const grupoSelect = parent.querySelector('.form-select[name="nuevo_grupo"]');

                    const carreraId = carreraSelect.value;
                    const turno = turnoSelect.value;

                    if (carreraId && turno) {
                        fetch(`get_grupos.php?carrera_id=${carreraId}&turno=${turno}`)
                            .then(res => res.json())
                            .then(data => {
                                grupoSelect.innerHTML = '<option value="">Selecciona un grupo</option>';
                                data.forEach(grupo => {
                                    grupoSelect.innerHTML += `<option value="${grupo.id}">${grupo.nombre}</option>`;
                                });
                            });
                    } else {
                        grupoSelect.innerHTML = '<option value="">Selecciona un grupo</option>';
                    }
                });
            });
        });
    </script>

    <!-- ***********************TEST AUTOESTIMA*************************** -->
    <script>
        // Cargar carreras al iniciar
        fetch("get_carreras.php")
            .then(res => res.json())
            .then(data => {
                let select = document.getElementById("carrera");
                data.forEach(c => {
                    let option = document.createElement("option");
                    option.value = c.id;
                    option.textContent = c.nombre;
                    select.appendChild(option);
                });
            });

        // Cuando cambie carrera, cargar grupos
        document.getElementById("carrera").addEventListener("change", function () {
            let carreraId = this.value;
            fetch("get_grupos2.php?carrera_id=" + carreraId)
                .then(res => res.json())
                .then(data => {
                    let select = document.getElementById("grupo");
                    select.innerHTML = ""; // limpiar
                    data.forEach(g => {
                        let option = document.createElement("option");
                        option.value = g.id;
                        option.textContent = g.nombre;
                        select.appendChild(option);
                    });
                });
        });

        // Consultar alumnos al dar clic
        document.getElementById("btnConsultar").addEventListener("click", function () {
            let carreraId = document.getElementById("carrera").value;
            let grupoId = document.getElementById("grupo").value;

            fetch(`get_alumnos.php?carrera_id=${carreraId}&grupo_id=${grupoId}`)
                .then(res => res.json())
                .then(data => {
                    let html = `
                <table border='1' cellpadding='5'>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Acción</th>
                    </tr>
            `;
                    data.forEach(a => {
                        html += `<tr>
                            <td>${a.matricula}</td>
                            <td>${a.nombre} ${a.apellido_paterno} ${a.apellido_materno}</td>
                            <td>
                                <button onclick="generarReporte('${a.matricula}', '${a.apellido_paterno} ${a.apellido_materno} ${a.nombre}')">
                                    Generar Reporte
                                </button>
                            </td>
                        </tr>`;
                    });

                    html += "</table>";
                    document.getElementById("contenido-reportes").innerHTML = html;
                });
        });
        function generarReporte(matricula, nombre) {
            fetch(`resultado_autoestima.php?matricula=${matricula}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById("nombreAlumno").textContent = nombre;
                    document.getElementById("mensajeReporte").textContent = data.mensaje;
                    document.getElementById("modalReporte").style.display = "flex";
                })
                .catch(err => {
                    document.getElementById("nombreAlumno").textContent = "";
                    document.getElementById("mensajeReporte").textContent = "Error al generar el reporte.";
                    document.getElementById("modalReporte").style.display = "flex";
                });
        }

        function cerrarModal() {
            document.getElementById("modalReporte").style.display = "none";
        }
    </script>

    <!-- Modal -->
    <div id="modalReporte" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
        <div style="background:#fff; padding:20px; border-radius:10px; width:400px;">
            <h3 style="text-align:center;">Reporte de Autoestima</h3>
            <p id="nombreAlumno" style="text-align:center; font-weight:bold; margin-bottom:15px;"></p>
            <p id="mensajeReporte" style="text-align:justify;"></p>
            <button onclick="cerrarModal()" style="display:block; margin:20px auto 0 auto;">Cerrar</button>
        </div>
    </div>

    <!-- ***********************MANTENIMIENTO*************************** -->
    <script>
        function buscarAlumnos(matricula, grupo) {
            let formData = new FormData();
            formData.append("matricula", matricula);
            formData.append("grupo", grupo);

            fetch("consulta_mantenimiento.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.text())
                .then(data => {
                    document.getElementById("resultadoMantenimiento").innerHTML = data;

                    // Detectar botón eliminar después de cargar resultados
                    let btnEliminar = document.getElementById("btnEliminarTodos");
                    if (btnEliminar) {
                        btnEliminar.addEventListener("click", function () {
                            if (confirm("¿Seguro que quieres eliminar todos los alumnos filtrados?")) {
                                let fd = new FormData();
                                fd.append("accion", "eliminar");
                                fd.append("matricula", matricula);
                                fd.append("grupo", grupo);

                                fetch("consulta_mantenimiento.php", {
                                    method: "POST",
                                    body: fd
                                })
                                    .then(res => res.text())
                                    .then(resp => {
                                        if (resp.trim() === "ok") {
                                            alert("Alumnos eliminados correctamente.");
                                            buscarAlumnos(matricula, grupo); // vuelve a buscar
                                        } else {
                                            alert("Error al eliminar.");
                                        }
                                    });
                            }
                        });
                    }
                })
                .catch(err => console.error("Error:", err));
        }

        document.getElementById("formMantenimiento").addEventListener("submit", function (e) {
            e.preventDefault();
            let matricula = document.getElementById("matricula").value;
            let grupo = document.getElementById("grupo").value;
            buscarAlumnos(matricula, grupo);
        });
    </script>

    <!-- ***********************SweetAlert CREAR, EDITAR Y ELIMINAR*************************** -->
    <!-- **ADMIN** -->
    <?php if (isset($_GET['mensaje'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if ($_GET['mensaje'] === 'admin_agregado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Administrador agregado.',
                    text: 'El administrador ha sido agregado correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'admin_no_agregado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Error.',
                    text: 'El administrador no se ha agregado!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'admin_actualizado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Administrador actualizado.',
                    text: 'El administrador ha sido actualizado correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'admin_error_actualizar'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error.',
                    text: 'El administrador no ha sido actualizado.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'admin_eliminado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Administrador eliminado.',
                    text: 'El administrador ha sido eliminado!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'admin_error_eliminar'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error.',
                    text: 'El administrador no ha sido eliminado!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php endif; ?>
        </script>
    <?php endif; ?>
    <!-- **CARRERA** -->
    <?php if (isset($_GET['mensaje'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if ($_GET['mensaje'] === 'carrera_agregada'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Carrera agregada.',
                    text: 'La carrera ha sido agregada correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'carrera_actualizada'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Carrera actualizada.',
                    text: 'La carrera ha sido actualizada correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'carrera_eliminada'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Carrera eliminada.',
                    text: 'La carrera ha sido eliminada correctamente!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'carrera_error_eliminar'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error.',
                    text: 'La carrera no ha sido eliminada!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'carrera_error_dependencias'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error.',
                    text: 'No se puede eliminar la carrera porque está asociada a uno o más grupos!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php endif; ?>
        </script>
    <?php endif; ?>
    <!-- **TUTOR** -->
    <?php if (isset($_GET['mensaje'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if ($_GET['mensaje'] === 'grupos_asignados'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Grupos asignados.',
                    text: 'Los grupos han sido actualizados correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'actualizado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Tutor actualizado.',
                    text: 'Los datos del tutor han sido actualizados correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'eliminado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Tutor eliminado.',
                    text: 'El tutor fue eliminado correctamente!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php endif; ?>
        </script>
    <?php endif; ?>
    <!-- **GRUPO** -->
    <?php if (isset($_GET['mensaje'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if ($_GET['mensaje'] === 'grupo_agregado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Grupo agregado.',
                    text: 'El grupo se ha agregado correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'grupo_actualizado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Grupo actualizado.',
                    text: 'El grupo se ha actualizado correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'grupo_eliminado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Grupo eliminado.',
                    text: 'El grupo se ha eliminado correctamente!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'error_eliminar_grupo'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al eliminar el grupo!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'error_dependencias_grupo'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Error',
                    text: 'No se puede eliminar el grupo porque está asignado a uno o más tutores.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php endif; ?>
        </script>
    <?php endif; ?>
    <!-- **ALUMNO** -->
    <?php if (isset($_GET['mensaje'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if ($_GET['mensaje'] === 'alumno_agregado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Alumno agregado.',
                    text: 'El alumno ha sido agregado correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'alumno_no_agregado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'error',
                    title: 'Alumno no agregado.',
                    text: 'La matricula ya existe!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'cambio_carrera'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Cambio de carrera y grupo.',
                    text: 'Carrera y grupo actualizados correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'alumno_actualizado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Alumno actualizado.',
                    text: 'El alumno ha sido actualizado correctamente.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php elseif ($_GET['mensaje'] === 'alumno_eliminado'): ?>
                Swal.fire({
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'success',
                    title: 'Alumno eliminado',
                    text: 'El alumno ha sido eliminado correctamente!!.',
                    confirmButtonText: `<a class='btn btn-sm' style='color:white; background-color: #8a1538; width: 100px; height: 30px; margin-left:10px' href="panel.php">Ok!</a>`,
                    confirmButtonColor: '#ffffffff'
                });
            <?php endif; ?>
        </script>
    <?php endif; ?>

    <!-- Modal Bootstrap -->
    <div class="modal fade" id="modalAutoestima" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Resultado Test de Autoestima</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="contenidoAutoestima">
                    Cargando...
                </div>
            </div>
        </div>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>