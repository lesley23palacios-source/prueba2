<?php
session_start();
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

// ======================================================
// ENFERMEDADES MÁS FRECUENTES
// ======================================================

$sql = "
    SELECT 
        TRIM(idx) AS nombre,
        COUNT(DISTINCT id_paciente) AS total_ninos
    FROM notas_evolucion
    WHERE idx IS NOT NULL
      AND TRIM(idx) <> ''
    GROUP BY TRIM(idx)
    ORDER BY total_ninos DESC
";


$stmt = $conn->prepare($sql);


if (!$stmt) {

    die("Error al preparar la consulta: " . $conn->error);

}


$stmt->execute();


$resultado = $stmt->get_result();


$enfermedades = [];


while ($fila = $resultado->fetch_assoc()) {

    $enfermedades[] = $fila;

}


$stmt->close();

?>




<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Enfermedades frecuentes</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body {
            background: #f4f8fb;
            font-family: Arial, sans-serif;
        }

        .encabezado {
            background: linear-gradient(135deg, #c7eafa, #e8f7fc);
            padding: 25px 35px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,.08);
        }

        .encabezado h2 {
            color: #285b70;
            font-weight: 700;
            margin: 0;
        }

        .contenedor {
            padding: 30px;
        }

        .card-estadistica {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }

        .titulo {
            color: #070707;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .grafica {
            position: relative;
            width: 100%;
            height: 450px;
        }

        .btn-regresar {
            background: white;
            color: #315c70;
            border: none;
            border-radius: 10px;
            padding: 9px 16px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-regresar:hover {
            background: #eef8fc;
        }

        .numero {
            font-size: 18px;
            font-weight: bold;
            color: #285b70;
        }

    </style>

</head>

<body>


<!-- ENCABEZADO -->

<div class="encabezado">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <h2>
                <i class="bi bi-bar-chart-line"></i>
                Enfermedades frecuentes
            </h2>

            <div class="text-muted">
                Control de niños atendidos 
            </div>

        </div>

        <a href="menu.php" class="btn-regresar">

            <i class="bi bi-arrow-left"></i>

            Regresar

        </a>

    </div>

</div>


<div class="contenedor">


    <!-- GRÁFICA -->

    <div class="card-estadistica">

        <h4 class="titulo">

            <i class="bi bi-graph-up"></i>

            Diagnosticos

        </h4>


        <?php if (count($enfermedades) > 0): ?>

            <div class="grafica">

                <canvas id="graficaEnfermedades"></canvas>

            </div>

        <?php else: ?>

            <div class="alert alert-info">

                <i class="bi bi-info-circle"></i>

                No existen diagnósticos registrados todavía.

            </div>

        <?php endif; ?>

    </div>


    <!-- TABLA -->

    <div class="card-estadistica">

        <h4 class="titulo">

            <i class="bi bi-list-ul"></i>

            Control de enfermedades

        </h4>


        <?php if (count($enfermedades) > 0): ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Enfermedad</th>

                            <th class="text-center">
                                Niños atendidos
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($enfermedades as $i => $enfermedad): ?>

                            <tr>

                                <td>
                                    <?= $i + 1 ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $enfermedad['nombre'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </strong>

                                </td>

                                <td class="text-center">

                                    <span class="numero">

                                        <?= (int)$enfermedad['total_ninos'] ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>


</div>


<?php if (count($enfermedades) > 0): ?>

<script>

const enfermedades = <?= json_encode(
    array_column($enfermedades, 'nombre'),
    JSON_UNESCAPED_UNICODE
) ?>;

const cantidades = <?= json_encode(
    array_map('intval', array_column($enfermedades, 'total_ninos'))
) ?>;


const ctx = document
    .getElementById('graficaEnfermedades')
    .getContext('2d');


new Chart(ctx, {

    type: 'bar',

    data: {

        labels: enfermedades,

        datasets: [{

            label: 'Niños atendidos',

            data: cantidades,

            borderWidth: 1,

            borderRadius: 8

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            },

            tooltip: {

                callbacks: {

                    label: function(context) {

                        return ' ' +
                            context.raw +
                            ' niños';

                    }

                }

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {
                    precision: 0
                },

                title: {

                    display: true,

                    text: 'Número de niños'

                }

            },

            x: {

                title: {

                    display: true,

                    text: 'Enfermedad'

                }

            }

        }

    }

});

</script>

<?php endif; ?>


</body>

</html>