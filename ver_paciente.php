<?php
session_start();
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");
if ($conn->connect_errno) die("Error de conexión: " . $conn->connect_error);
if (!isset($_GET['id'])) die("Paciente no encontrado");

$paciente_id = intval($_GET['id']);

// --- Consultas principales ---
$paciente   = $conn->query("SELECT * FROM pacientes WHERE id = $paciente_id")->fetch_assoc();
$vacunas    = $conn->query("SELECT * FROM vacunas WHERE paciente_id = $paciente_id");
$desarrollo = $conn->query("SELECT * FROM desarrollo WHERE paciente_id = $paciente_id")->fetch_assoc();
$ahf = $conn->query("SELECT * FROM antecedentes_familiares WHERE paciente_id = $paciente_id")->fetch_assoc();
$app = $conn->query("SELECT * FROM antecedentes_personales WHERE paciente_id = $paciente_id")->fetch_assoc();
$hab = $conn->query("SELECT * FROM habitacion_contexto WHERE paciente_id = $paciente_id")->fetch_assoc();


?>

<!DOCTYPE html>
<html lang="es">
<head>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    
</head>
<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        
        <link rel="stylesheet" href="ver_paciente.css">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<body>

<!-- ✅ SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="logo">
        <i class="bi bi-heart-pulse-fill"></i>
    </div>

    <a href="listar_pacientes.php">
        <i class="bi bi-arrow-left-circle"></i><span>Volver</span>
    </a>
    <a href="menu.php">
        <i class="bi bi-house"></i><span>Menú</span> 
    </a>
    <a href="agregar_desarrollo.php?id=<?= $paciente['id'] ?>">
        <i class="bi bi-clipboard2-pulse"></i><span>Desarrollo</span>
    </a>
    <a href="logros.php?id=<?= $paciente['id'] ?>">
        <i class="bi bi-emoji-smile"></i><span>Logros</span>
    </a>
    <a href="crecimiento.php?id=<?= $paciente['id'] ?>">
        <i class="bi bi-graph-up-arrow"></i><span>Crecimiento y gráficas CDC</span>
    </a>

    <a href="form_nota.php?id=<?= $paciente['id'] ?>">
        <i class="bi bi-journal-medical"></i><span>Notas De Evolucion</span>
    </a>
    <a href="ver_notas.php?id=<?= $paciente['id'] ?>">
        <i class="bi bi-eye-fill"></i><span>Expediente Completo</span>
    </a>
</div>

<!-- ✅ HEADER SUPERIOR -->
<div class="header">
    <button onclick="toggleMenu()" class="btn-toggle">
        <i class="bi bi-list"></i>
    </button>

    <div>
        <h5 class="mb-0">Dr Marcos R. Vazquez Chavarria</h5>
       <h7>Intensivista Pediatra</h7>
    
    </div>
</div>

<!-- ✅ CONTENIDO -->
<div class="main-content">
    <div class="container-fluid mt-">
        <!-- TODO tu expediente -->
    </div>
</div>

</body>
<script>

function toggleMenu() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("active");

    if (sidebar.classList.contains("active")) {
        sidebar.style.width = "220px";
        document.querySelector('.main-content').style.marginLeft = "220px";
        document.querySelector('.header').style.left = "220px";
    } else {
        sidebar.style.width = "70px";
        document.querySelector('.main-content').style.marginLeft = "70px";
        document.querySelector('.header').style.left = "70px";
    }
}
</script>

    <!-- DATOS GENERALES -->

     <div class="row g-4">
