<?php
session_start();
if (isset($_GET['matricula'])) {
    $_SESSION['matricula'] = $_GET['matricula'];
}
if (isset($_GET['carrera'])) {
    $_SESSION['carrera'] = $_GET['carrera'];
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tutorías - TESOEM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        :root {
            --red: #8a1538;
        }

        .formulario {
            display: none;
            margin-top: 20px;
        }

        .botonera button {
            margin: 5px;
            padding: 10px 15px;
            background-color: var(--red);
            color: white;
            border: none;
            cursor: pointer;
        }

        .botonera button:hover {
            background-color: #a3203b;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 5px;
            margin-top: 3px;
            font-size: 1.2rem;
        }

        table input,
        table select {
            padding: 5px;
            font-size: 0.9rem;
            box-sizing: border-box;
        }

        @media screen and (max-width: 768px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                padding: 10px;
            }

            td {
                display: flex;
                justify-content: space-between;
                padding: 5px;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
            }

            td:first-child {
                font-weight: bold;
            }
        }

        .container {
            padding: 10px;
        }

        .formulario label {
            font-size: 1rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            font-size: 1.2rem;
            padding: 8px;
            margin-top: 5px;
        }

        @media screen and (max-width: 768px) {
            .header-title {
                font-size: 0.9rem;
                text-align: center;
                padding: 5px;
            }

            .subheader {
                font-size: 1.2rem;
                text-align: center;
            }

            .botonera {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .botonera button {
                width: 90%;
                font-size: 1.2rem;
                padding: 3px 10px;
            }

            .formulario h3,
            h3 {
                font-size: 1.2rem;
            }

            .back-button {
                display: block;
                width: 50%;
                text-align: center;
                margin-top: 20px;
                font-size: 1.2rem;
            }
        }

        .subtab-nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 10px;
        }

        .subtablink {
            padding: 8px 12px;
            margin: 2px;
            background-color: #ddd;
            border: none;
            cursor: pointer;
        }

        .subtablink.active {
            background-color: #555;
            color: white;
        }

        .subtab-content {
            padding: 10px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            font-size: 1.2rem;
            padding: 6px;
            margin-top: 4px;
        }

        form {
            max-width: 1000px;
            margin: auto;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            font-size: 1.2rem;
            padding: 4px;
            margin-top: 3px;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            font-size: 1.2rem;
            padding: 2px 4px;
            margin-top: 2px;
            line-height: 1;
        }

        form {
            width: 1200px;
            margin: auto;
        }

        /*Tammaño de txt contenido inputs*/
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            font-size: 1.1em !important;
            padding: 2px 4px !important;
            margin-top: 2px !important;
            line-height: 1.1;
        }

        form {
            max-width: 1400px !important;
            margin: auto;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .container,
        form {
            padding: 10px;
            margin: auto;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            font-size: 0.9rem;
            padding: 6px 8px;
            width: 100%;
            box-sizing: border-box;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            font-size: 1rem;
            border-collapse: collapse;
        }

        table input,
        table select {
            font-size: 0.85rem;
            padding: 4px;
            width: 100%;
            box-sizing: border-box;
        }

        th,
        td {
            padding: 4px;
            text-align: left;
        }

        .tab-nav,
        .subtab-nav {
            flex-wrap: wrap;
            gap: 4px;
            margin: 10px 0;
            justify-content: center;
        }

        /*Tammaño de txt pestañas*/
        .tablink,
        .subtablink {
            padding: 8px 12px;
            font-size: 1rem;
        }

        /***************************** Estilo RADIO *****************************/
        .button-style input[type="radio"] {
            display: none;
        }

        .button-style label {
            display: inline-block;
            padding: 12px 17px;
            margin: 5px;
            border: none;
            background-color: #e0e0e0;
            color: #333;
            border-radius: 10px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button-style input[type="radio"]:checked+label {
            background-color: var(--red);
            color: white;
        }

        @media screen and (max-width: 768px) {

            h1,
            h3,
            h3 {
                font-size: 1rem;
            }

            label {
                font-size: 0.75rem;
            }

            .tablink,
            .subtablink {
                font-size: 0.75rem;
                padding: 6px 10px;
            }

            table {
                font-size: 0.75rem;
            }
        }

        /* Tabla responsive en móviles */
        @media screen and (max-width: 768px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                padding: 10px;
            }

            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 6px 10px;
                font-size: 0.85rem;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                width: 45%;
                flex-shrink: 0;
            }

            input,
            select,
            textarea {
                width: 100%;
                font-size: 0.9rem;
            }
        }

        /*********************** Inputs DATE *****************************/

        /* Estilo de borde inferior solamente */
        .underline input[type="date"] {
            border: none;
            border-bottom: 2px solid #4bb53f;
            border-radius: 0;
        }

        .underline input[type="date"]:focus {
            border-bottom-color: #ff4081;
            outline: none;
        }

        /*********************** Inputs *****************************/

        @media screen and (max-width: 768px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                padding: 10px;
                background-color: #f9f9f9;
            }

            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 10px;
                font-size: 0.9rem;
                border-bottom: 1px solid #eaeaea;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                flex: 1 1 50%;
                padding-right: 10px;
            }

            td:last-child {
                border-bottom: none;
            }

            table input,
            table select {
                width: 100%;
                font-size: 1rem;
            }
        }




        @media screen and (max-width: 768px) {

            /* Mostrar nuevamente el contenido del Formulario 2 y convertirlo a formato vertical */
            #form2 table,
            #form2 thead,
            #form2 tbody,
            #form2 tr,
            #form2 td,
            #form2 th {
                display: block !important;
                width: 100%;
            }

            #form2 thead {
                display: none !important;
            }

            #form2 tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                padding: 10px;
                background-color: #f9f9f9;
                border-radius: 8px;
            }

            #form2 td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 10px;
                font-size: 0.9rem;
                border-bottom: 1px solid #eaeaea;
                box-sizing: border-box;
            }

            #form2 td::before {
                content: attr(data-label);
                font-weight: bold;
                flex: 1 1 48%;
                padding-right: 10px;
            }

            #form2 td:last-child {
                border-bottom: none;
            }

            /* Asegurar inputs y selects usen 100% de ancho */
            #form2 table input,
            #form2 table select {
                width: 100%;
                font-size: 1rem;
            }
        }


        /* === Formulario 2: quitar tabla en móviles y mostrar contenido de forma vertical === */
        @media screen and (max-width: 768px) {

            #form2 table,
            #form2 thead {
                display: none !important;
                /* Oculta tabla y encabezados */
            }

            #form2 .mobile-qblock {
                display: block;
                margin-bottom: 20px;
                background: #f9f9f9;
                padding: 15px;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            #form2 .mobile-qblock p {
                font-weight: bold;
                margin-bottom: 10px;
            }

            #form2 .mobile-qblock label {
                display: block;
                margin: 5px 0;
                font-weight: normal;
            }

            #form2 .mobile-qblock .button-style {
                margin-top: 10px;
            }
        }

        /* Oculta bloques móviles en escritorio */
        @media screen and (min-width: 769px) {
            #form2 .mobile-qblock {
                display: none;
            }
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

    <div class="container">
        <div class="botonera" style="text-align: center">
            <button onclick="mostrarFormulario('form1')">
                Formulario 1
            </button>
            <button onclick="mostrarFormulario('form2')">
                Formulario 2
            </button>
        </div>
        <?php
        $grupo_id = isset($_GET['grupo_id']) ? $_GET['grupo_id'] : '';
        ?>
        <div class="formulario" id="form1" style="display: block">
            <h3 style="text-align: center;">
                Formulario 1
            </h3>
            <div class="subtab-nav">
                <button class="subtablink" onclick="mostrarSubtab('datos_personales', this)" type="button">
                    Datos
                    Personales
                </button>
                <button class="subtablink" onclick="mostrarSubtab('datos_familiares', this)" type="button">
                    Datos
                    Familiares
                </button>
                <button class="subtablink" onclick="mostrarSubtab('datos_academicos', this)" type="button">
                    Datos
                    Acad&eacute;micos
                </button>
                <button class="subtablink" onclick="mostrarSubtab('datos_medicos', this)" type="button">
                    Datos
                    Medicos
                </button>
                <button class="subtablink" onclick="mostrarSubtab('caracteristicas_personales', this)" type="button">
                    Caract. Personales
                </button>
            </div>
            <form action="guardar_datos_personales.php" method="POST">
                <div class="subtab-content" id="datos_personales" style="display: block">
                    <input type="hidden" name="grupo_id" value="<?php echo $_GET['grupo_id']; ?>">
                    <h3>
                        ESTADO DEL ALUMNO.
                    </h3>
                    <input type="hidden" name="matricula" value="<?php echo $_SESSION['matricula']; ?>">
                    <label>
                        Nombre:
                        <input name="nombre" type="text" required />
                    </label>
                    <label>
                        Estatura:
                        <input name="estatura" type="text" required />
                    </label>
                    <input type="hidden" name="carrera" value="<?php echo $_SESSION['carrera']; ?>">
                    <label>
                        Peso:
                        <input name="peso" type="text" required />
                    </label>
                    <div class="underline">
                        <label for="fecha_nacimiento">
                            Fecha de Nacimiento:
                        </label>
                        <input id="fecha_nacimiento" name="fecha_nacimiento" type="date" required />
                    </div>
                    <label>
                        Sexo:
                    </label>
                    <div class="button-style">
                        <input checked="" id="btn1" name="sexo" type="radio" value="Masculino" />
                        <label for="btn1">
                            Masculino
                        </label>
                        <input id="btn2" name="sexo" type="radio" value="Femenino" />
                        <label for="btn2">
                            Femenino
                        </label>
                    </div>
                    <label>
                        Edad:
                        <input name="edad" type="number" required />
                    </label>
                    <label>
                        Estado civil:
                    </label>
                    <select id="EstadoCivil" name="estado_civil" required>
                        <!-- <option disabled select>Seleccionar</option> -->
                        <option value="">
                            Seleccionar
                        </option>
                        <option value="Casado">
                            Casado
                        </option>
                        <option value="Soltero">
                            Soltero
                        </option>
                        <option value="Otro">
                            Otro
                        </option>
                    </select>
                    <label>
                        &iquest;Trabaja?:
                    </label>
                    <div class="button-style">
                        <input checked="" id="btn3" name="trabaja" type="radio" value="Si" />
                        <label for="btn3">
                            Si
                        </label>
                        <input id="btn4" name="trabaja" type="radio" value="No" />
                        <label for="btn4">
                            No
                        </label>
                    </div>
                    <label>
                        Lugar de Nacimiento:
                        <input name="lugar_nacimiento" type="text" required />
                    </label>
                    <label>
                        Domicilio Actual:
                        <input name="domicilio_actual" type="text" required />
                    </label>
                    <label>
                        Tel&eacute;fono:
                        <input name="telefono" type="text" required />
                    </label>
                    <label>
                        C&oacute;digo Postal:
                        <input name="cp" type="text" required />
                    </label>
                    <label>
                        Email:
                        <input name="email" type="email" required />
                    </label>
                    <button style="margin-top: 20px; background-color: #4caf50; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="submit">
                        Guardar Datos Personales
                    </button>
                    <a href="consultar_alumnos.php?grupo_id=<?php echo $grupo_id; ?>" style="margin-top: 20px; margin-left: 20px; background-color: #5f5f5fff; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                        Volver a lista de alumnos
                    </a>
                </div>
            </form>
            <form action="guardar_datos_familiares.php" method="POST">
                <div class="subtab-content" id="datos_familiares" style="display: none">
                    <input type="hidden" name="grupo_id" value="<?php echo $_GET['grupo_id']; ?>">
                    <input type="hidden" name="matricula" value="<?php echo $_SESSION['matricula']; ?>">
                    <label>
                        Tipo de Vivienda:
                    </label>
                    <div class="button-style">
                        <input checked="" id="btn5" name="vivienda" type="radio" value="Casa" />
                        <label for="btn5">
                            Casa
                        </label>
                        <input id="btn6" name="vivienda" type="radio" value="Departamento" />
                        <label for="btn6">
                            Departamento
                        </label>
                    </div>
                    <label>
                        &iquest;La casa o departamento es?:
                    </label>
                    <div class="button-style">
                        <input checked="" id="btn7" name="tipo" type="radio" value="Propia" />
                        <label for="btn7">
                            Propia
                        </label>
                        <input id="btn8" name="tipo" type="radio" value="Rentada" />
                        <label for="btn8">
                            Rentada
                        </label>
                        <input id="btn9" name="tipo" type="radio" value="Prestada" />
                        <label for="btn9">
                            Prestada
                        </label>
                        <input id="btn10" name="tipo" type="radio" value="Otro" />
                        <label for="btn10">
                            Otro
                        </label>
                    </div>
                    <label>
                        Especifique: *En caso que seleccionado "Otro"
                        <input name="tipo_otro" type="text" />
                    </label>
                    <label>
                        N&uacute;mero de personas con las que vives:
                        <input name="num_personas" type="number" required />
                    </label>
                    <label>
                        Parentesco:
                        <input name="parentesco" type="text" required />
                    </label>
                    <label>
                        Nombre del Padre:
                        <input name="nombre_padre" type="text" required />
                    </label>
                    <label>
                        Edad del Padre:
                        <input name="edad_padre" type="number" required />
                    </label>
                    <label>
                        &iquest;Trabaja el Padre?:
                    </label>
                    <div class="section button-style">
                        <input checked="" id="btn17" name="trabaja_padre" type="radio" value="Si" />
                        <label for="btn17">
                            Si
                        </label>
                        <input id="btn18" name="trabaja_padre" type="radio" value="No" />
                        <label for="btn18">
                            No
                        </label>
                    </div>
                    <label>
                        Profesi&oacute;n del Padre:
                        <input name="profesion_padre" type="text" required />
                    </label>
                    <label>
                        Tipo de Trabajo:
                        <input name="tipo_trabajo_padre" type="text" required />
                    </label>
                    <label>
                        Domicilio:
                        <input name="domicilio_padre" type="text" required />
                    </label>
                    <label>
                        Tel&eacute;fono:
                        <input name="telefono_padre" type="text" required />
                    </label>
                    <label>
                        Nombre de la Madre:
                        <input name="nombre_madre" type="text" required />
                    </label>
                    <label>
                        Profesi&oacute;n de la Madre:
                        <input name="profesion_madre" type="text" required />
                    </label>
                    <label>
                        Tipo de Trabajo:
                        <input name="tipo_trabajo_madre" type="text" required />
                    </label>
                    <label>
                        Domicilio:
                        <input name="domicilio_madre" type="text" required />
                    </label>
                    <label>
                        Tel&eacute;fono:
                        <input name="telefono_madre" type="text" required />
                    </label>
                    <h3>
                        Nombre de tus hermanos por edad (del mayor al menor incluy&eacute;ndote t&uacute;).
                    </h3>
                    <div style="overflow-x:auto;">
                        <table border="1" style="width:100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th>
                                        N.&ordm;
                                    </th>
                                    <th>
                                        Nombre
                                    </th>
                                    <th>
                                        Fecha de Nacimiento
                                    </th>
                                    <th>
                                        Sexo
                                    </th>
                                    <th>
                                        Estudios
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- 10 filas editables -->
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            1
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_1" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_1" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_1" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_1" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            2
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_2" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_2" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_2" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_2" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            3
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_3" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_3" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_3" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_3" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <!-- ... repetir hasta 10 ... -->
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            4
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_4" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_4" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_4" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_4" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <!-- del 5 al 10 -->
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            5
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_5" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_5" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_5" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_5" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            6
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_6" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_6" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_6" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_6" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            7
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_7" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_7" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_7" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            8
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_8" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_8" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_8" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_8" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            9
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_9" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_9" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_9" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_9" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="N.&ordm;">
                                        <center>
                                            10
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="nombre_10" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Fecha de Nacimiento">
                                        <input name="fecha_10" style="width:100%" type="date" />
                                    </td>
                                    <td data-label="Sexo">
                                        <select name="sexo_10" style="width:100%">
                                            <option value="">
                                                Selecciona
                                            </option>
                                            <option value="M">
                                                Masculino
                                            </option>
                                            <option value="F">
                                                Femenino
                                            </option>
                                        </select>
                                    </td>
                                    <td data-label="Estudios">
                                        <input name="estudios_10" style="width:100%" type="text" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h3>
                        Ingresos
                    </h3>
                    <label for="ingresos_familia">
                        &iquest;A cu&aacute;nto ascienden los ingresos mensuales de tu
                        familia?
                    </label>
                    <input name="ingresos_familia" style="width:100%; margin-bottom: 10px;" type="text" required />
                    <label for="ingresos_propios">
                        En caso de ser econ&oacute;micamente independiente &iquest;a
                        cu&aacute;nto asciende tu
                        ingreso?
                    </label>
                    <input name="ingresos_propios" style="width:100%; margin-bottom: 20px;" type="text" required />
                    <h3>
                        &Aacute;REAS DE INTEGRACI&Oacute;N.
                    </h3>
                    <div style="overflow-x:auto;">
                        <table border="1" style="width:100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th colspan="2">
                                        &Aacute;REA FAMILIAR
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;C&oacute;mo es la relaci&oacute;n con tu familia?
                                    </td>
                                    <td data-label="&iquest;C&oacute;mo es la relaci&oacute;n con tu familia?">
                                        <input name="relacion_familia" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;Existen dificultades?
                                    </td>
                                    <td data-label="&iquest;Existen dificultades?">
                                        <input name="dificultades_familia" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;De qu&eacute; tipo?
                                    </td>
                                    <td data-label="&iquest;De qu&eacute; tipo?">
                                        <input name="tipo_dificultades" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;Qu&eacute; actitud tienes con tu familia?
                                    </td>
                                    <td data-label="&iquest;Qu&eacute; actitud tienes con tu familia?">
                                        <input name="actitud_familia" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                            </tbody>
                            <thead>
                                <tr>
                                    <th colspan="2">
                                        EL PADRE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;C&oacute;mo te relacionas con tu Padre?
                                    </td>
                                    <td data-label="&iquest;C&oacute;mo te relacionas con tu Padre?">
                                        <input name="relacion_padre" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;Qu&eacute; actitud tienes hacia tu Padre?
                                    </td>
                                    <td data-label="&iquest;Qu&eacute; actitud tienes hacia tu Padre?">
                                        <input name="actitud_padre" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                            </tbody>
                            <thead>
                                <tr>
                                    <th colspan="2">
                                        LA MADRE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;C&oacute;mo te relacionas con tu Madre?
                                    </td>
                                    <td data-label="&iquest;C&oacute;mo te relacionas con tu Madre?">
                                        <input name="relacion_madre" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="&Aacute;REA FAMILIAR">
                                        &iquest;Qu&eacute; actitud tienes hacia tu Madre?
                                    </td>
                                    <td data-label="&iquest;Qu&eacute; actitud tienes hacia tu Madre?">
                                        <input name="actitud_madre" style="width:100%" type="text" required />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h3>
                        HERMANOS:
                        <small>
                            (Con cada uno de ellos)
                        </small>
                    </h3>
                    <div style="overflow-x:auto;">
                        <table border="1" style="width:100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th>
                                    </th>
                                    <th>
                                        Nombre
                                    </th>
                                    <th>
                                        Relaci&oacute;n
                                    </th>
                                    <th>
                                        Actitud
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            1
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_1" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_1" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_1" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            2
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_2" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_2" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_2" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            3
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_3" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_3" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_3" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            4
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_4" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_4" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_4" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            5
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_5" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_5" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_5" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            6
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_6" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_6" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_6" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            7
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_7" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            8
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_7" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            9
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_7" style="width:100%" type="text" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="">
                                        <center>
                                            10
                                        </center>
                                    </td>
                                    <td data-label="Nombre">
                                        <input name="hermano_nombre_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Relaci&oacute;n">
                                        <input name="hermano_relacion_7" style="width:100%" type="text" />
                                    </td>
                                    <td data-label="Actitud">
                                        <input name="hermano_actitud_7" style="width:100%" type="text" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h3>
                        Otros aspectos del ambiente familiar.
                    </h3>
                    <p>
                        &iquest;Con qui&eacute;n te sientes m&aacute;s ligado afectivamente?
                    </p>
                    <div class="button-style">
                        <input checked="" id="btn11" name="ligado_afectivamente" type="radio" value="Madre" />
                        <label for="btn11">
                            Madre
                        </label>
                        <input id="btn12" name="ligado_afectivamente" type="radio" value="Padre" />
                        <label for="btn12">
                            Padre
                        </label>
                        <input id="btn13" name="ligado_afectivamente" type="radio" value="Hermano" />
                        <label for="btn13">
                            Hermano
                        </label>
                        <input id="btn14" name="ligado_afectivamente" type="radio" value="Otros" />
                        <label for="btn14">
                            Otros
                        </label>
                    </div>
                    <p>
                        Especifica por qu&eacute;:
                    </p>
                    <input name="porque_ligado" style="width:100%" type="text" required />
                    <p>
                        &iquest;Qui&eacute;n se ocupa m&aacute;s directamente de tu educaci&oacute;n?
                    </p>
                    <input name="quien_educacion" style="width:100%" type="text" required />
                    <p>
                        &iquest;Qui&eacute;n ha influido m&aacute;s en tu decisi&oacute;n para estudiar esta carrera?
                    </p>
                    <input name="quien_influye_carrera" style="width:100%" type="text" required />
                    <p>
                        &iquest;Consideras importante facilitar alg&uacute;n otro dato sobre tu ambiente familiar?
                    </p>
                    <textarea name="otros_datos_familiares" rows="4" style="width:100%" required></textarea>
                    <button style="margin-top: 20px; background-color: #4caf50; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="submit">
                        Guardar Datos Familiares
                    </button>
                    <a href="consultar_alumnos.php?grupo_id=<?php echo $grupo_id; ?>" style="margin-top: 20px; margin-left: 20px; background-color: #5f5f5fff; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                        Volver a lista de alumnos
                    </a>
                </div>
            </form>
            <form action="guardar_datos_academicos.php" method="POST">
                <div class="subtab-content" id="datos_academicos" style="display: none">
                    <input type="hidden" name="grupo_id" value="<?php echo $_GET['grupo_id']; ?>">
                    <input type="hidden" name="matricula" value="<?php echo $_SESSION['matricula']; ?>">
                    <h3>
                        &iquest;D&oacute;nde realizaste tus estudios?
                    </h3>
                    <table border="1" style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th>
                                    Nivel Educativo
                                </th>
                                <th>
                                    Nombre de la Instituci&oacute;n
                                </th>
                                <th>
                                    Ubicaci&oacute;n
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Nivel Educativo">
                                    Primaria
                                </td>
                                <td data-label="Nombre de la Instituci&oacute;n">
                                    <input name="primaria_nombre" style="width:100%" type="text" required />
                                </td>
                                <td data-label="Ubicaci&oacute;n">
                                    <input name="primaria_ubicacion" style="width:100%" type="text" required />
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Nivel Educativo">
                                    Secundaria
                                </td>
                                <td data-label="Nombre de la Instituci&oacute;n">
                                    <input name="secundaria_nombre" style="width:100%" type="text" required />
                                </td>
                                <td data-label="Ubicaci&oacute;n">
                                    <input name="secundaria_ubicacion" style="width:100%" type="text" required />
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Nivel Educativo">
                                    Bachillerato
                                </td>
                                <td data-label="Nombre de la Instituci&oacute;n">
                                    <input name="bachillerato_nombre" style="width:100%" type="text" required />
                                </td>
                                <td data-label="Ubicaci&oacute;n">
                                    <input name="bachillerato_ubicacion" style="width:100%" type="text" required />
                                </td>
                            </tr>
                            <tr>
                                <td data-label="Nivel Educativo">
                                    Estudios Superiores
                                </td>
                                <td data-label="Nombre de la Instituci&oacute;n">
                                    <input name="superiores_nombre" style="width:100%" type="text" required />
                                </td>
                                <td data-label="Ubicaci&oacute;n">
                                    <input name="superiores_ubicacion" style="width:100%" type="text" required />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <h3>Créditos complementarios</h3>

                    <label>¿Tienes el crédito cultural?</label><br>
                    <input type="radio" name="credito_cultural" value="SI" checked> Sí, ¿Cuál?
                    <input type="text" name="credito_cultural_cual"><br>
                    <input type="radio" name="credito_cultural" value="NO"> No
                    <br><br>

                    <label>¿Tienes el crédito deportivo?</label><br>
                    <input type="radio" name="credito_deportivo" value="SI" checked> Sí, ¿Cuál?
                    <input type="text" name="credito_deportivo_cual"><br>
                    <input type="radio" name="credito_deportivo" value="NO"> No
                    <br><br>

                    <label>¿Cuántos créditos complementarios tienes?:</label>
                    <input type="number" name="num_creditos_complementarios" min="0">
                    <br><br>

                    <label>¿Ya concluiste el servicio social?</label><br>
                    <input type="radio" name="servicio_social" value="SI" checked> Sí, Nombre de la empresa:
                    <input type="text" name="empresa_servicio"><br>
                    <input type="radio" name="servicio_social" value="NO"> No
                    <br><br>

                    <label>¿Ya concluiste las residencias?</label><br>
                    <input type="radio" name="residencias" value="SI" checked> Sí, Nombre de la empresa:
                    <input type="text" name="empresa_residencias"><br>
                    <input type="radio" name="residencias" value="NO"> No
                    <br><br>

                    <label>Inglés (Selecciona en qué módulo estás cursando):</label><br>
                    <select name="ingles_modulo">
                        <option value="Modulo 1">Módulo 1</option>
                        <option value="Modulo 2">Módulo 2</option>
                        <option value="Modulo 3">Módulo 3</option>
                        <option value="Modulo 4">Módulo 4</option>
                        <option value="Modulo 5">Módulo 5</option>
                        <option value="Modulo 6">Módulo 6</option>
                        <option value="Modulo 7">Módulo 7</option>
                        <option value="Curso Finalizado">Curso Finalizado</option>
                    </select>
                    <br><br>

                    <h3>Materias reprobadas</h3>
                    <label>¿Cuántas materias en este semestre?</label><br>
                    <div class="button-style">
                        <input checked="" id="MR_no" type="radio" name="materias_reprobadas" value="NO"
                            onclick="toggleMaterias(false)">
                        <label for="MR_no">
                            No
                        </label>
                    </div>
                    <div class="button-style">
                        <input id="MR_si" type="radio" name="materias_reprobadas" value="SI"
                            onclick="toggleMaterias(true)">
                        <label for="MR_si">
                            Sí
                        </label>
                    </div>

                    <div id="materias-container" style="display:none; margin-top:10px;">
                        <div class="materia">
                            ¿Cuáles? <input type="text" name="nombre_materia[]" style="width:200px;">
                            semestre <input type="text" name="semestre_materia[]" style="width:80px;">
                        </div>
                        <br>
                        <button style="background-color: #8a1538; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="button" onclick="agregarMateria()">Agregar otra materia</button>
                    </div>
                    <br>

                    <button style="margin-top: 20px; background-color: #4caf50; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="submit">
                        Guardar Datos Academicos
                    </button>
                    <a href="consultar_alumnos.php?grupo_id=<?php echo $grupo_id; ?>" style="margin-top: 20px; margin-left: 20px; background-color: #5f5f5fff; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                        Volver a lista de alumnos
                    </a>
                </div>
            </form>
            <form action="guardar_datos_medicos.php" method="POST">
                <div class="subtab-content" id="datos_medicos" style="display: none">
                    <input type="hidden" name="grupo_id" value="<?php echo $_GET['grupo_id']; ?>">
                    <input type="hidden" name="matricula" value="<?php echo $_SESSION['matricula']; ?>">
                    <h3>
                        Prescripci&oacute;n m&eacute;dica.
                    </h3>
                    <p>
                        &iquest;Cuenta con prescripci&oacute;n m&eacute;dica de alguna deficiencia sensorial o funcional
                        que te obligue a
                        llevar aparatos o controlar tu actividad f&iacute;sica?
                    </p>
                    <div class="button-style">
                        <input id="btn15" name="prescripcion" type="radio" value="S&iacute;" />
                        <label for="btn15">
                            S&iacute;
                        </label>
                        <input checked="" id="btn16" name="prescripcion" type="radio" value="No" />
                        <label for="btn16">
                            No
                        </label>
                    </div>
                    <p>
                        <strong>
                            &iquest;Indica cu&aacute;les?
                        </strong>
                        *Puedes seleccionar m&aacute;s de uno.
                    </p>
                    <label>
                        <input name="deficiencia" type="checkbox" value="ninguno" checked="" />
                        Ninguno
                    </label>
                    <label>
                        <input name="deficiencia" type="checkbox" value="vista" />
                        Vista
                    </label>
                    <label>
                        <input name="deficiencia" type="checkbox" value="oido" />
                        O&iacute;do
                    </label>
                    <label>
                        <input name="deficiencia" type="checkbox" value="lenguaje" />
                        Lenguaje
                    </label>
                    <label>
                        <input name="deficiencia" type="checkbox" value="otros" />
                        Otros
                    </label>
                    <h3>
                        ESTADO PSICOFISIOL&Oacute;GICOS.
                    </h3>
                    <div style="overflow-x:auto;">
                        <table border="1" style="width:100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th>
                                        INDICADORES
                                    </th>
                                    <th>
                                        FRECUENTE/M
                                    </th>
                                    <th>
                                        MUY FRECUENTE/M
                                    </th>
                                    <th>
                                        NUNCA
                                    </th>
                                    <th>
                                        ANTES
                                    </th>
                                    <th>
                                        A VECES
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Manos y/o pies hinchados
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="manos_pies_hinchados" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="manos_pies_hinchados" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="manos_pies_hinchados" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="manos_pies_hinchados" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="manos_pies_hinchados" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Dolores en el vientre
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="dolores_vientre" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="dolores_vientre" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="dolores_vientre" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="dolores_vientre" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="dolores_vientre" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Dolores de cabeza y/o v&oacute;mitos
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="dolores_cabeza_vomitos" type="radio" value="FRECUENTE/M"
                                            required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="dolores_cabeza_vomitos" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="dolores_cabeza_vomitos" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="dolores_cabeza_vomitos" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="dolores_cabeza_vomitos" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        P&eacute;rdida del equilibrio
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="perdida_equilibrio" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="perdida_equilibrio" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="perdida_equilibrio" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="perdida_equilibrio" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="perdida_equilibrio" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Fatiga y agotamiento
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="fatiga_agotamiento" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="fatiga_agotamiento" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="fatiga_agotamiento" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="fatiga_agotamiento" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="fatiga_agotamiento" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        P&eacute;rdida de vista u o&iacute;do
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="perdida_vista_oido" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="perdida_vista_oido" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="perdida_vista_oido" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="perdida_vista_oido" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="perdida_vista_oido" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Dificultades para dormir
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="dificultades_dormir" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="dificultades_dormir" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="dificultades_dormir" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="dificultades_dormir" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="dificultades_dormir" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Pesadillas o terrores nocturnos a que:
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="pesadillas_nocturnas" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="pesadillas_nocturnas" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="pesadillas_nocturnas" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="pesadillas_nocturnas" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="pesadillas_nocturnas" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Incontinencia (orina, heces)
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="incontinencia" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="incontinencia" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="incontinencia" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="incontinencia" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="incontinencia" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Tartamudeos al explicarse
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="tartamudeos" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="tartamudeos" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="tartamudeos" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="tartamudeos" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="tartamudeos" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="INDICADORES">
                                        Miedos intensos ante cosas
                                    </td>
                                    <td data-label="FRECUENTE/M">
                                        <input name="miedos_intensos" type="radio" value="FRECUENTE/M" required />
                                    </td>
                                    <td data-label="MUY FRECUENTE/M">
                                        <input name="miedos_intensos" type="radio" value="MUY FRECUENTE/M" />
                                    </td>
                                    <td data-label="NUNCA">
                                        <input name="miedos_intensos" type="radio" value="NUNCA" />
                                    </td>
                                    <td data-label="ANTES">
                                        <input name="miedos_intensos" type="radio" value="ANTES" />
                                    </td>
                                    <td data-label="A VECES">
                                        <input name="miedos_intensos" type="radio" value="A VECES" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h3>
                        Observaciones de Higiene.
                    </h3>
                    <label for="observaciones_higiene">
                        Describa
                        brevemente:
                    </label>
                    <textarea name="observaciones_higiene" rows="4" style="width:100%" required></textarea>
                    <button style="margin-top: 20px; background-color: #4caf50; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="submit">
                        Guardar Datos Medicos
                    </button>
                    <a href="consultar_alumnos.php?grupo_id=<?php echo $grupo_id; ?>" style="margin-top: 20px; margin-left: 20px; background-color: #5f5f5fff; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                        Volver a lista de alumnos
                    </a>
                </div><br><br>
            </form>
            <form action="guardar_caracteristicas_personales.php" method="POST">
                <div class="subtab-content" id="caracteristicas_personales" style="display: none">
                    <input type="hidden" name="grupo_id" value="<?php echo $_GET['grupo_id']; ?>">
                    <input type="hidden" name="matricula" value="<?php echo $_SESSION['matricula']; ?>">
                    <h3>
                        CARACTER&Iacute;STICAS PERSONALES.
                    </h3>
                    <h3>
                        &Aacute;REA SOCIAL
                    </h3>
                    <label>
                        &iquest;C&oacute;mo es tu relaci&oacute;n con los compa&ntilde;eros?
                    </label>
                    <div class="button-style">
                        <input checked="" id="companeros_buena" name="relacion_companeros" type="radio" value="Buena" />
                        <label for="companeros_buena">
                            Buena
                        </label>
                        <input id="companeros_regular" name="relacion_companeros" type="radio" value="Regular" />
                        <label for="companeros_regular">
                            Regular
                        </label>
                        <input id="companeros_mala" name="relacion_companeros" type="radio" value="Mala" />
                        <label for="companeros_mala">
                            Mala
                        </label>
                    </div>
                    <label>
                        &iquest;Por qu&eacute;?
                    </label>
                    <input name="porque_relacion_companeros" type="text" required />
                    <label>
                        &iquest;C&oacute;mo es tu relaci&oacute;n con tus amigos?
                    </label>
                    <input name="relacion_amigos" type="text" required />
                    <label>
                        &iquest;Tienes Pareja?
                    </label>
                    <div class="button-style">
                        <input checked="" id="tiene_pareja_si" name="tiene_pareja" type="radio" value="S&iacute;" />
                        <label for="tiene_pareja_si">
                            S&iacute;
                        </label>
                        <input id="tiene_pareja_no" name="tiene_pareja" type="radio" value="No" />
                        <label for="tiene_pareja_no">
                            No
                        </label>
                    </div>
                    <label>
                        &iquest;C&oacute;mo es tu relaci&oacute;n con tu pareja?
                    </label>
                    <input name="relacion_pareja" type="text" required />
                    <label>
                        &iquest;C&oacute;mo es tu relaci&oacute;n con tus profesores?
                    </label>
                    <input name="relacion_profesores" type="text" required />
                    <label>
                        &iquest;C&oacute;mo es tu relaci&oacute;n con las autoridades acad&eacute;micas?
                    </label>
                    <input name="relacion_autoridades" type="text" required />
                    <label>
                        &iquest;Qu&eacute; haces en tu tiempo libre?
                    </label>
                    <input name="tiempo_libre" type="text" required />
                    <label>
                        &iquest;Cu&aacute;l es tu actividad recreativa?
                    </label>
                    <input name="actividad_recreativa" type="text" required />
                    <h3>
                        CARACTER&Iacute;STICAS PERSONALES (MADUREZ Y EQUILIBRIO)
                    </h3>
                    <div style="overflow-x:auto;">
                        <table border="1" style="width:100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th>
                                        AUTOPERCEPCI&Oacute;N
                                    </th>
                                    <th>
                                        NO
                                    </th>
                                    <th>
                                        POCO
                                    </th>
                                    <th>
                                        FRECUENTE/M.
                                    </th>
                                    <th>
                                        MUCHO
                                    </th>
                                    <th>
                                        OBSERVACIONES
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Puntual
                                    </td>
                                    <td data-label="NO">
                                        <input name="puntual" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="puntual" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="puntual" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="puntual" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="puntual_obs" style="width:100%" type="text" value="1" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        T&iacute;mido/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="timido" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="timido" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="timido" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="timido" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="timido_obs" style="width:100%" type="text" value="2" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Alegre
                                    </td>
                                    <td data-label="NO">
                                        <input name="alegre" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="alegre" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="alegre" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="alegre" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="alegre_obs" style="width:100%" type="text" value="3" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Agresivo/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="agresivo" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="agresivo" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="agresivo" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="agresivo" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="agresivo_obs" style="width:100%" type="text" value="4" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Abierto/a a las ideas de otros
                                    </td>
                                    <td data-label="NO">
                                        <input name="abierto_ideas" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="abierto_ideas" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="abierto_ideas" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="abierto_ideas" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="abierto_ideas_obs" style="width:100%" type="text" value="5" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Reflexivo/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="reflexivo" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="reflexivo" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="reflexivo" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="reflexivo" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="reflexivo_obs" style="width:100%" type="text" value="6" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Constante
                                    </td>
                                    <td data-label="NO">
                                        <input name="constante" type="radio" value="NO" required>
                                    </td>
                                    <td data-label="POCO">
                                        <input name="constante" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="constante" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="constante" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="constante_obs" style="width:100%" type="text" value="7" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Optimista
                                    </td>
                                    <td data-label="NO">
                                        <input name="optimista" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="optimista" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="optimista" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="optimista" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="optimista_obs" style="width:100%" type="text" value="8" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Impulsivo/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="impulsivo" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="impulsivo" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="impulsivo" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="impulsivo" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="impulsivo_obs" style="width:100%" type="text" value="9" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Silencioso/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="silencioso" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="silencioso" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="silencioso" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="silencioso" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="silencioso_obs" style="width:100%" type="text" value="10" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Generoso/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="generoso" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="generoso" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="generoso" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="generoso" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="generoso_obs" style="width:100%" type="text" value="11" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Inquieto/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="inquieto" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="inquieto" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="inquieto" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="inquieto" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="inquieto_obs" style="width:100%" type="text" value="12" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Cambios de humor
                                    </td>
                                    <td data-label="NO">
                                        <input name="cambios_humor" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="cambios_humor" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="cambios_humor" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="cambios_humor" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="cambios_humor_obs" style="width:100%" type="text" value="13" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Dominante
                                    </td>
                                    <td data-label="NO">
                                        <input name="dominante" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="dominante" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="dominante" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="dominante" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="dominante_obs" style="width:100%" type="text" value="14" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Ego&iacute;sta
                                    </td>
                                    <td data-label="NO">
                                        <input name="egoista" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="egoista" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="egoista" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="egoista" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="egoista_obs" style="width:100%" type="text" value="15" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Sumiso/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="sumiso" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="sumiso" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="sumiso" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="sumiso" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="sumiso_obs" style="width:100%" type="text" value="16" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Confiado/a en s&iacute; mismo/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="confiado" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="confiado" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="confiado" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="confiado" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="confiado_obs" style="width:100%" type="text" value="17" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Imaginativo/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="imaginativo" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="imaginativo" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="imaginativo" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="imaginativo" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="imaginativo_obs" style="width:100%" type="text" value="18" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Con iniciativa propia
                                    </td>
                                    <td data-label="NO">
                                        <input name="iniciativa" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="iniciativa" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="iniciativa" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="iniciativa" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="iniciativa_obs" style="width:100%" type="text" value="19" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Sociable
                                    </td>
                                    <td data-label="NO">
                                        <input name="sociable" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="sociable" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="sociable" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="sociable" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="sociable_obs" style="width:100%" type="text" value="20" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Responsable
                                    </td>
                                    <td data-label="NO">
                                        <input name="responsable" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="responsable" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="responsable" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="responsable" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="responsable_obs" style="width:100%" type="text" value="21" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Perseverante
                                    </td>
                                    <td data-label="NO">
                                        <input name="perseverante" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="perseverante" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="perseverante" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="perseverante" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="perseverante_obs" style="width:100%" type="text" value="22" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Motivado/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="motivado" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="motivado" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="motivado" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="motivado" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="motivado_obs" style="width:100%" type="text" value="23" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Activo/a
                                    </td>
                                    <td data-label="NO">
                                        <input name="activo" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="activo" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="activo" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="activo" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="activo_obs" style="width:100%" type="text" value="24" />
                                    </td>
                                </tr>
                                <tr>
                                    <td data-label="AUTOPERCEPCI&Oacute;N">
                                        Independiente
                                    </td>
                                    <td data-label="NO">
                                        <input name="independiente" type="radio" value="NO" required />
                                    </td>
                                    <td data-label="POCO">
                                        <input name="independiente" type="radio" value="POCO" />
                                    </td>
                                    <td data-label="FRECUENTE/M.">
                                        <input name="independiente" type="radio" value="FRECUENTE" />
                                    </td>
                                    <td data-label="MUCHO">
                                        <input name="independiente" type="radio" value="MUCHO" />
                                    </td>
                                    <td data-label="OBSERVACIONES">
                                        <input name="independiente_obs" style="width:100%" type="text" value="25" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h3>
                        &Aacute;REA PSICOPEDAG&Oacute;GICA
                    </h3>
                    <label>
                        &iquest;C&oacute;mo te gustar&iacute;a ser?
                    </label>
                    <input name="como_te_gustaria_ser" type="text" required />
                    <label>
                        &iquest;Recibes ayuda en tu casa para la realizaci&oacute;n de tareas escolares?
                    </label>
                    <input name="recibes_ayuda_tareas" type="text" required />
                    <label>
                        &iquest;Qu&eacute; problemas personales intervienen en tus estudios?
                    </label>
                    <input name="problemas_personales" type="text" required />
                    <label>
                        &iquest;Cu&aacute;l es tu rendimiento escolar?
                    </label>
                    <input name="rendimiento_escolar" type="text" required />
                    <label>
                        Menciona las asignaturas que cursas en el semestre actual
                    </label>
                    <input name="asignaturas_actuales" type="text" required />
                    <label>
                        &iquest;Cu&aacute;l es tu asignatura preferida? &iquest;Por qu&eacute;?
                    </label>
                    <input name="asignatura_preferida" type="text" required />
                    <label>
                        &iquest;Cu&aacute;l es la asignatura en la que sobresales? &iquest;Por qu&eacute;?
                    </label>
                    <input name="asignatura_sobresales" type="text" required />
                    <label>
                        &iquest;Qu&eacute; asignatura te desagrada? &iquest;Por qu&eacute;?
                    </label>
                    <input name="asignatura_desagrada" type="text" required />
                    <label>
                        &iquest;Cu&aacute;l es tu asignatura con m&aacute;s bajo promedio del semestre anterior?
                        &iquest;Por qu&eacute;?
                    </label>
                    <input name="asignatura_bajo_promedio" type="text" required />
                    <label>
                        &iquest;Por qu&eacute; vienes al Tecnol&oacute;gico?
                    </label>
                    <input name="porque_vienes_tecnologico" type="text" required />
                    <label>
                        &iquest;Qu&eacute; te motiva para venir al Tecnol&oacute;gico?
                    </label>
                    <input name="motivacion_tecnologico" type="text" required />
                    <label>
                        &iquest;Cu&aacute;l es tu promedio general del ciclo escolar anterior?
                    </label>
                    <input name="promedio_anterior" type="text" required />
                    <label>
                        &iquest;Tienes asignaturas reprobadas?
                    </label>
                    <div class="button-style">
                        <input checked="" id="reprobadas_si" name="asignaturas_reprobadas" type="radio" value="Si" />
                        <label for="reprobadas_si">
                            Si
                        </label>
                        <input id="reprobadas_no" name="asignaturas_reprobadas" type="radio" value="No" />
                        <label for="reprobadas_no">
                            No
                        </label>
                    </div>
                    <label>
                        &iquest;Cu&aacute;les? *En caso de que tenga alguna materia reprobada
                    </label>
                    <input name="cuales_reprobadas" type="text" value="ninguna" />
                    <h3>
                        PLAN DE VIDA Y CARRERA
                    </h3>
                    <label>
                        &iquest;Cu&aacute;les son tus planes inmediatos?
                    </label>
                    <input name="planes_inmediatos" type="text" required />
                    <label>
                        &iquest;Cu&aacute;les son tus metas en la vida?
                    </label>
                    <input name="metas_vida" type="text" required />
                    <label>
                        Nombre del entrevistador
                    </label>
                    <input name="entrevistador" type="text" required />
                    <h3>
                        CARACTER&Iacute;STICAS PERSONALES
                    </h3>
                    <label>
                        Yo Soy&hellip;
                    </label>
                    <input name="yo_soy" type="text" required />
                    <label>
                        Mi Car&aacute;cter es&hellip;
                    </label>
                    <input name="mi_caracter" type="text" required />
                    <label>
                        A m&iacute; me gusta que&hellip;
                    </label>
                    <input name="me_gusta" type="text" required />
                    <label>
                        Yo Aspiro en la Vida&hellip;
                    </label>
                    <input name="aspiro_vida" type="text" required />
                    <label>
                        Yo tengo miedo que&hellip;
                    </label>
                    <input name="miedo" type="text" required />
                    <label>
                        Pero pienso que podr&eacute; lograr&hellip;
                    </label>
                    <input name="pienso_lograr" type="text" required />
                    <button style="margin-top: 20px; background-color: #4caf50; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="submit">
                        Guardar Caract. Personales
                    </button>
                    <a href="consultar_alumnos.php?grupo_id=<?php echo $grupo_id; ?>" style="margin-top: 20px; margin-left: 20px; background-color: #5f5f5fff; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                        Volver a lista de alumnos
                    </a>
                </div><br><br><br><br><br><br>
            </form>
            <!-- ******************************************************************* -->
        </div>
        <div class="formulario" id="form2">
            <h3 style="text-align: center;">
                Formulario 2 &ndash; Test de Autoestima
            </h3>
            <p style="font-weight:bold;">
                INSTRUCCIONES:
                Realiza el siguiente test para evaluar y comprobar tu nivel de autoestima. Contesta con la mayor
                sinceridad posible a cada una de las siguientes preguntas eligiendo la respuesta que m&aacute;s se
                identifique
                con tu forma de pensar o de actuar:
            </p>
            <form action="guardar_test_autoestima.php" method="POST">
                <div style="overflow-x:auto;">
                    <input type="hidden" name="grupo_id" value="<?php echo $_GET['grupo_id']; ?>">
                    <table border="1" style="width:100%; border-collapse: collapse;">
                        <input type="hidden" name="matricula" value="<?php echo $_SESSION['matricula']; ?>">
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                1
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                A la hora de tomar decisiones en tu vida, como
                                proponer cosas
                                nuevas en el trabajo, iniciar alguna actividad de ocio, o elegir un color nuevo para
                                pintar
                                tu casa, &iquest;sueles buscar la aprobaci&oacute;n o el apoyo de las personas que te
                                rodean?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No, consideras que tu opini&oacute;n sea buena y que la de los dem&aacute;s no tenga por
                                qu&eacute; serlo
                                siempre.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q1_A" name="p1" type="radio" value="4" />
                                    <label for="q1_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                S&iacute;, pero s&oacute;lo ante las decisiones que consideras demasiado importantes
                                como
                                para actuar
                                precipitadamente.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q1_B" name="p1" type="radio" value="2" />
                                    <label for="q1_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                S&iacute;, siempre que puedes consultas con los dem&aacute;s. Te equivocas con
                                frecuencia y
                                quieres hacer
                                las cosas bien.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q1_C" name="p1" type="radio" value="1" />
                                    <label for="q1_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Depende de la decisi&oacute;n. Sueles tener claro lo que vas a hacer, pero consideras
                                las
                                posibilidades que te ofrecen los dem&aacute;s.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q1_D" name="p1" type="radio" value="3" />
                                    <label for="q1_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                2
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                Imagina que est&aacute;s en una reuni&oacute;n social o familiar
                                importante; adviertes que 110 vas vestido para la ocasi&oacute;n y que desentonas con
                                los
                                dem&aacute;s,
                                &iquest;c&oacute;mo te comportas?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No le das importancia, te comportas con naturalidad y si alguien te lo comenta haces
                                alguna
                                broma al respecto.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q2_A" name="p2" type="radio" value="3" />
                                    <label for="q2_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te da mucha verg&uuml;enza. Procuras situarte en alg&uacute;n lugar discreto y pasar
                                desapercibido.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q2_B" name="p2" type="radio" value="1" />
                                    <label for="q2_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te sientes inc&oacute;modo pero tratas de no pensar en ello, te integras en la
                                reuni&oacute;n y das alguna
                                excusa por tu error.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q2_C" name="p2" type="radio" value="4" />
                                    <label for="q2_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No te importa nada en absoluto, aunque no lleves la ropa adecuada tienes estilo y sabes
                                llevar bien cualquier cosa.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q2_D" name="p2" type="radio" value="1" />
                                    <label for="q2_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                3
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                Tienes muchas ganas de irte a comprar ropa y le
                                pides a alg&uacute;n amigo que te acompa&ntilde;e. Esta persona es m&aacute;s alta y
                                m&aacute;s atractiva que t&uacute;, y todo
                                lo que se prueba le queda mucho mejor que a ti.
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Admiras el estilo de tu acompa&ntilde;ante, al final compras un par de prendas
                                necesarias
                                pero muy
                                simples en cuanto a forma y color.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q3_A" name="p3" type="radio" value="2" />
                                    <label for="q3_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No est&aacute;s dispuesto a que te gane, decides comprar varias prendas muy modernas y
                                bastante
                                caras.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q3_B" name="p3" type="radio" value="4" />
                                    <label for="q3_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Admiras su estilo pero eres muy consciente del tuyo, compras la ropa que mejor te sienta
                                y
                                que necesitas, y pas&aacute;is un rato ameno prob&aacute;ndoos cosas diferentes.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q3_C" name="p3" type="radio" value="3" />
                                    <label for="q3_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                A su lado te sientes bastante poca cosa, te quita las ganas de probarte nada y mucho
                                menos
                                de comprar. Pones una excusa y te marchas.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q3_D" name="p3" type="radio" value="1" />
                                    <label for="q3_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                4
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                Un d&iacute;a conoces a alguien nuevo y muy interesante,
                                est&aacute;is charlando animadamente y llega el momento de hablar de ti,
                                &iquest;cu&aacute;l
                                de las siguientes
                                opciones mejor se ajusta a lo que cuentas?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No crees que tengas mucho que contar, tu trabajo es muy corriente, tus amigos son
                                normales y
                                tus aficiones tambi&eacute;n. Prefieres que esta persona te cuente su vida.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q4_A" name="p4" type="radio" value="1" />
                                    <label for="q4_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Tu trabajo te gusta y aunque sea corriente, siempre lo enfocas desde una perspectiva
                                interesante, tus aficiones son tu pasi&oacute;n y disfrutas hablando de ellas,
                                tambi&eacute;n hablas de
                                tus proyectos futuros.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q4_B" name="p4" type="radio" value="3" />
                                    <label for="q4_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Hablas en l&iacute;neas generales de tu trabajo y de tus aficiones, sobre todo hablas de
                                tus
                                amigos
                                y de lo m&aacute;s interesante de sus vidas.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q4_C" name="p4" type="radio" value="2" />
                                    <label for="q4_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                M&aacute;s que de tu trabajo actual, hablas de tus proyectos y de tus objetivos, y de lo
                                que
                                vas a
                                hacer para logrados, de lo buenas que son tus amistades y lo poco usual de tus
                                aficiones. Te
                                gusta hablar de ti.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q4_D" name="p4" type="radio" value="4" />
                                    <label for="q4_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                5
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                En tu lugar de trabajo o de estudios, se est&aacute;
                                explicando algo que es completamente nuevo para ti. Llega un momento en que te das
                                cuenta
                                que no has entendido casi nada &iquest;Qu&eacute; haces?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Paras la explicaci&oacute;n y requieres que se empiece de nuevo, si tu no lo entiendes
                                habr&aacute; mucha
                                gente que tampoco lo haga.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q5_A" name="p5" type="radio" value="4" />
                                    <label for="q5_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Si hay m&aacute;s gente que pregunte tu tambi&eacute;n lo haces, si no, buscas en un
                                aparte
                                al ponente
                                para que te aclare las dudas.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q5_B" name="p5" type="radio" value="2" />
                                    <label for="q5_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te da mucha verg&uuml;enza preguntar y demostrar as&iacute; que no entiendes. M&aacute;s
                                tarde preguntar&aacute;s a
                                alg&uacute;n amigo o intentar&aacute;s informarte por tu cuenta.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q5_C" name="p5" type="radio" value="1" />
                                    <label for="q5_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Tomas nota de lo que no entiendes para preguntarlo al finalizar la charla, si sigues con
                                dudas pedir&aacute;s informaci&oacute;n complementaria para prepararte mejor.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q5_D" name="p5" type="radio" value="3" />
                                    <label for="q5_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                6
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                Tener un trabajo bien remunerado y que nos guste es
                                algo dif&iacute;cil de conseguir, si tuvieras que valorar tu empleo o tu
                                situaci&oacute;n
                                laboral, &iquest;c&oacute;mo
                                la definir&iacute;as?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Satisfactoria, tratas de buscar el lado positivo de las cosas y nunca te faltan
                                proyectos y
                                objetivos que perseguir.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q6_A" name="p6" type="radio" value="3" />
                                    <label for="q6_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Horrible, no obstante, sabes que las cosas est&aacute;n mal y que tienes que aguantar lo
                                que
                                sea.
                                Est&aacute;s muy agradecido por tener trabajo.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q6_B" name="p6" type="radio" value="1" />
                                    <label for="q6_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No te preocupa especialmente el tema, tienes un mont&oacute;n de proyectos m&aacute;s
                                importantes y con tu
                                val&iacute;a los alcanzar&aacute;s.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q6_C" name="p6" type="radio" value="4" />
                                    <label for="q6_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Has logrado que no te afecte, consideras m&aacute;s importante tu vida personal y
                                privada y
                                eso es
                                por lo que luchas.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q6_D" name="p6" type="radio" value="2" />
                                    <label for="q6_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                7
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                Has tenido un d&iacute;a duro, has trabajado con m&aacute;s ah&iacute;nco
                                para finalizar una tarea en la oficina, has hecho todas las gestiones que ten&iacute;as
                                pendientes,
                                has resuelto un par de problemas dom&eacute;sticos y encima le has hecho un favor a un
                                amigo. &iquest;Qu&eacute;
                                haces al llegar a casa?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Prefieres no pensarlo, el d&iacute;a ha sido duro pero para ti no es algo nuevo, solo
                                pides
                                poder
                                dormir bien y que ma&ntilde;ana sea un d&iacute;a m&aacute;s tranquilo.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q7_A" name="p7" type="radio" value="2" />
                                    <label for="q7_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Se lo cuentas a todo el mundo, te gusta que se te reconozca cuando haces las cosas bien
                                y
                                exiges en casa que te mimen por haberte esforzado tanto.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q7_B" name="p7" type="radio" value="4" />
                                    <label for="q7_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Est&aacute;s muy satisfecho y decides darte un capricho, darte un ba&ntilde;o de espuma
                                y
                                ver una buena
                                pel&iacute;cula, o comprarte un regalito que hace tiempo quer&iacute;as.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q7_C" name="p7" type="radio" value="3" />
                                    <label for="q7_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te preocupa que se te haya olvidado algo o haber hecho algo mal por la prisa, repasas
                                mentalmente las actividades y al d&iacute;a siguiente esperas no tener queja de nadie.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q7_D" name="p7" type="radio" value="1" />
                                    <label for="q7_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                8
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                En tu trabajo est&aacute;n buscando a una persona que
                                represente a la empresa en un concurso del ramo. Piden una persona que cumpla unos
                                requisitos, entre ellos, explicar bien vuestro trabajo y que haga una
                                demostraci&oacute;n
                                pr&aacute;ctica
                                del mismo.
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No te planteas ser voluntario, hay mil personas m&aacute;s capacitadas que t&uacute;
                                para la
                                demostraci&oacute;n
                                y no se te da bien hablar en p&uacute;blico.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q8_A" name="p8" type="radio" value="1" />
                                    <label for="q8_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te presentas voluntario, puede ser una experiencia interesante y si sales elegido puedes
                                hacer una presentaci&oacute;n innovadora.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q8_B" name="p8" type="radio" value="3" />
                                    <label for="q8_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                No te presentas, ser&iacute;as capaz de hacerla bien pero crees que hay gente mejor
                                preparada y m&aacute;s
                                original que t&uacute;.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q8_C" name="p8" type="radio" value="2" />
                                    <label for="q8_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te presentas y est&aacute;s casi seguro de que te elegir&aacute;n, haces buenos
                                proyectos y
                                dar&aacute;s una
                                buena imagen de la empresa.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q8_D" name="p8" type="radio" value="4" />
                                    <label for="q8_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                9
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                &iquest;Con cu&aacute;l de las siguientes frases sobre la buena
                                fortuna est&aacute;s m&aacute;s de acuerdo?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                La buena suerte puede tocarle a todo el mundo, yo me considero una persona afortunada a
                                la
                                que la vida le sonr&iacute;e.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q9_A" name="p9" type="radio" value="4" />
                                    <label for="q9_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Para tener buena suerte hay que trabajar duro, s&oacute;lo los muy afortunados la tienen
                                sin
                                apenas
                                esfuerzo.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q9_B" name="p9" type="radio" value="2" />
                                    <label for="q9_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Yo no tengo suerte, tanto los premios como las cosas especia les s&oacute;lo les pasan a
                                los
                                dem&aacute;s.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q9_C" name="p9" type="radio" value="1" />
                                    <label for="q9_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                La suerte respecto a los premios es una cuesti&oacute;n de probabilidad, y respecto a
                                las
                                cosas de
                                la vida, siempre depende de c&oacute;mo se perciban.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q9_D" name="p9" type="radio" value="3" />
                                    <label for="q9_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="5" style="width:40px; text-align:center;">
                                10
                            </td>
                            <td colspan="2" style="background:#d9d9d9;">
                                En una fiesta en La que no conoces a nadie excepto a
                                Los anfitriones, te presentan a un grupo de personas de aspecto interesante.
                                &iquest;Cu&aacute;l es tu
                                actitud?
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te interesa conocerlos no s&oacute;lo para pasar un buen rato en la reuni&oacute;n sino
                                porque puede ser
                                una forma de iniciar una amistad.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input checked="" id="q10_A" name="p10" type="radio" value="3" />
                                    <label for="q10_A">
                                        A
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Esperas causarles una buena impresi&oacute;n y decir cosas que les puedan interesar.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q10_B" name="p10" type="radio" value="1" />
                                    <label for="q10_B">
                                        B
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Te gustar&iacute;a llevarles a tu terreno en la conversaci&oacute;n para as&iacute;
                                poder
                                hablar de los temas que
                                m&aacute;s te interesan.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q10_C" name="p10" type="radio" value="4" />
                                    <label for="q10_C">
                                        C
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Antes de iniciar una conversaci&oacute;n escuchas lo que dicen, y es peras para hablar a
                                que
                                lo
                                hagan de temas que t&uacute; conozcas.
                            </td>
                            <td style="width:60px; text-align:center;">
                                <div class="button-style">
                                    <input id="q10_D" name="p10" type="radio" value="2" />
                                    <label for="q10_D">
                                        D
                                    </label>
                                </div>
                            </td>
                        </tr>
                    </table><br>
                    <button style="margin-top: 20px; background-color: #4caf50; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;" type="submit">Guardar Test</button>
                    <a href="consultar_alumnos.php?grupo_id=<?php echo $grupo_id; ?>" style="margin-top: 20px; margin-left: 20px; background-color: #5f5f5fff; color: white; padding: 10px 20px;
              border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                        Volver a lista de alumnos
                    </a>
                </div><br><br><br><br><br><br><br><br>
            </form>
            <div class="mobile-qblock">
                <p>
                    1. A la hora de tomar decisiones en tu vida, como proponer cosas
                    nuevas en el trabajo, iniciar alguna actividad de ocio, o elegir un color nuevo para pintar
                    tu casa, &iquest;sueles buscar la aprobaci&oacute;n o el apoyo de las personas que te rodean?
                </p>
                <!-- <input id="p1_A" name="p1" type="radio" value="A" /> -->
                <label for="p1_A">
                    A) No, consideras que tu opini&oacute;n sea buena y
                    que la de los dem&aacute;s no tenga por qu&eacute; serlo
                    siempre.
                </label>
                <div class="button-style">
                    <input id="p1_A" name="p1" type="radio" value="A" />
                    <label for="p1_A">
                        A
                    </label>
                </div>
                <input id="p1_B" name="p1" type="radio" value="B" />
                <label for="p1_B">
                    B) S&iacute;, pero
                    s&oacute;lo ante las decisiones que consideras demasiado importantes como para actuar
                    precipitadamente.
                </label>
                <input id="p1_C" name="p1" type="radio" value="C" />
                <label for="p1_C">
                    C)
                    S&iacute;, siempre que puedes consultas con los dem&aacute;s. Te equivocas con frecuencia y quieres
                    hacer
                    las cosas bien.
                </label>
                <input id="p1_D" name="p1" type="radio" value="D" />
                <label for="p1_D">
                    D)
                    Depende de la decisi&oacute;n. Sueles tener claro lo que vas a hacer, pero consideras las
                    posibilidades que te ofrecen los dem&aacute;s.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    2. Imagina que est&aacute;s en una reuni&oacute;n social o familiar
                    importante; adviertes que 110 vas vestido para la ocasi&oacute;n y que desentonas con los
                    dem&aacute;s,
                    &iquest;c&oacute;mo te comportas?
                </p>
                <input id="p2_A" name="p2" type="radio" value="A" />
                <label for="p2_A">
                    A) No
                    le das importancia, te comportas con naturalidad y si alguien te lo comenta haces alguna
                    broma al respecto.
                </label>
                <input id="p2_B" name="p2" type="radio" value="B" />
                <label for="p2_B">
                    B)
                    Te da mucha verg&uuml;enza. Procuras situarte en alg&uacute;n lugar discreto y pasar
                    desapercibido.
                </label>
                <input id="p2_C" name="p2" type="radio" value="C" />
                <label for="p2_C">
                    C) Te
                    sientes inc&oacute;modo pero tratas de no pensar en ello, te integras en la reuni&oacute;n y das
                    alguna
                    excusa por tu error.
                </label>
                <input id="p2_D" name="p2" type="radio" value="D" />
                <label for="p2_D">
                    D)
                    No te importa nada en absoluto, aunque no lleves la ropa adecuada tienes estilo y sabes
                    llevar bien cualquier cosa.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    3. Tienes muchas ganas de irte a comprar ropa y le
                    pides a alg&uacute;n amigo que te acompa&ntilde;e. Esta persona es m&aacute;s alta y m&aacute;s
                    atractiva que t&uacute;, y todo
                    lo que se prueba le queda mucho mejor que a ti.
                </p>
                <input id="p3_A" name="p3" type="radio" value="A" />
                <label for="p3_A">
                    A) Admiras el estilo de tu acompa&ntilde;ante, al final compras un par de
                    prendas necesarias pero muy
                    simples en cuanto a forma y color.
                </label>
                <input id="p3_B" name="p3" type="radio" value="B" />
                <label for="p3_B">
                    B) No est&aacute;s dispuesto a que te gane, decides comprar varias prendas muy modernas y
                    bastante
                    caras.
                </label>
                <input id="p3_C" name="p3" type="radio" value="C" />
                <label for="p3_C">
                    C) Admiras su
                    estilo pero eres muy consciente del tuyo, compras la ropa que mejor te sienta y
                    que necesitas, y pas&aacute;is un rato ameno prob&aacute;ndoos cosas diferentes.
                </label>
                <input id="p3_D" name="p3" type="radio" value="D" />
                <label for="p3_D">
                    D) A su lado te sientes bastante poca cosa, te quita las
                    ganas de probarte nada y mucho menos
                    de comprar. Pones una excusa y te marchas.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    4. Un d&iacute;a conoces a alguien nuevo y muy interesante,
                    est&aacute;is charlando animadamente y llega el momento de hablar de ti, &iquest;cu&aacute;l de las
                    siguientes
                    opciones mejor se ajusta a lo que cuentas?
                </p>
                <input id="p4_A" name="p4" type="radio" value="A" />
                <label for="p4_A">
                    A) No crees que tengas mucho que contar, tu trabajo es muy corriente,
                    tus amigos son normales y
                    tus aficiones tambi&eacute;n. Prefieres que esta persona te cuente su vida.
                </label>
                <input id="p4_B" name="p4" type="radio" value="B" />
                <label for="p4_B">
                    B) Tu trabajo te gusta y aunque sea corriente,
                    siempre lo enfocas desde una perspectiva
                    interesante, tus aficiones son tu pasi&oacute;n y disfrutas hablando de ellas, tambi&eacute;n hablas
                    de
                    tus proyectos futuros.
                </label>
                <input id="p4_C" name="p4" type="radio" value="C" />
                <label for="p4_C">
                    C) Hablas en l&iacute;neas generales de tu trabajo y de tus aficiones, sobre todo hablas de tus
                    amigos
                    y de lo m&aacute;s interesante de sus vidas.
                </label>
                <input id="p4_D" name="p4" type="radio" value="D" />
                <label for="p4_D">
                    D) M&aacute;s que de tu trabajo actual, hablas de tus proyectos y de tus
                    objetivos, y de lo que vas a
                    hacer para logrados, de lo buenas que son tus amistades y lo poco usual de tus aficiones. Te
                    gusta hablar de ti.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    5. En tu lugar de trabajo o de estudios, se est&aacute;
                    explicando algo que es completamente nuevo para ti. Llega un momento en que te das cuenta
                    que no has entendido casi nada &iquest;Qu&eacute; haces?
                </p>
                <input id="p5_A" name="p5" type="radio" value="A" />
                <label for="p5_A">
                    A) Paras la explicaci&oacute;n y requieres que se empiece de nuevo, si tu no
                    lo entiendes habr&aacute; mucha
                    gente que tampoco lo haga.
                </label>
                <input id="p5_B" name="p5" type="radio" value="B" />
                <label for="p5_B">
                    B) Si hay m&aacute;s gente que pregunte tu tambi&eacute;n lo haces, si no, buscas en un aparte al
                    ponente
                    para que te aclare las dudas.
                </label>
                <input id="p5_C" name="p5" type="radio" value="C" />
                <label for="p5_C">
                    C) Te da mucha verg&uuml;enza preguntar y demostrar as&iacute; que no entiendes. M&aacute;s tarde
                    preguntar&aacute;s a
                    alg&uacute;n amigo o intentar&aacute;s informarte por tu cuenta.
                </label>
                <input id="p5_D" name="p5" type="radio" value="D" />
                <label for="p5_D">
                    D) Tomas nota de lo que no entiendes para preguntarlo al finalizar la
                    charla, si sigues con
                    dudas pedir&aacute;s informaci&oacute;n complementaria para prepararte mejor.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    6. Tener un trabajo bien remunerado y que nos guste es
                    algo dif&iacute;cil de conseguir, si tuvieras que valorar tu empleo o tu situaci&oacute;n laboral,
                    &iquest;c&oacute;mo
                    la definir&iacute;as?
                </p>
                <input id="p6_A" name="p6" type="radio" value="A" />
                <label for="p6_A">
                    A)
                    Satisfactoria, tratas de buscar el lado positivo de las cosas y nunca te faltan proyectos y
                    objetivos que perseguir.
                </label>
                <input id="p6_B" name="p6" type="radio" value="B" />
                <label for="p6_B">
                    B) Horrible, no obstante, sabes que las cosas est&aacute;n mal y que tienes que aguantar lo que
                    sea.
                    Est&aacute;s muy agradecido por tener trabajo.
                </label>
                <input id="p6_C" name="p6" type="radio" value="C" />
                <label for="p6_C">
                    C) No te preocupa especialmente el tema, tienes un mont&oacute;n de proyectos
                    m&aacute;s importantes y con tu
                    val&iacute;a los alcanzar&aacute;s.
                </label>
                <input id="p6_D" name="p6" type="radio" value="D" />
                <label for="p6_D">
                    D) Has logrado que no te afecte, consideras m&aacute;s importante tu vida personal y privada y
                    eso es
                    por lo que luchas.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    7. Has tenido un d&iacute;a duro, has trabajado con m&aacute;s ah&iacute;nco
                    para finalizar una tarea en la oficina, has hecho todas las gestiones que ten&iacute;as pendientes,
                    has resuelto un par de problemas dom&eacute;sticos y encima le has hecho un favor a un amigo.
                    &iquest;Qu&eacute;
                    haces al llegar a casa?
                </p>
                <input id="p7_A" name="p7" type="radio" value="A" />
                <label for="p7_A">
                    A)
                    Prefieres no pensarlo, el d&iacute;a ha sido duro pero para ti no es algo nuevo, solo pides poder
                    dormir bien y que ma&ntilde;ana sea un d&iacute;a m&aacute;s tranquilo.
                </label>
                <input id="p7_B" name="p7" type="radio" value="B" />
                <label for="p7_B">
                    B) Se lo cuentas a todo el mundo, te gusta que se te reconozca cuando
                    haces las cosas bien y
                    exiges en casa que te mimen por haberte esforzado tanto.
                </label>
                <input id="p7_C" name="p7" type="radio" value="C" />
                <label for="p7_C">
                    C) Est&aacute;s muy satisfecho y decides darte un capricho,
                    darte un ba&ntilde;o de espuma y ver una buena
                    pel&iacute;cula, o comprarte un regalito que hace tiempo quer&iacute;as.
                </label>
                <input id="p7_D" name="p7" type="radio" value="D" />
                <label for="p7_D">
                    D) Te preocupa que se te haya olvidado algo o haber hecho
                    algo mal por la prisa, repasas
                    mentalmente las actividades y al d&iacute;a siguiente esperas no tener queja de nadie.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    8. En tu trabajo est&aacute;n buscando a una persona que
                    represente a la empresa en un concurso del ramo. Piden una persona que cumpla unos
                    requisitos, entre ellos, explicar bien vuestro trabajo y que haga una demostraci&oacute;n
                    pr&aacute;ctica
                    del mismo.
                </p>
                <input id="p8_A" name="p8" type="radio" value="A" />
                <label for="p8_A">
                    A) No te
                    planteas ser voluntario, hay mil personas m&aacute;s capacitadas que t&uacute; para la
                    demostraci&oacute;n
                    y no se te da bien hablar en p&uacute;blico.
                </label>
                <input id="p8_B" name="p8" type="radio" value="B" />
                <label for="p8_B">
                    B) Te presentas voluntario, puede ser una experiencia interesante y si
                    sales elegido puedes
                    hacer una presentaci&oacute;n innovadora.
                </label>
                <input id="p8_C" name="p8" type="radio" value="C" />
                <label for="p8_C">
                    C) No te presentas, ser&iacute;as capaz de hacerla bien pero crees que hay gente mejor preparada
                    y m&aacute;s
                    original que t&uacute;.
                </label>
                <input id="p8_D" name="p8" type="radio" value="D" />
                <label for="p8_D">
                    D) Te
                    presentas y est&aacute;s casi seguro de que te elegir&aacute;n, haces buenos proyectos y
                    dar&aacute;s una
                    buena imagen de la empresa.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    9. &iquest;Con cu&aacute;l de las siguientes frases sobre la buena
                    fortuna est&aacute;s m&aacute;s de acuerdo?
                </p>
                <input id="p9_A" name="p9" type="radio" value="A" />
                <label for="p9_A">
                    A) La buena suerte puede tocarle a todo el mundo, yo me considero una persona afortunada
                    a la
                    que la vida le sonr&iacute;e.
                </label>
                <input id="p9_B" name="p9" type="radio" value="B" />
                <label for="p9_B">
                    B) Para tener buena suerte hay que trabajar duro, s&oacute;lo los muy afortunados la tienen sin
                    apenas
                    esfuerzo.
                </label>
                <input id="p9_C" name="p9" type="radio" value="C" />
                <label for="p9_C">
                    C) Yo no
                    tengo suerte, tanto los premios como las cosas especia les s&oacute;lo les pasan a los dem&aacute;s.
                </label>
                <input id="p9_D" name="p9" type="radio" value="D" />
                <label for="p9_D">
                    D) La suerte respecto a los premios
                    es una cuesti&oacute;n de probabilidad, y respecto a las cosas de
                    la vida, siempre depende de c&oacute;mo se perciban.
                </label>
            </div>
            <div class="mobile-qblock">
                <p>
                    10. En una fiesta en La que no conoces a nadie excepto a
                    Los anfitriones, te presentan a un grupo de personas de aspecto interesante. &iquest;Cu&aacute;l es
                    tu
                    actitud?
                </p>
                <input id="p10_A" name="p10" type="radio" value="A" />
                <label for="p10_A">
                    A) Te interesa
                    conocerlos no s&oacute;lo para pasar un buen rato en la reuni&oacute;n sino porque puede ser
                    una forma de iniciar una amistad.
                </label>
                <input id="p10_B" name="p10" type="radio" value="B" />
                <label for="p10_B">
                    B) Esperas causarles una buena impresi&oacute;n y decir cosas que les puedan
                    interesar.
                </label>
                <input id="p10_C" name="p10" type="radio" value="C" />
                <label for="p10_C">
                    C) Te
                    gustar&iacute;a llevarles a tu terreno en la conversaci&oacute;n para as&iacute; poder hablar de los
                    temas que
                    m&aacute;s te interesan.
                </label>
                <input id="p10_D" name="p10" type="radio" value="D" />
                <label for="p10_D">
                    D)
                    Antes de iniciar una conversaci&oacute;n escuchas lo que dicen, y es peras para hablar a que lo
                    hagan de temas que t&uacute; conozcas.
                </label>
            </div>
        </div>
    </div>

    <!-- Pie de página -->
    <footer style="margin-top:30px; text-align:center;">
        <div class="logos2" id="logos">
            <img src="../img/pie.png" alt="Logos Institucionales" style="width: 70%; height: 100%; margin-top: -100px">
        </div>
    </footer>

    <!-- ***********************DATOS ACADEMICOS************************ -->
    <script>
        function toggleMaterias(show) {
            document.getElementById('materias-container').style.display = show ? 'block' : 'none';
        }

        function agregarMateria() {
            const container = document.getElementById('materias-container');
            const div = document.createElement('div');
            div.classList.add('materia');
            div.innerHTML = `
    ¿Cuáles? <input type="text" name="nombre_materia[]" style="width:200px;">
    semestre <input type="text" name="semestre_materia[]" style="width:80px;">
  `;
            container.appendChild(div);
        }
    </script>

    <script>
        function mostrarFormulario(id) {
            document
                .querySelectorAll(".formulario")
                .forEach((el) => (el.style.display = "none"));
            document.getElementById(id).style.display = "block";
        }

        function mostrarSubtab(id, el) {
            document.querySelectorAll('.subtab-content').forEach(div => div.style.display = "none");
            document.querySelectorAll('.subtablink').forEach(btn => btn.classList.remove("active"));
            document.getElementById(id).style.display = "block";
            el.classList.add("active");
        }

        window.onload = function () {
            mostrarFormulario('form1');
            const firstSubtab = document.querySelector('.subtablink');
            if (firstSubtab) {
                mostrarSubtab('datos_personales', firstSubtab);
            }
        };
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const otrosRadio = document.querySelector("input[type='radio'][value='Otros']");
            const especifiqueInput = document.querySelector("input[name='especifique']");

            if (otrosRadio && especifiqueInput) {
                otrosRadio.addEventListener("change", function () {
                    if (otrosRadio.checked) {
                        especifiqueInput.value = "";
                    }
                });
            }
        });
    </script>
</body>

</html>