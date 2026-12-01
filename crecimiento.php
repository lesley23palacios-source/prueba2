<?php
session_start();
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");
if ($conn->connect_errno) die("Error de conexión: " . $conn->connect_error);
if (!isset($_GET['id'])) die("Paciente no encontrado");



require_once 'conexion.php';

// ========================================
// VERIFICAR ID DEL PACIENTE
// ========================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Paciente no válido.");
}

$paciente_id = intval($_GET['id']);


// ========================================
// OBTENER PACIENTE
// ========================================

$sqlPaciente = "
    SELECT
        id,
        nombre,
        fecha_nacimiento,
        genero,
        tbf
    FROM pacientes
    WHERE id = ?
    LIMIT 1
";

$stmtPaciente = $conn->prepare($sqlPaciente);

if (!$stmtPaciente) {
    die("Error en la consulta del paciente: " . $conn->error);
}

$stmtPaciente->bind_param("i", $paciente_id);
$stmtPaciente->execute();

$resultPaciente = $stmtPaciente->get_result();

if ($resultPaciente->num_rows === 0) {
    die("Paciente no encontrado.");
}

$paciente = $resultPaciente->fetch_assoc();

$stmtPaciente->close();


// ========================================
// OBTENER MEDICIONES
// ========================================

$Mediciones = [];

$sqlMediciones = "
    SELECT
        id,
        fecha,
        edad_meses,
        peso,
        talla,
        perimetro_cefalico,
        observaciones
    FROM crecimiento
    WHERE id_paciente = ?
    ORDER BY edad_meses ASC, fecha ASC
";

$stmtmedicion = $conn->prepare($sqlMediciones); 
if (!$stmtmedicion) { 
    die("Error al consultar las mediciones: " . $conn->error); 
}


$stmtmedicion->bind_param("i", $paciente_id);
$stmtmedicion->execute();

$resultMediciones = $stmtmedicion->get_result();

while ($fila = $resultMediciones->fetch_assoc()) {
    $mediciones[] = $fila;
}

$stmtmedicion->close();


// ========================================
// DATOS PARA JAVASCRIPT
// ========================================

