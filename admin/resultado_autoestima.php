<?php
include("../conexion.php");

header('Content-Type: application/json');

$response = ["status" => "error", "mensaje" => ""];

if (isset($_GET['matricula'])) {
    $matricula = $_GET['matricula'];

    $query = "SELECT * FROM test_autoestima WHERE matricula = '$matricula'";
    $result = $conn->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        $respuestas = [
            $row['p1'], $row['p2'], $row['p3'], $row['p4'], $row['p5'],
            $row['p6'], $row['p7'], $row['p8'], $row['p9'], $row['p10']
        ];

        $conteo = array_count_values($respuestas);
        arsort($conteo);
        $mayoria = array_key_first($conteo);

        $mensaje = "";
        if ($mayoria == 2) {
            $mensaje = "Tienes un nivel algo bajo de autoestima y se nota en la valoración que haces
de ti mismo, de tu trabajo y de tu fortuna en la vida. Una de las razones por las que percibimos
más las cosas negativas es que estas son más destacables que las positivas. En la escuela o
de niños en casa, siempre nos regañaban por lo malo pero se olvidaban de felicitamos por lo
bueno. Para elevar el nivel de nuestra autoestima es necesario aceptarse tal como uno es y
valorar más lo que somos y lo que tenemos. A veces puede parecer difícil, pero si practicas
unos minutos diarios a pensar en las cosas positivas que tienes, irás poco a poco queriéndote
más.";
        } elseif ($mayoria == 1) {
            $mensaje = "Tu nivel de autoestima es suficiente pero más a menudo de lo que te gustaría,
te falla y te abandona. Los sucesos negativos que nos pasan absorben más nuestros sentidos
pues son más desagradables que las cosas positivas, por ello les damos más importancia de
la que merecen y no nos fijamos en lo bueno con igual intensidad. Todas las personas
tenemos cosas positivas y todos cometemos errores o tenemos días flojos. La clave está en
darle a cada cosa el justo valor que tiene, ver los errores como maneras de aprendizaje y
reconocer las cosas buenas que poseemos. También podemos aprender a queremos a nosotros
mismos cuidándonos con más mimo y dándonos gustos.";
        } elseif ($mayoria == 3) {
            $mensaje = "Tu nivel de autoestima es muy bueno, sabes dar a las cosas el valor que merecen,
reconoces lo bueno y no te dejas amilanar fácilmente por las adversidades. Eres una persona
sensata y realista que tiene confianza en sí misma, tus objetivos no son irrealizables y te gusta
luchar para conseguirlos. Has aprendido que las cosas no salen siempre como quieres ni
cuando quieres, que todo requiere un esfuerzo y que es normal equivocarse. Cuando tienes un
error procuras aprender lo que este te enseña y a evitarlo en futuras ocasiones. Un buen nivel
de autoestima nos hace tener más ganas de luchar por las cosas, nos ayuda a no desistir en nuestro empeño 
de lograr algo y hace que la vida nos sea más amable y agradable.
";
        } elseif ($mayoria == 4) {
            $mensaje = "Tienes un alto nivel de autoestima y mucha confianza y seguridad en ti mismo.
Ambos sentimientos son muy positivos y necesarios para conseguir mucho más de lo que nos
proponemos, sin embargo, es preciso ser cautelosos. Al igual que una baja autoestima, un
exceso de esta puede hacernos perder la objetividad de nuestras acciones, hacernos creer
demasiado buenos en algo, y si sobreviene una decepción o un fracaso, hacernos sufrir más
de lo razonable. También si nos creemos demasiado especiales podemos hacer daño a los
demás minusvalorando su esfuerzo o no apreciándolo en lo que vale. Siempre conviene tener
una dosis de modestia.";
        }

        $response = ["status" => "ok", "mensaje" => $mensaje];
    } else {
        $response = ["status" => "error", "mensaje" => "Este alumno no ha contestado el test."];
    }
} else {
    $response = ["status" => "error", "mensaje" => "No se recibió matrícula."];
}

echo json_encode($response);