<div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Datos Generales</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre:</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['nombre']) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fecha</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['fecha']) ?>" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha de Nacimiento:</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['fecha_nacimiento']) ?>" readonly>
            </div>


            <div class="col-md-3">
                <label class="form-label">Edad Actual:</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['edad_actual']) ?>" readonly>
            </div>

            <div class="col-md-3">
        <label class="form-label">Genero:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['genero']) ?>" readonly>
             </div>
            
            <div class="col-md-3">
                <label class="form-label">Tipo De Sangre:</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['tipo_sangre']) ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">TBF:</label> 
                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['tbf']) ?>" readonly>
            </div>

            <div class="col-md-9">
                <label class="form-label">Alergias:</label>
                <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($paciente['alergias']) ?>
            </textarea>
        </div>
           
    
            <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Datos del Padre</h5></div>
        <div class="card-body">

            <div class="row g-3">
             <div class="col-md-4">
        <label class="form-label">Papá:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['papa']) ?>" readonly>
             </div>

             <div class="col-md-4">
        <label class="form-label">Fecha de Nacimiento:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['fecha_pa']) ?>" readonly>
             </div>

  <div class="col-md-4">
        <label class="form-label">Telefono:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['telefono_pa']) ?>" readonly>
             </div>

             <div class="row g-3">
             <div class="col-md-4">
        <label class="form-label">Correo:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['correo']) ?>" readonly>
             </div>

             <div class="col-md-4">
        <label class="form-label">Ocupacion:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['ocupacion']) ?>" readonly>
             </div>

             <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Datos del la Madre</h5></div>
        <div class="card-body">

             <div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Mamá:</label>
        <input type="text" class="form-control"
               value="<?= htmlspecialchars($paciente['mama']) ?>" readonly>
    </div>

    <div class="col-md-4">
        <label class="form-label">Fecha de Nacimiento:</label>
        <input type="text" class="form-control"
               value="<?= htmlspecialchars($paciente['fecha_mama']) ?>" readonly>
    </div>

    <div class="col-md-4">
        <label class="form-label">Teléfono:</label>
        <input type="text" class="form-control"
               value="<?= htmlspecialchars($paciente['telefono']) ?>" readonly>
    </div>

    <div class="col-md-4">
        <label class="form-label">Correo:</label>
        <input type="text" class="form-control"
               value="<?= htmlspecialchars($paciente['correo_mama']) ?>" readonly>
    </div>

    <div class="col-md-4">
        <label class="form-label">Ocupación:</label>
        <input type="text" class="form-control"
               value="<?= htmlspecialchars($paciente['ocupacion_mama']) ?>" readonly>
    </div>

    <div class="col-md-13 mb-4">
        <label class="form-label">Domicilio:</label>
        <input type="text" class="form-control"
               value="<?= htmlspecialchars($paciente['domicilio']) ?>" readonly>
    </div>
