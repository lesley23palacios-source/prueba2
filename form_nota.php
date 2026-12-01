<?php
include("seguridad.php");
verificarRol(['admin','medico']);

$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

$paciente_id = intval($_GET['id']);
$paciente   = $conn->query("SELECT * FROM pacientes WHERE id = $paciente_id")->fetch_assoc();

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Paciente no encontrado");
}


/* =========================================================
   GUARDAR DATOS
========================================================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_paciente  = intval($_POST['id_paciente']);
    $fecha        = $_POST['fecha'];
    $edad         = $_POST['edad'];
    $peso         = $_POST['peso'];
    $talla        = $_POST['talla'];
    $temperatura  = $_POST['temperatura'];
    $saturacion   = $_POST['saturacion'];
    $fc           = $_POST['fc'];
    $fr           = $_POST['fr'];
    $pc           = $_POST['pc'];
    $fa           = $_POST['fa'];
  

    /* ==========================================
       DIAGNÓSTICO / IDX
    ========================================== */

    $diagnostico = trim($_POST['diagnostico']);

    if ($diagnostico === '') {
        die("Debe escribir un diagnóstico en IDX.");
    }

    /*
     * Buscar si el diagnóstico ya existe
     */
    $sqlDiag = "SELECT id 
                FROM diagnosticos 
                WHERE nombre = ? 
                LIMIT 1";

    $stmtDiag = $conn->prepare($sqlDiag);

    if (!$stmtDiag) {
        die("Error preparando búsqueda de diagnóstico: " . $conn->error);
    }

    $stmtDiag->bind_param("s", $diagnostico);
    $stmtDiag->execute();

    $resultadoDiag = $stmtDiag->get_result();

    /*
     * Si ya existe, obtenemos su ID
     */
    if ($resultadoDiag->num_rows > 0) {

        $filaDiag = $resultadoDiag->fetch_assoc();
        $id_diagnostico = $filaDiag['id'];

    } else {

        /*
         * Si no existe, lo agregamos a diagnosticos
         */
        $sqlNuevoDiag = "INSERT INTO diagnosticos (nombre)
                         VALUES (?)";

        $stmtNuevoDiag = $conn->prepare($sqlNuevoDiag);

        if (!$stmtNuevoDiag) {
            die("Error preparando diagnóstico: " . $conn->error);
        }

        $stmtNuevoDiag->bind_param("s", $diagnostico);

        if (!$stmtNuevoDiag->execute()) {
            die("Error al guardar el diagnóstico: " . $stmtNuevoDiag->error);
        }

        $id_diagnostico = $conn->insert_id;

        $stmtNuevoDiag->close();
    }

    $stmtDiag->close();

    /* ==========================================
       RESTO DE CAMPOS
    ========================================== */

    $vacunacion   = $_POST['vacunacion'] ?? '';
    $crecimiento   = $_POST['crecimiento'] ?? '';
    $alimentacion  = $_POST['alimentacion'] ?? '';
    $analisis      = $_POST['analisis'] ?? '';
    $ef            = $_POST['ef'] ?? '';
    $plan          = $_POST['plan'] ?? '';
    $motivo        = $_POST['motivo'] ?? '';

    $consulta     = isset($_POST['consulta']) ? 1 : 0;
    $revision     = isset($_POST['revision']) ? 1 : 0;
    $aclaratoria  = isset($_POST['aclaratoria']) ? 1 : 0;
    

    /* =========================================================
       GUARDAR NOTA DE EVOLUCIÓN
       
       IMPORTANTE:
       La tabla notas_evolucion tiene la columna "idx",
       NO "diagnosticos".
    ========================================================= */

    $sql = "INSERT INTO notas_evolucion
            (
                id_paciente,
                fecha,
                edad,
                peso,
                talla,
                temperatura,
                saturacion,
                fc,
                fr,
                pc,
                fa,
                vacunacion,
                crecimiento,
                alimentacion,
                analisis,
                ef,
                plan,
                idx,
                motivo,
                consulta,
                revision,
                aclaratoria
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la preparación de la nota: " . $conn->error);
    }

    /*
     * Orden EXACTAMENTE igual al INSERT:
     *
     * 1  id_paciente     i
     * 2  fecha           s
     * 3  edad            s
     * 4  peso            d
     * 5  talla           d
     * 6  temperatura     d
     * 7  saturacion      d
     * 8  fc              d
     * 9  fr              d
     * 10 pc              d
     * 11 fa              d
     * 12 vacunacion      s
     * 13 crecimiento     s
     * 14 alimentacion    s
     * 15 analisis        s
     * 16 ef              s
     * 17 plan            s
     * 18 idx             s
     * 19 motivo          s
     * 20 consulta        i
     * 21 revision        i
     * 22 aclaratoria     i
     */

    $stmt->bind_param(
        "issddddddddssssssssiii",
        $id_paciente,
        $fecha,
        $edad,
        $peso,
        $talla,
        $temperatura,
        $saturacion,
        $fc,
        $fr,
        $pc,
        $fa,
        $vacunacion,
        $crecimiento,
        $alimentacion,
        $analisis,
        $ef,
        $plan,
        $diagnostico,
        $motivo,
        $consulta,
        $revision,
        $aclaratoria
    );

    if ($stmt->execute()) {

        $id_nota = $conn->insert_id;

        $stmt->close();
        $conn->close();

        header(
            "Location: ver_notas.php?id=" .
            $id_paciente .
            "&nota=" .
            $id_nota
        );

        exit();

    } else {

        die("Error al guardar la nota: " . $stmt->error);
    }
}