$medicionesJSON = json_encode(
    $Mediciones,
    JSON_UNESCAPED_UNICODE |
    JSON_UNESCAPED_SLASHES |
    JSON_NUMERIC_CHECK
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Crecimiento - <?= htmlspecialchars($paciente['nombre']) ?>
    </title>


    <!-- BOOTSTRAP -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- BOOTSTRAP ICONS -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
    <link rel="stylesheet" href="crecimienyto.css">


    

</head>


<body>


<div class="container-fluid py-4">


    <!-- =====================================
         ENCABEZADO
    ====================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="titulo mb-1">

                <i class="bi bi-graph-up"></i>

                Crecimiento

            </h2>

            <div class="text-muted">

                Historia clínica del paciente

            </div>

        </div>


        <div>

            <a
                href="ver_paciente.php?id=<?= $paciente_id ?>"
                class="btn btn-secondary"
            >

                <i class="bi bi-arrow-left"></i>

                Regresar al expediente

            </a>

        </div>

    </div>



    <!-- =====================================
         DATOS DEL PACIENTE
    ====================================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                <i class="bi bi-person-vcard"></i>

                Datos del paciente

            </h5>

        </div>


        <div class="card-body">

            <div class="row g-3">


                <div class="col-md-4">

                    <div class="dato-paciente">

                        <div class="dato-label">
                            Nombre
                        </div>

                        <div class="dato-valor">

                            <?= htmlspecialchars(
                                $paciente['nombre']
                            ) ?>

                        </div>

                    </div>

                </div>



                <div class="col-md-2">

                    <div class="dato-paciente">

                        <div class="dato-label">
                            Sexo
                        </div>

                        <div class="dato-valor">

                            <?= htmlspecialchars(
                                $paciente['genero']
                            ) ?>

                        </div>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="dato-paciente">

                        <div class="dato-label">
                            Fecha de nacimiento
                        </div>

                        <div class="dato-valor">

                            <?= htmlspecialchars(
                                $paciente['fecha_nacimiento']
                            ) ?>

                        </div>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="dato-paciente">

                        <div class="dato-label">
                            Talla Blanco Familiar
                        </div>

                        <div class="dato-valor text-primary">

                            <?php if (
                                $paciente['tbf'] !== null &&
                                $paciente['tbf'] !== ''
                            ): ?>

                                <span class="tbf">

                                    <?= htmlspecialchars(
                                        $paciente['tbf']
                                    ) ?>

                                </span>

                                cm

                            <?php else: ?>

                                <span class="text-danger">
                                    No registrada
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- =====================================
         NUEVA MEDICIÓN
    ====================================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                <i class="bi bi-plus-circle"></i>

                Registrar nueva medición

            </h5>

        </div>


        <div class="card-body">


            <form
                action="guardar_crecimiento.php"
                method="POST"
            >


                <input
                    type="hidden"
                    name="id_paciente"
                    value="<?= $paciente_id ?>"
                >


                <div class="row g-3">


                    <!-- FECHA -->

                    <div class="col-md-3">

                        <label class="form-label">
                            Fecha
                        </label>

                        <input
                            type="date"
                            name="fecha"
                            class="form-control"
                            value="<?= date('Y-m-d') ?>"
                            required
                        >

                    </div>


                    <!-- EDAD -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Edad
                            <small class="text-muted">
                                (meses)
                            </small>

                        </label>

                        <input
                            type="number"
                            name="edad_meses"
                            class="form-control"
                            min="0"
                            max="240"
                            step="0.01"
                            placeholder="Ej. 14"
                            required
                        >

                    </div>


                    <!-- PESO -->

                    <div class="col-md-2">

                        <label class="form-label">
                            Peso (kg)
                        </label>

                        <input
                            type="number"
                            name="peso"
                            class="form-control"
                            min="0"
                            step="0.001"
                            placeholder="Ej. 10.250"
                        >

                    </div>


                    <!-- TALLA -->

                    <div class="col-md-2">

                        <label class="form-label">
                            Talla (cm)
                        </label>

                        <input
                            type="number"
                            name="talla"
                            class="form-control"
                            min="0"
                            step="0.01"
                            placeholder="Ej. 78.50"
                        >

                    </div>


                    <!-- PC -->

                    <div class="col-md-2">

                        <label class="form-label">

                            Perímetro cefálico

                            <small class="text-muted">
                                (cm)
                            </small>

                        </label>

                        <input
                            type="number"
                            name="perimetro_cefalico"
                            class="form-control"
                            min="0"
                            step="0.01"
                            placeholder="Ej. 46.20"
                        >

                    </div>


                    <!-- OBSERVACIONES -->

                    <div class="col-12">

                        <label class="form-label">
                            Observaciones
                        </label>

                        <textarea
                            name="observaciones"
                            class="form-control"
                            rows="3"
                            placeholder="Observaciones de crecimiento..."
                        ></textarea>

                    </div>


                </div>


                <div class="mt-4 text-end">

                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        <i class="bi bi-save"></i>

                        Guardar medición

                    </button>

                </div>


            </form>

        </div>

    </div>



    <!-- =====================================
         HISTORIAL
    ====================================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-info text-white">

            <h5 class="mb-0">

                <i class="bi bi-table"></i>

                Historial de crecimiento

            </h5>

        </div>


        <div class="card-body">


            <?php if (count($Mediciones) > 0): ?>


                <div class="table-responsive">

                    <table
                        class="table table-bordered table-hover text-center align-middle tabla-mediciones"
                    >

                        <thead class="table-light">

                            <tr>

                                <th>
                                    Fecha
                                </th>

                                <th>
                                    Edad
                                </th>

                                <th>
                                    Peso
                                </th>

                                <th>
                                    Talla
                                </th>

                                <th>
                                    Perímetro cefálico
                                </th>

                                <th>
                                    Observaciones
                                </th>

                                <th>
                                    Acción
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php foreach (
                            $Mediciones as $medicion
                        ): ?>

                            <tr>


                                <td>

                                    <?= htmlspecialchars(
                                        $Mediciones['fecha']
                                    ) ?>

                                </td>


                                <td>

                                    <?= number_format(
                                        (float)$Mediciones['edad'],
                                        2
                                    ) ?>

                                    meses

                                </td>


                                <td>

                                    <?php if (
                                        $Mediciones['peso'] !== null
                                    ): ?>

                                        <?= number_format(
                                            (float)$Mediciones['peso'],
                                            3
                                        ) ?>

                                        kg

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (
                                        $Mediciones['talla'] !== null
                                    ): ?>

                                        <?= number_format(
                                            (float)$Mediciones['talla'],
                                            2
                                        ) ?>

                                        cm

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (
                                        $Mediciones['perimetro_cefalico'] !== null
                                    ): ?>

                                        <?= number_format(
                                            (float)$Mediciones['perimetro_cefalico'],
                                            2
                                        ) ?>

                                        cm

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>


                                <td class="text-start">

                                    <?= nl2br(
                                        htmlspecialchars(
                                            $Mediciones['observaciones'] ?? ''
                                        )
                                    ) ?>

                                </td>


                                <td>

                                    <a
                                        href="eliminar_crecimiento.php?id=<?= $Mediciones['id'] ?>&paciente=<?= $paciente_id ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Deseas eliminar esta medición?');"
                                    >

                                        <i class="bi bi-trash"></i>

                                    </a>

                                </td>


                            </tr>

                        <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div class="alert alert-secondary mb-0">

                    <i class="bi bi-info-circle"></i>

                    Todavía no existen mediciones de crecimiento
                    registradas para este paciente.

                </div>


            <?php endif; ?>


        </div>

    </div>

    <?php

// ========================================
// CONVERTIR MEDICIONES A JSON
// ========================================

$medicionesJSON = json_encode(
    $Mediciones,
    JSON_UNESCAPED_UNICODE |
    JSON_UNESCAPED_SLASHES |
    JSON_NUMERIC_CHECK
);


// ========================================
// SEXO DEL PACIENTE
// ========================================

$sexoPaciente = strtolower(
    trim($paciente['genero'] ?? '')
);


// ========================================
// TBF DEL PACIENTE
// ========================================

$tbfPaciente = null;

if (
    isset($paciente['tbf']) &&
    $paciente['tbf'] !== '' &&
    $paciente['tbf'] !== null
) {

    $tbfPaciente = (float)$paciente['tbf'];

}

?>



    <!-- =====================================
         GRÁFICAS
    ====================================== -->

    <!-- =====================================
     GRÁFICAS CDC
====================================== -->

<div class="card shadow-sm mb-4">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="bi bi-graph-up"></i>

            Gráficas de crecimiento CDC

        </h5>

    </div>


    <div class="card-body">


        <!-- ================================
             INFORMACIÓN
        ================================= -->

        <div class="alert alert-info">

            <i class="bi bi-info-circle"></i>

            Las mediciones corresponden al paciente
            seleccionado y se representan de acuerdo
            con su sexo y edad.

            La Talla Blanco Familiar (TBF) corresponde
            al valor registrado en el expediente.

        </div>



        <!-- ================================
             PESO
        ================================= -->

        <div class="card shadow-sm mb-5">

            <div class="card-header bg-light">

                <h5 class="mb-0">

                    <i class="bi bi-speedometer2"></i>

                    Peso para la edad

                </h5>

            </div>


            <div class="card-body">

                <div class="grafica-container">

                    <canvas id="graficaPeso"></canvas>

                </div>

            </div>

        </div>



        <!-- ================================
             TALLA
        ================================= -->

        <div class="card shadow-sm mb-5">

            <div class="card-header bg-light">

                <h5 class="mb-0">

                    <i class="bi bi-rulers"></i>

                    Talla para la edad + TBF

                </h5>

            </div>


            <div class="card-body">

                <div class="grafica-container">

                    <canvas id="graficaTalla"></canvas>

                </div>

            </div>

        </div>



        <!-- ================================
             PERÍMETRO CEFÁLICO
        ================================= -->

        <div class="card shadow-sm mb-5">

            <div class="card-header bg-light">

                <h5 class="mb-0">

                    <i class="bi bi-circle"></i>

                    Perímetro cefálico para la edad

                </h5>

            </div>


            <div class="card-body">

                <div class="alert alert-secondary">

                    CDC: nacimiento a 36 meses.

                </div>


                <div class="grafica-container">

                    <canvas id="graficaPC"></canvas>

                </div>

            </div>

        </div>


    </div>

</div>

<!-- =====================================
     JAVASCRIPT
====================================== -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const pacienteId =
    <?= json_encode($paciente_id) ?>;

const sexoPaciente =
    <?= json_encode($sexoPaciente) ?>;

const tbfPaciente =
    <?= json_encode($tbfPaciente) ?>;

const medicionesPaciente =
    <?= $medicionesJSON ?: '[]' ?>;

</script>

<script src="js/graficas_cdc.js"></script>

    
    console.log(
        "Paciente:",
        pacienteId
    );

    console.log(
        "Sexo:",
        sexoPaciente
    );

    console.log(
        "tbf:",
        tbfPaciente
    );

    console.log(
        "Mediciones:",
        medicionesPaciente
    );

    


</script>

</body>

</html>