</div>

    <!-- ANTECEDENTES OBSTÉTRICOS -->
    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Antecedentes Obstétricos</h5></div>
        <div class="card-body">
            <!-- AGO, G, P, A, C en una sola línea -->
            <div class="d-flex flex-wrap gap-3 mb-3">
                <div>
                    <label class="form-label">AGO:</label>
                    <input class="form-control d-inline-block" style="width:80px;" value="<?= htmlspecialchars($paciente['AGO']) ?>" readonly>
                </div>
                <div>
                    <label class="form-label">G:</label>
                    <input class="form-control d-inline-block" style="width:80px;" value="<?= htmlspecialchars($paciente['G']) ?>" readonly>
                </div>
                <div>
                    <label class="form-label">P:</label>
                    <input class="form-control d-inline-block" style="width:80px;" value="<?= htmlspecialchars($paciente['P']) ?>" readonly>
                </div>
                <div>
                    <label class="form-label">A:</label>
                    <input class="form-control d-inline-block" style="width:80px;" value="<?= htmlspecialchars($paciente['A']) ?>" readonly>
                </div>
                <div>
                    <label class="form-label">C:</label>
                    <input class="form-control d-inline-block" style="width:80px;" value="<?= htmlspecialchars($paciente['C']) ?>" readonly>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Consultas en el embarazo:</label><input class="form-control" value="<?= htmlspecialchars($paciente['consultas_embarazo']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Inicio de vitaminas:</label><input class="form-control" value="<?= htmlspecialchars($paciente['inicio_vitaminas']) ?>" readonly></div>
                <div class="col-md-4"><label class="form-label">USG:</label><input class="form-control" value="<?= htmlspecialchars($paciente['usg']) ?>" readonly></div>
                
               <h6 >Vacunas en el embarazo</h6>

               <div class="col-md-3">
                <label class="form-label"> T.T </label>
                <input class="form-control" value="<?= $paciente['tt'] ? 'Sí' : 'No' ?>" readonly>
            </div>
                
                <div class="col-md-3">
                <label class="form-label"> Influenza </label>
                <input class="form-control" value="<?= $paciente['influenza'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label"> Covid </label>
                <input class="form-control" value="<?= $paciente['covid'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label"> U S R </label>
                <input class="form-control" value="<?= $paciente['usr'] ? 'Sí' : 'No' ?>" readonly>
            </div>
                <div class="col-md-6"><label class="form-label">Amenaza de Aborto:</label><input class="form-control" value="<?= htmlspecialchars($paciente['amenaza_aborto']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Infecciones Vaginales:</label><input class="form-control" value="<?= htmlspecialchars($paciente['infecciones_vaginales']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Amenaza de Parto:</label><input class="form-control" value="<?= htmlspecialchars($paciente['amenaza_parto']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Infecciones Urinarias:</label><input class="form-control" value="<?= htmlspecialchars($paciente['infecciones_urinarias']) ?>" readonly></div>
                <div class="col-md-4"><label class="form-label">Otros:</label><input class="form-control" value="<?= htmlspecialchars($paciente['otros']) ?>" readonly></div>
            </div>
        </div>
    </div>

    <!-- NACIMIENTO -->
    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Nacimiento</h5></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Nace en privado:</label><input class="form-control" value="<?= $paciente['nace_privado'] ? 'Sí' : 'No' ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">Nace en institucional:</label><input class="form-control" value="<?= $paciente['nace_institucional'] ? 'Sí' : 'No' ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">¿Cuál?:</label><input class="form-control" value="<?= htmlspecialchars($paciente['cual']) ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">Cesárea</label><input class="form-control" value="<?= $paciente['cesaria'] ? 'Sí' : 'No' ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">Parto</label><input class="form-control" value="<?= $paciente['parto'] ? 'Sí' : 'No' ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">¿Porque?</label><input class="form-control" value="<?= htmlspecialchars($paciente['porque']) ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">¿Cuantas semanas de nacimientos?</label><input class="form-control" value="<?= htmlspecialchars($paciente['semanas']) ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">¿Llora y respira al nacer?</label><input class="form-control" value="<?= htmlspecialchars($paciente['llora_respira']) ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">Peso (kg):</label><input class="form-control" value="<?= number_format($paciente['peso'], 3) ?> kg" readonly></div>
                <div class="col-md-3"><label class="form-label">Talla (cm):</label><input class="form-control" value="<?= htmlspecialchars($paciente['talla']) ?>" readonly></div>
                <div class="col-md-3"><label class="form-label">Apgar:</label><input class="form-control" value="<?= htmlspecialchars($paciente['apgar']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Onfalorexis:</label><input class="form-control" value="<?= htmlspecialchars($paciente['onfalorexis']) ?>" readonly></div>
                <div class="col-md-13"><label class="form-label">Observaciones:</label><textarea class="form-control" rows="3" readonly><?= htmlspecialchars($paciente['observaciones']) ?></textarea></div>

<div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Tamizaje </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-3">
                <label class="form-label"> Tamiz Metabolico </label>
                <input class="form-control" value="<?= $paciente['t_metabolico'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label"> Tamiz Cardiaco </label>
                <input class="form-control" value="<?= $paciente['t_cardiaco'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label"> Tamiz Oftalmologico </label>
                <input class="form-control" value="<?= $paciente['t_oftalmologico'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label"> Tamiz Cadera </label>
                <input class="form-control" value="<?= $paciente['t_cadera'] ? 'Sí' : 'No' ?>" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label"> Tamiz Auditivo</label>
                <input class="form-control" value="<?= $paciente['t_auditivo'] ? 'Sí' : 'No' ?>" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label"> Tamiz Testicular </label>
                <input class="form-control" value="<?= $paciente['t_testicular'] ? 'Sí' : 'No' ?>" readonly>
            </div>

           <div class="col-md-6">
            <label class="form-label">Observaciones:</label>
            <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($paciente['t_observaciones']) ?></textarea></div>


            </div>
        </div>
    </div>
    <!-- VACUNACIÓN -->
     
<!-- =========================
     VACUNACIÓN
========================= -->

<?php

// Obtener vacunas del checklist actual
$sqlVac = "SELECT vacuna FROM vacunas WHERE paciente_id = $paciente_id";
$resVac = $conn->query($sqlVac);

$aplicadas = [];

if ($resVac && $resVac->num_rows > 0) {

    while ($row = $resVac->fetch_assoc()) {

        $aplicadas[] = strtolower(trim($row['vacuna']));

    }
}


// Vacunas del checklist
$vacunasLista = [
    "BCG",
    "Hepatitis B",
    "Hexavalente",
    "Rotavirus",
    "DTP",
    "Neumococo",
    "Triple Viral",
    "Varicela",
    "Meningococo",
    "Hepatitis A",
    "VPH",
    "SR",
    "Influenza",
    "T.T"
];


// Edades
$edades = [
    "Nacimiento",
    "2 meses",
    "4 meses",
    "6 meses",
    "12 meses",
    "18 meses",
    "2 años",
    "3 años",
    "4 años",
    "5 años",
    "6 años",
    "9 años"
];


// Esquema
$mapaEdades = [

    "BCG" => [
        "Nacimiento"
    ],

    "Hepatitis B" => [
        "Nacimiento",
        "2 meses",
        "4 meses",
        "6 meses"
    ],

    "Hexavalente" => [
        "2 meses",
        "4 meses",
        "6 meses",
        "18 meses"
    ],

    "Rotavirus" => [
        "2 meses",
        "4 meses"
    ],

    "DTP" => [
        "4 años"
    ],

    "Neumococo" => [
        "2 meses",
        "4 meses",
        "12 meses"
    ],

    "Triple Viral" => [
        "12 meses"
    ],

    "Varicela" => [
        "12 meses"
    ],

    "Meningococo" => [
        "2 meses"
    ],

    "Hepatitis A" => [
        "2 años"
    ],

    "VPH" => [
        "9 años"
    ],

    "SR" => [
        "12 meses",
        "18 meses",
        "6 años"
    ],

    "Influenza" => [
        "6 meses",
        "2 años",
        "6 años"
    ],

    "T.T" => [
        "3 años",
        "5 años"
    ]

];

?>

<div class="card card-soft mb-4">

    <div class="card-header section-header">

        <h5 class="mb-0">
            Vacunación
        </h5>

    </div>


    <div class="card-body">


        <!-- MENSAJE -->

        <div
            id="mensaje"
            class="alert alert-success text-center"
            style="display:none;"
        >
            Vacunación guardada correctamente
        </div>


        <!-- =========================
             CHECKLIST
        ========================== -->

        <form
            id="formVacunas"
            method="POST"
        >

            <input
                type="hidden"
                name="paciente_id"
                value="<?= $paciente_id ?>"
            >


            <div class="table-responsive">

                <table
                    class="table table-bordered text-center align-middle mb-0"
                >

                    <thead class="table-light">

                        <tr>

                            <th class="text-start">
                                Vacuna
                            </th>

                            <?php foreach ($edades as $edad): ?>

                                <th>
                                    <?= htmlspecialchars($edad) ?>
                                </th>

                            <?php endforeach; ?>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($vacunasLista as $vacuna): ?>

                            <tr>

                                <td class="text-start">

                                    <strong>
                                        <?= htmlspecialchars($vacuna) ?>
                                    </strong>

                                </td>


                                <?php foreach ($edades as $edad): ?>

                                    <?php

                                    $valor = $vacuna . "_" . $edad;

                                    $valor_normalizado =
                                        strtolower(trim($valor));

                                    $aplicada =
                                        in_array(
                                            $valor_normalizado,
                                            $aplicadas
                                        );

                                    ?>


                                    <td
                                        class="<?= $aplicada ? 'table-success' : '' ?>"
                                    >

                                        <?php if (
                                            in_array(
                                                $edad,
                                                $mapaEdades[$vacuna]
                                            )
                                        ): ?>

                                            <input
                                                type="checkbox"
                                                class="vacuna-checkbox"
                                                name="vacunas[]"
                                                value="<?= htmlspecialchars($valor) ?>"
                                                <?= $aplicada ? 'checked' : '' ?>
                                            >

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <!-- =========================
                 BOTONES
            ========================== -->

            <div
                class="mt-3 d-flex justify-content-end gap-2"
            >

                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    Guardar Checklist

                </button>


                <button
                    type="button"
                    class="btn btn-success"
                    id="btnAgregarVacuna"
                >

                    <i class="bi bi-plus-circle"></i>

                    Agregar vacuna

                </button>

            </div>

        </form>


        <!-- =========================
             FORMULARIO NUEVA VACUNA
        ========================== -->

       <div id="formNuevaVacuna" class="card mt-4" style="display:none;">

    <div class="card-header bg-success text-white">
        <strong>Agregar vacuna aplicada</strong>
    </div>

    <div class="card-body">

        <div class="row">

            <!-- NOMBRE DE VACUNA -->
            <div class="col-md-5">

                <label class="form-label">
                    Nombre de la vacuna
                </label>

                <input
                    type="text"
                    id="nombreVacuna"
                    class="form-control"
                    placeholder="Ej. Varicela"
                >

            </div>


            <!-- DOSIS -->
            <div class="col-md-3">

                <label class="form-label">
                    Dosis
                </label>

                <select
                    id="numeroDosis"
                    class="form-select"
                >

                    <option value="1">
                        Dosis 1
                    </option>

                    <option value="2">
                        Dosis 2
                    </option>

                    <option value="3">
                        Dosis 3
                    </option>

                </select>

            </div>

        </div>


        <div class="row mt-3">

            <!-- FECHA -->
            <div class="col-md-5">

                <label class="form-label">
                    Fecha de aplicación
                </label>

                <input
                    type="date"
                    id="fechaVacuna"
                    class="form-control"
                >

            </div>


            <!-- LOTE -->
            <div class="col-md-5">

                <label class="form-label">
                    Lote
                </label>

                <input
                    type="text"
                    id="loteVacuna"
                    class="form-control"
                    placeholder="Número de lote"
                >

            </div>

        </div>


        <div class="mt-3">

            <button
                type="button"
                class="btn btn-success"
                id="guardarNuevaVacuna"
            >

                <i class="bi bi-save"></i>
                Guardar vacuna

            </button>


            <button
                type="button"
                class="btn btn-secondary"
                id="cancelarNuevaVacuna"
            >

                Cancelar

            </button>

        </div>

    </div>

</div>
                <!-- AQUÍ APARECERÁN LAS DOSIS -->


        <!-- =========================
             TABLA DE VACUNAS APLICADAS
        ========================== -->

        <div class="mt-4">

            <h5 class="mb-3"> VACUNAS APLICADAS</h5>


            <div class="table-responsive"> <table class="table table-bordered table-hover text-center">
                <thead class="table-success"> <tr>

                 <th> Vacuna </th>
                 <th> Dosis  </th>
                 <th> Fecha de aplicación </th>
                 <th> Lote </th>
                       
                  </tr>
                      </thead>         
                               

                    <tbody id="tablaVacunasAgregadas">

                        <tr>

                            <td
                                colspan="5"
                                class="text-center"
                            >

                                No hay vacunas registradas.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


    </div>

</div>


<!-- =========================
     JAVASCRIPT VACUNAS
========================= -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const pacienteId =
        new URLSearchParams(
            window.location.search
        ).get("id");


    const btnAgregar =
        document.getElementById(
            "btnAgregarVacuna"
        );


    const btnCancelar =
        document.getElementById(
            "cancelarNuevaVacuna"
        );


    const btnGuardar =
        document.getElementById(
            "guardarNuevaVacuna"
        );


    const formulario =
        document.getElementById(
            "formNuevaVacuna"
        );


    const nombreVacuna =
        document.getElementById(
            "nombreVacuna"
        );


    const numeroDosis =
        document.getElementById(
            "numeroDosis"
        );


    const fechaVacuna =
        document.getElementById(
            "fechaVacuna"
        );


    const loteVacuna =
        document.getElementById(
            "loteVacuna"
        );


    /* =========================
       ABRIR FORMULARIO
    ========================== */

    btnAgregar.addEventListener(
        "click",
        function () {

            formulario.style.display =
                "block";

            formulario.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

        }
    );


    /* =========================
       CANCELAR
    ========================== */

    btnCancelar.addEventListener(
        "click",
        function () {

            formulario.style.display =
                "none";

            limpiarFormulario();

        }
    );


    /* =========================
       GUARDAR
    ========================== */

    btnGuardar.addEventListener(
        "click",
        function () {


            const vacuna =
                nombreVacuna.value.trim();


            const dosis =
                numeroDosis.value;


            const fecha =
                fechaVacuna.value;


            const lote =
                loteVacuna.value.trim();


            /* VALIDAR */

            if (!vacuna) {

                alert(
                    "Escribe el nombre de la vacuna."
                );

                nombreVacuna.focus();

                return;

            }


            if (!fecha) {

                alert(
                    "Selecciona la fecha de aplicación."
                );

                fechaVacuna.focus();

                return;

            }


            if (!lote) {

                alert(
                    "Escribe el lote de la vacuna."
                );

                loteVacuna.focus();

                return;

            }


            /* ENVIAR */

            fetch(
                "guardar_vacuna_aplicada.php",
                {

                    method: "POST",

                    headers: {
                        "Content-Type":
                            "application/json"
                    },

                    body: JSON.stringify({

                        paciente_id:
                            pacienteId,

                        vacuna:
                            vacuna,

                        dosis:
                            dosis,

                        fecha:
                            fecha,

                        lote:
                            lote

                    })

                }
            )


            .then(
                response =>
                    response.json()
            )


            .then(
                data => {


                    if (
                        data.status === "ok"
                    ) {

                        alert(
                            "Vacuna guardada correctamente."
                        );


                        limpiarFormulario();


                        formulario.style.display =
                            "none";


                        cargarVacunas();


                    } else {

                        alert(
                            data.msg
                        );

                    }

                }
            )


            .catch(
                error => {

                    console.error(error);

                    alert(
                        "Ocurrió un error al guardar la vacuna."
                    );

                }
            );

        }
    );


    /* =========================
       LIMPIAR
    ========================== */

    function limpiarFormulario() {

        nombreVacuna.value = "";

        numeroDosis.value = "1";

        fechaVacuna.value = "";

        loteVacuna.value = "";

    }


    /* =========================
       CARGAR TABLA
    ========================== */

    function cargarVacunas() {


        fetch(
            "listar_vacunas_aplicadas.php?paciente_id="
            + pacienteId
        )


        .then(
            response =>
                response.json()
        )


        .then(
            data => {


                const tabla =
                    document.getElementById(
                        "tablaVacunasAgregadas"
                    );


                tabla.innerHTML = "";


                if (

                    data.status !== "ok" ||

                    data.vacunas.length === 0

                ) {

                    tabla.innerHTML = `

                        <tr>

                            <td
                                colspan="5"
                                class="text-center"
                            >

                                No hay vacunas registradas.

                            </td>

                        </tr>

                    `;

                    return;

                }


                data.vacunas.forEach(
                    vacuna => {


                        const fecha =
                            vacuna.fecha_aplicacion
                                .split("-")
                                .reverse()
                                .join("/");


                        tabla.innerHTML += `

                            <tr>

                                <td>
                                    ${vacuna.vacuna}
                                </td>

                                <td>
                                    Dosis ${vacuna.dosis}
                                </td>

                                <td>
                                    ${fecha}
                                </td>

                                <td>
                                    ${vacuna.lote}
                                </td>


                        `;

                    }
                );

            }
        )

        .catch(
            error => {

                console.error(
                    "Error al cargar vacunas:",
                    error
                );

            }
        );

    }


    /* CARGAR AL ABRIR */

    cargarVacunas();

});