?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Agregar Nota de Evolución</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"
    >

    <style>

        :root {
            --sidebar-collapsed: 70px;
            --sidebar-expanded: 220px;
            --header-height: 70px;
        }

        body {
            margin: 0;
            background-color: #f4f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-collapsed);
            height: 100%;
            background: linear-gradient(180deg, #85b6fc, #7a9eb3);
            transition: width 0.3s ease;
            overflow: hidden;
            z-index: 1000;
        }

        .sidebar:hover {
            width: var(--sidebar-expanded);
        }

        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-collapsed);
            right: 0;
            height: var(--header-height);
            background: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: left 0.3s ease;
            z-index: 999;
        }

        .sidebar:hover ~ .header {
            left: var(--sidebar-expanded);
        }

        .sidebar .logo {
            text-align: center;
            padding: 15px;
            font-size: 26px;
            color: white;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 14px;
            color: white;
            text-decoration: none;
            gap: 12px;
        }

        .sidebar i {
            font-size: 20px;
            min-width: 30px;
            text-align: center;
        }

        .sidebar span {
            opacity: 0;
            transition: 0.3s;
        }

        .sidebar:hover span {
            opacity: 1;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .main-content {
            margin-left: 70px;
            margin-top: 90px;
            padding: 20px;
        }

        .btn-toggle {
            background: none;
            border: none;
            font-size: 22px;
            margin-right: 15px;
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->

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

    <a href="ver_paciente.php?id=<?= $_GET['id'] ?>">
        <i class="bi bi-clipboard2-pulse"></i>
        <span>Expediente</span>
    </a>

    <a href="form_nota.php?id=<?= $_GET['id'] ?>">
        <i class="bi bi-journal-medical"></i>
        <span>Notas de Evolución</span>
    </a>

    <a href="ver_notas.php?id=<?= $_GET['id'] ?>">
        <i class="bi bi-eye-fill"></i>
        <span>Diagnósticos</span>
    </a>

</div>

<!-- HEADER -->

<div class="header">

    <button onclick="toggleMenu()" class="btn-toggle">
        <i class="bi bi-list"></i>
    </button>

    <div>
        <h5 class="mb-0">Dr Marcos R. Vazquez Chavarria</h5>
        <div>Intensivista Pediatra</div>
    </div>

</div>


<!-- CONTENIDO -->

<div class="main-content">

    <div class="container">

        <div class="card shadow-lg p-4">

            <h3 class="mb-4">
                Nota de Evolución
            </h3>

            <form method="POST">

                <input
                    type="hidden"
                    name="id_paciente"
                    value="<?= htmlspecialchars($_GET['id']) ?>"
                >
<div class="dato nombre-paciente">
                                <span>NOMBRE:</span>
                                <strong><?= htmlspecialchars($paciente['nombre']) ?></strong>
                            </div>

                <!-- CHECKBOX -->

<div class="row g-3 mb-3">

    <div class="col-md-4">
        <input
            class="form-check-input"
            type="radio"
            name="tipo_nota"
            value="Consulta"
            required
        >
        Consulta
    </div>

    <div class="col-md-4">
        <input
            class="form-check-input"
            type="radio"
            name="tipo_nota"
            value="Revisión"
        >
        Revisión
    </div>

    <div class="col-md-4">
        <input
            class="form-check-input"
            type="radio"
            name="tipo_nota"
            value="Aclaratoria"
        >
        Aclaratoria
    </div>

</div>


                <!-- DATOS -->

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Fecha
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            name="fecha"
                            required
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Edad (años)
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="edad"
                            required
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Peso (kg)
                        </label>

                        <input
                            type="number"
                            step="0.001"
                            class="form-control"
                            name="peso"
                            required
                        >

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Talla (cm)
                        </label>

                        <input
                            type="number"
                            step="0.1"
                            class="form-control"
                            name="talla"
                            required
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Temperatura (°C)
                        </label>

                        <input
                            type="number"
                            step="0.1"
                            class="form-control"
                            name="temperatura"
                            required
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Saturación (%)
                        </label>

                        <input
                            type="number"
                            step="0.1"
                            class="form-control"
                            name="saturacion"
                        >

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Frecuencia Cardíaca (lpm)
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="fc"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Frecuencia Respiratoria (rpm)
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="fr"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            PC (cm)
                        </label>

                        <input
                            type="number"
                            step="0.1"
                            class="form-control"
                            name="pc"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            FA (cm)
                        </label>

                        <input
                            type="number"
                            step="0.1"
                            class="form-control"
                            name="fa"
                        >

                    </div>

                </div>


                <!-- MOTIVO -->

                <div class="mb-3">

                    <label class="form-label">
                        Motivo de Consulta:
                    </label>

                    <textarea
                        class="form-control"
                        name="motivo"
                        rows="4"
                    ></textarea>

                </div>


                <!-- CRECIMIENTO -->

                <div class="mb-3">

                    <label class="form-label">
                        Crecimiento y Desarrollo:
                    </label>

                    <textarea
                        class="form-control"
                        name="crecimiento"
                        rows="4"
                    ></textarea>

                </div>


                <!-- ALIMENTACIÓN -->

                <div class="mb-3">

                    <label class="form-label">
                        Alimentación:
                    </label>

                    <textarea
                        class="form-control"
                        name="alimentacion"
                        rows="4"
                    ></textarea>

                </div>


                <!-- VACUNACIÓN -->

                <div class="mb-3">

                    <label class="form-label">
                        Vacunación:
                    </label>

                    <textarea
                        class="form-control"
                        name="vacunacion"
                        rows="4"
                    ></textarea>

                </div>


                <!-- EXPLORACIÓN -->

                <div class="mb-3">

                    <label class="form-label">
                        Exploración Física:
                    </label>

                    <textarea
                        class="form-control"
                        name="ef"
                        rows="4"
                    ></textarea>

                </div>


                <!-- ANÁLISIS -->

                <div class="mb-3">

                    <label class="form-label">
                        Análisis:
                    </label>

                    <textarea
                        class="form-control"
                        name="analisis"
                        rows="4"
                    ></textarea>

                </div>


                <!-- ==================================================
                     IDX / DIAGNÓSTICO
                =================================================== -->

                <div class="mb-3">

                    <label class="form-label">
                        IDX:
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="diagnostico"
                        id="diagnostico"
                        placeholder="Escriba el diagnóstico"
                        required
                    >

                </div>


                <!-- PLAN -->

                <div class="mb-3">

                    <label class="form-label">
                        Plan:
                    </label>

                    <textarea
                        class="form-control"
                        name="plan"
                        rows="4"
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Guardar
                </button>

                <a
                    href="ver_paciente.php?id=<?= $_GET['id'] ?>"
                    class="btn btn-secondary"
                >
                    Cancelar
                </a>

            </form>

        </div>¡

    </div>

</div>

</body>
</html>