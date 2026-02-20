<?php
require('../conexion.php');
require('fpdf.php');

class PDF extends FPDF {
    function Header() {
        // Encabezado vacío (lo dibujamos manual en el loop)
    }
    function Footer() {
        // Pie vacío (lo dibujamos manual en el loop)
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Márgenes y ancho de columnas
$margenIzq = 20;
$colTutor = 90;
$colGrupo = 90;

// Obtener carreras
$sql_carreras = "SELECT id, nombre FROM carreras";
$result_carreras = mysqli_query($conn, $sql_carreras);

while ($carrera = mysqli_fetch_assoc($result_carreras)) {
    $id_carrera = $carrera['id'];

    // Altura mínima necesaria para título + encabezados + una fila
    $alturaNecesaria = 40;
    if ($pdf->GetY() + $alturaNecesaria > 260) {
        $pdf->AddPage();
        $pdf->Image('../img/logos.png', -20, 4, 250); 
        $pdf->Image('../img/pie.png', -20, 275, 250);
        $pdf->Ln(1); // margen superior extra
    }

    // Logos en cada página
    $pdf->Image('../img/logos.png', -20, 4, 250); 
    $pdf->Image('../img/pie.png', -20, 275, 250); 
    $pdf->Ln(30);

    // Título de carrera
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 5, utf8_decode($carrera['nombre']), 0, 1, 'C');
    $pdf->Ln(5);

    // Encabezado de tabla
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($margenIzq);
    $pdf->Cell($colTutor, 8, 'Tutor', 1, 0, 'C');
    $pdf->Cell($colGrupo, 8, 'Grupo Asignado', 1, 1, 'C');

    // Consulta tutores y grupos (agrupados con GROUP_CONCAT)
    $sql = "SELECT CONCAT(t.nombre, ' ', t.ap_paterno, ' ', t.ap_materno) AS tutor,
                   GROUP_CONCAT(g.nombre ORDER BY g.nombre SEPARATOR ', ') AS grupo
            FROM tutores t
            INNER JOIN tutor_grupo tg ON t.id = tg.tutor_id
            INNER JOIN grupos g ON tg.grupo_id = g.id
            WHERE g.carrera_id = $id_carrera
            GROUP BY t.id
            ORDER BY tutor";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $alturaFila = 8;

            // Verificar espacio antes de imprimir fila
            if ($pdf->GetY() + $alturaFila > 260) {
                $pdf->AddPage();
                $pdf->Image('../img/logos.png', -20, 4, 250); 
                $pdf->Image('../img/pie.png', -20, 275, 250); 
                $pdf->Ln(35);

                // Reimprimir título y encabezado de tabla
                $pdf->SetFont('Arial', 'B', 14);
                $pdf->Cell(0, 5, utf8_decode($carrera['nombre']), 0, 1, 'C');
                $pdf->Ln(5); // salto después del título
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->SetX($margenIzq);
                $pdf->Cell($colTutor, 8, 'Tutor', 1, 0, 'C');
                $pdf->Cell($colGrupo, 8, 'Grupo Asignado', 1, 1, 'C');
            }

            // Dibujar fila
            $pdf->SetFont('Arial', '', 12);
            $pdf->SetX($margenIzq);
            $pdf->Cell($colTutor, $alturaFila, utf8_decode($row['tutor']), 1, 0, 'L');
            $pdf->Cell($colGrupo, $alturaFila, utf8_decode($row['grupo']), 1, 1, 'C');
        }
    } else {
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetX($margenIzq);
        $pdf->Cell($colTutor + $colGrupo, 8, utf8_decode('No hay tutores ni grupos asignados'), 1, 1, 'C');
    }

    $pdf->Ln(-20); // salto después de terminar una tabla
}

$pdf->Output();
?>