/* =========================
   ELIMINAR
========================= */



</script>


<!-- ALIMENTACIÓN + DESARROLLO -->
<?php if ($desarrollo): ?>
<div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Alimentación</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">


            <div class="col-md-4">
                <label class="form-label">Lactancia Humana:</label>
                <input class="form-control" value="<?= $desarrollo['seno_materno'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">Fórmula:</label>
                <input class="form-control" value="<?= $desarrollo['formula'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">¿Cual?</label>
                <input class="form-control" value="<?= htmlspecialchars($desarrollo['cual']) ?>" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">Reflujo:</label>
                <input class="form-control" value="<?= htmlspecialchars($desarrollo['reflujo']) ?>" readonly>
                
            </div>

            <div class="col-md-4">
                <label class="form-label">Evacuaciones:</label>
                <input class="form-control" value="<?= htmlspecialchars($desarrollo['evacuaciones']) ?>" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">Dieta Complementaria:</label>
                <input class="form-control" value="<?= htmlspecialchars($desarrollo['ablactacion']) ?>" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">Dieta Actual:</label>
                <input class="form-control" value="<?= htmlspecialchars($desarrollo['dieta_actual']) ?>" readonly>
            </div>

        </div>
    </div>
</div>

<!-- CRECIMIENTO Y DESARROLLO -->
<div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Crecimiento y Desarrollo</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-3">
                <label class="form-label">Mirada Fija:</label>
                <input class="form-control" value="<?= $desarrollo['mirada_fija'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Sonrisa Social:</label>
                <input class="form-control" value="<?= $desarrollo['sonrisa_social'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Sedestación:</label>
                <input class="form-control" value="<?= $desarrollo['sedestacion'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Balbuceo:</label>
                <input class="form-control" value="<?= $desarrollo['balbuceo'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Gateo:</label>
                <input class="form-control" value="<?= $desarrollo['gateo'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Bipedestación:</label>
                <input class="form-control" value="<?= $desarrollo['bipedestacion'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Camina:</label>
                <input class="form-control" value="<?= $desarrollo['camina'] ? 'Sí' : 'No' ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Número de palabras:</label>
                <input class="form-control" value="<?= htmlspecialchars($desarrollo['palabras']) ?>" readonly>
            </div>

        </div>
    </div>
