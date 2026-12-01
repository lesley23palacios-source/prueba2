<?php

include("seguridad.php");
verificarRol(['admin','medico']);

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "historia_clinicaa"
);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Paciente no encontrado");
}

$id_paciente = intval($_GET['id']);


/* =========================================================
   OBTENER NOTAS DEL PACIENTE
========================================================= */
$sql = "SELECT * FROM notas_evolucion WHERE id_paciente = ? ORDER BY fecha ASC";

$sql = "SELECT *
        FROM notas_evolucion
        WHERE id_paciente = ?
        ORDER BY fecha ASC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparando consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_paciente);
$stmt->execute();

$result = $stmt->get_result();


/* =========================================================
   OBTENER PACIENTE
========================================================= */

$sqlPaciente = "SELECT nombre, edad_actual, genero, fecha_nacimiento, id
                FROM pacientes
                WHERE id = ?";

$stmtPaciente = $conn->prepare($sqlPaciente);

if (!$stmtPaciente) {
    die("Error preparando paciente: " . $conn->error);
}

$stmtPaciente->bind_param("i", $id_paciente);
$stmtPaciente->execute();

$paciente = $stmtPaciente
    ->get_result()
    ->fetch_assoc();

/*edad con fecha de nacimiento*/

$fechaNacimiento = new DateTime($paciente['fecha_nacimiento']);
$fechaActual = new DateTime();

$edad = $fechaNacimiento->diff($fechaActual);

$edadAnios = $edad->y;
$edadMeses = $edad->m;
$edadDias = $edad->d;

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Notas de Evolución</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"
    
    >
    <link rel="stylesheet" href="ver_notas.css">

</head>

<body>


<!-- =====================================================
     SIDEBAR
====================================================== -->

<div class="sidebar" id="sidebar">

    <div class="logo">
        <i class="bi bi-heart-pulse-fill"></i>
    </div>

    <a href="listar_pacientes.php">
        <i class="bi bi-arrow-left-circle"></i>
        <span>Pacientes</span>
    </a>

    <a href="menu.php">
        <i class="bi bi-house"></i>
        <span>Menú</span>
    </a>

    <a href="ver_paciente.php?id=<?= $id_paciente ?>">
        <i class="bi bi-clipboard2-pulse"></i>
        <span>Expediente</span>
    </a>

    <a href="form_nota.php?id=<?= $id_paciente ?>">
        <i class="bi bi-journal-medical"></i>
        <span>Notas de Evolución</span>
    </a>

    <a href="ver_notas.php?id=<?= $id_paciente ?>">
        <i class="bi bi-eye-fill"></i>
        <span>Diagnósticos</span>
    </a>

</div>


<!-- =====================================================
     HEADER
====================================================== -->

<div class="header">

    <button
        onclick="toggleMenu()"
        class="btn-toggle"
    >
        <i class="bi bi-list"></i>
    </button>

    <div>

        <h5 class="mb-0">
            Dr Marcos R. Vazquez Chavarria
        </h5>

        <div>
            Intensivista Pediatra
        </div>

        

    </div>

</div>


<!-- =====================================================
     CONTENIDO
====================================================== -->

<div class="main-content">

    <div class="container">

        <div class="d-flex justify-content-between mb-3">

        </div>


        <?php if ($result->num_rows > 0): ?>

    <?php
    $numeroNota = 0;
    ?>

    <?php while ($row = $result->fetch_assoc()): ?>

        <?php if ($numeroNota % 2 === 0): ?>

            <div class="pagina-impresion">

                <!-- ENCABEZADO DE LA HOJA -->
                <div class="datos-expediente-print">

                    <div class="encabezado-impresion">
                        <h3>Dr. Marcos R. Vázquez Chavarría</h3>


                        <div class="titulo-nota">
                            NOTAS DE EVOLUCIÓN
                        </div>
                    </div>

                    <div class="datos-paciente">

                        <div class="fila-datos">

                            <div class="dato">
                                <span>EXPEDIENTE</span>
                                <strong><?= htmlspecialchars($paciente['id']) ?></strong>
                            </div>

                            <div class="dato nombre-paciente">
                                <span>NOMBRE:</span>
                                <strong><?= htmlspecialchars($paciente['nombre']) ?></strong>
                            </div>

                        </div>

                        <div class="fila-datos">

                            <div class="dato">
                                <span>FECHA DE NACIMIENTO:</span>
                                <strong>
                                    <?php
                                    if (!empty($paciente['fecha_nacimiento'])) {
                                        echo date(
                                            'd/m/Y',
                                            strtotime($paciente['fecha_nacimiento'])
                                        );
                                    }
                                    ?>
                                </strong>
                            </div>

                            <div class="dato edad-paciente">
                                <span>Edad</span>
                                <strong>
                                    <?php
                                    $fechaNacimiento = new DateTime($paciente['fecha_nacimiento']);
                                    $fechaActual = new DateTime();
                                    $edad = $fechaNacimiento->diff($fechaActual);

                                    if ($edad->y > 0) {
                                        echo $edad->y . ' Año' . ($edad->y != 1 ? 's' : '');

                                        if ($edad->m > 0) {
                                            echo ' ' . $edad->m . ' Mes' . ($edad->m != 1 ? 'es' : '');
                                        }

                                    } elseif ($edad->m > 0) {
                                        echo $edad->m . ' Mes' . ($edad->m != 1 ? 'es' : '');

                            
                                    }
                                    ?>
                                </strong>
                            </div>

                           <div class="dato sexo-paciente">
    <span>Sexo:</span> <strong><?= htmlspecialchars($paciente['genero']) ?></strong>
