<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include '../conexion.php';
}
if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 1) exit();

$tutor_id = $_GET['id'] ?? null;
if (!$tutor_id):
?>
<div class="modal-header">
    <h5 class="modal-title text-danger">Error</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <p>ID de tutor no especificado.</p>
</div>
<?php endif; ?>

<?php
$res = $conn->prepare("SELECT nombre FROM tutores WHERE id = ?");
$res->bind_param("i", $tutor_id);
$res->execute();
$tutor = $res->get_result()->fetch_assoc();
$tutor_nombre = $tutor['nombre'] ?? '';
$res->close();

// Carreras del tutor
$carreras_stmt = $conn->prepare("SELECT carrera_id FROM tutor_carreras WHERE tutor_id = ?");
$carreras_stmt->bind_param("i", $tutor_id);
$carreras_stmt->execute();
$carreras_result = $carreras_stmt->get_result();
$carr_ids = [];
while ($row = $carreras_result->fetch_assoc()) {
    $carr_ids[] = $row['carrera_id'];
}
$carreras_stmt->close();

// Grupos ocupados
$grupos_ocupados = [];
$ocupados_query = $conn->query("SELECT grupo_id FROM tutor_grupo WHERE tutor_id != $tutor_id");
while ($row = $ocupados_query->fetch_assoc()) {
    $grupos_ocupados[] = $row['grupo_id'];
}

// Grupos ya asignados a este tutor
$asignados_result = $conn->query("SELECT grupo_id FROM tutor_grupo WHERE tutor_id = $tutor_id");
$grupos_asignados = [];
while ($row = $asignados_result->fetch_assoc()) {
    $grupos_asignados[] = $row['grupo_id'];
}

// Obtener grupos disponibles
$resultado_grupos = [];
if (!empty($carr_ids)) {
    $grupos_stmt = $conn->prepare("SELECT id, nombre FROM grupos WHERE carrera_id = ?");
    foreach ($carr_ids as $cid) {
        $grupos_stmt->bind_param("i", $cid);
        $grupos_stmt->execute();
        $resg = $grupos_stmt->get_result();
        while ($g = $resg->fetch_assoc()) {
            if (!in_array($g['id'], $grupos_ocupados) || in_array($g['id'], $grupos_asignados)) {
                $resultado_grupos[] = $g;
            }
        }
    }
    $grupos_stmt->close();
}
?>

<div class="modal-header">
    <h5 class="modal-title">Asignar Grupos a <?php echo htmlspecialchars($tutor_nombre); ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <form method="POST" action="asignar_grupos.php">
        <input type="hidden" name="tutor_id" value="<?php echo $tutor_id; ?>">
        <?php if (count($resultado_grupos) === 0): ?>
            <div class="alert alert-warning text-center w-100">
                No hay grupos disponibles para asignar.
            </div>
        <?php else: ?>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($resultado_grupos as $grupo): ?>
                <?php
                    $checked = in_array($grupo['id'], $grupos_asignados);
                    $activeClass = $checked ? ' active' : '';
                ?>
                <input type="checkbox" class="btn-check" id="grupo-<?php echo $grupo['id']; ?>" name="grupos[]" value="<?php echo $grupo['id']; ?>" autocomplete="off" <?php echo $checked ? 'checked' : ''; ?>>
                <label class="btn grupo-toggle<?php echo $activeClass; ?>" for="grupo-<?php echo $grupo['id']; ?>">
                    <?php echo htmlspecialchars($grupo['nombre']); ?>
                </label>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-success px-4">Guardar</button>
        </div>
    </form>
</div>

<style>
.btn.grupo-toggle {
    display: inline-block;
    border: 2px solid #8a1538;
    color: #8a1538;
    background-color: white;
    padding: 0.6rem 1.2rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.25s ease-in-out;
    text-align: center;
    min-width: 100px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}
.btn.grupo-toggle:hover {
    background-color: #8a1538;
    color: white;
    transform: scale(1.05);
}
.btn-check:checked + .grupo-toggle {
    background-color: #8a1538;
    color: white;
    border-color: #8a1538;
    box-shadow: 0 4px 10px rgba(138, 21, 56, 0.4);
}
</style>