</div>

<?php else: ?>
<p class="text-muted">No se han registrado datos de desarrollo aún.</p>
<?php endif; ?>

  <!-- ANTECEDENTES FAMILIARES -->
<?php if ($ahf): ?>
<div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Antecedentes Familiares (AHF)</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Mamá:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['mama']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Papá:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['papa']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hermanos:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['hermanos']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Abuelos Paternos:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['abuelos_paternos']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Abuelos Maternos:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['abuelos_maternos']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tíos:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['tios']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Primos:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['primos']) ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Muertes Jóvenes en la Familia:</label>
                <input class="form-control" value="<?= htmlspecialchars($ahf['muertes_jovenes']) ?>" readonly>
            </div>

            <div class="col-12">
                <label class="form-label">Otros:</label>
                <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($ahf['otros']) ?></textarea>
            </div>

        </div>
    </div>
</div>
<?php endif; ?>

    <!-- ANTECEDENTES PERSONALES -->
    <?php if ($app): ?>
    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Antecedentes Personales (APP)</h5></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Fracturas:</label><input class="form-control" value="<?= htmlspecialchars($app['fracturas']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Alergias:</label><input class="form-control" value="<?= htmlspecialchars($app['alergias']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Cirugías:</label><input class="form-control" value="<?= htmlspecialchars($app['cirugias']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Hospitalizaciones:</label><input class="form-control" value="<?= htmlspecialchars($app['hospitalizaciones']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Transfusiones:</label><input class="form-control" value="<?= htmlspecialchars($app['transfusiones']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Exantemáticas:</label><input class="form-control" value="<?= htmlspecialchars($app['exantematicas']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Varicela:</label><input class="form-control" value="<?= htmlspecialchars($app['varicela']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Edad:</label><input class="form-control" value="<?= htmlspecialchars($app['varicela_edad']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Combe:</label><input class="form-control" value="<?= htmlspecialchars($app['combe']) ?>" readonly></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- HABITACIÓN Y CONTEXTO -->
    <?php if ($hab): ?>
    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Habitación y Contexto</h5></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Casa Propia:</label><input class="form-control" value="<?= htmlspecialchars($hab['casa_propia']) ?>" readonly></div>

                <div class="col-md-6">
    <label class="form-label">¿Cuenta con todos los servicios?</label>
    <div class="form-control d-flex align-items-center justify-content-around">
        <div class="d-flex align-items-center">
            <?php if ($hab['servicios'] == 'Sí'): ?>
                <i class="bi bi-check-circle-fill text-success me-1 fs-5"></i>
            <?php else: ?>
                <i class="bi bi-circle text-secondary me-1 fs-5"></i>
            <?php endif; ?>
            <span class="fw-semibold">Sí</span>
        </div>

        <div class="d-flex align-items-center">
            <?php if ($hab['servicios'] == 'No'): ?>
                <i class="bi bi-x-circle-fill text-danger me-1 fs-5"></i>
            <?php else: ?>
                <i class="bi bi-circle text-secondary me-1 fs-5"></i>
            <?php endif; ?>
            <span class="fw-semibold">No</span>
        </div>
    </div>
</div>

                <div class="col-md-6"><label class="form-label">Zoonosis:</label><input class="form-control" value="<?= htmlspecialchars($hab['zoonosis']) ?>" readonly></div>
                <div class="col-md-6"><label class="form-label">Notas Adicionales:</label><textarea class="form-control" rows="2" readonly><?= htmlspecialchars($hab['notas']) ?></textarea></div>
            </div>
        </div>
    </div>
    
    <?php endif; ?>

    <div class="d-flex justify-content-end mb-4">
        <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function(){
    const chks = document.querySelectorAll(".vacuna-checkbox");
    const form = document.getElementById("formVacunas");
    const msg = document.getElementById("mensaje");

    chks.forEach(c => {
        if (c.checked) c.closest("td").classList.add("vacuna-aplicada");
        c.addEventListener("change", () => {
            c.closest("td").classList.toggle("vacuna-aplicada", c.checked);
        });
    });

    form.addEventListener("submit", e => {
        e.preventDefault();
        const fd = new FormData(form);
        fetch("agregar_vacuna.php", { method: "POST", body: fd })
            .then(r => r.text())
            .then(() => {
                msg.style.display = "block";
                setTimeout(() => msg.style.display = "none", 3000);
            })
            .catch(() => alert("⚠️ Error al guardar vacunas"));
    });
});
</script>
</body>
</html>