</div>

                        </div>

                    </div>
                </div>

        <?php endif; ?>


                <!-- NOTA -->
                <div class="card mb-4 shadow-sm border-0">

                    <div class="pagina-notas">

                        <div
                            class="card-header fw-bold text-dark"
                            style="background-color:#cfe2ff;border-bottom:2px solid #b6d4fe;"
                        >

                            <div class="d-flex justify-content-between align-items-center">

                                <div class="fecha-consulta">
                                    <strong>Fecha de consulta:</strong>
                                    <?= !empty($row['fecha'])
                                        ? date('d-m-Y', strtotime($row['fecha']))
                                        : '' ?>
                                </div>

                                <div>
                                    <?php
                                    if (
                                        $_SESSION['rol'] == 'admin' ||
                                        $_SESSION['rol'] == 'medico'
                                    ):
                                    ?>

                                        <a
                                            href="editar_nota.php?id=<?= $row['id'] ?>&paciente=<?= $id_paciente ?>"
                                            class="btn btn-sm btn-outline-primary me-1"
                                        >
                                            Editar
                                        </a>

                                        <a
                                            href="eliminar_nota.php?id=<?= $row['id'] ?>&paciente=<?= $id_paciente ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('¿Seguro que deseas eliminar esta nota?');"
                                        >
                                            🗑️ Eliminar
                                        </a>

                                    <?php endif; ?>

                                    <button
                                        onclick="window.print()"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        🖨 Imprimir
                                    </button>
                                </div>

                            </div>

                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-8 border-end">

                                    <p class="dato-nota">
                                        <strong>Motivo de Consulta:</strong>
                                        <?= nl2br(htmlspecialchars($row['motivo'] ?? '')) ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>Crecimiento y Desarrollo:</strong>
                                        <?= nl2br(htmlspecialchars($row['crecimiento'] ?? '')) ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>Alimentacion:</strong>
                                        <?= nl2br(htmlspecialchars($row['alimentacion'] ?? '')) ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>Vacunación:</strong>
                                        <?= nl2br(htmlspecialchars($row['vacunacion'] ?? '')) ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>Exploración Fisica:</strong>
                                        <?= nl2br(htmlspecialchars($row['ef'] ?? '')) ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>Analisis:</strong>
                                        <?= nl2br(htmlspecialchars($row['analisis'] ?? '')) ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>IDX:</strong>
                                        <?php
                                        $idx = trim($row['idx'] ?? '');

                                        if ($idx !== '') {
                                            echo nl2br(htmlspecialchars($idx));
                                        } else {
                                            echo 'Sin diagnóstico registrado';
                                        }
                                        ?>
                                    </p>

                                    <p class="dato-nota">
                                        <strong>Plan:</strong>
                                        <?= nl2br(htmlspecialchars($row['plan'] ?? '')) ?>
                                    </p>

                                </div>

                                <div class="col-md-4">

                                    <table class="table table-sm mb-0">

                                        <tr>
                                            <th class="text-secondary">Edad:</th>
                                            <td><?= htmlspecialchars($row['edad'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">Peso (kg):</th>
                                            <td><?= htmlspecialchars($row['peso'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">Talla (cm):</th>
                                            <td><?= htmlspecialchars($row['talla'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">Temp (°C):</th>
                                            <td><?= htmlspecialchars($row['temperatura'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">Sat (%):</th>
                                            <td><?= htmlspecialchars($row['saturacion'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">FC:</th>
                                            <td><?= htmlspecialchars($row['fc'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">FR:</th>
                                            <td><?= htmlspecialchars($row['fr'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">PC (cm):</th>
                                            <td><?= htmlspecialchars($row['pc'] ?? '') ?></td>
                                        </tr>

                                        <tr>
                                            <th class="text-secondary">FA (cm):</th>
                                            <td><?= htmlspecialchars($row['fa'] ?? '') ?></td>
                                        </tr>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

        <?php
        $numeroNota++;

        if ($numeroNota % 2 === 0 || $numeroNota === $result->num_rows):
        ?>

            </div><!-- /.pagina-impresion -->

        <?php endif; ?>

    <?php endwhile; ?>

        <?php else: ?>


            <div class="alert alert-info">

                No hay notas registradas para este paciente.

            </div>


        <?php endif; ?>


    </div>

</div>

</body>

</html>