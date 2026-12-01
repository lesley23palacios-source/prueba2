<?php
session_start();

$conn = new mysqli("localhost","root","","historia_clinicaa");

if($conn->connect_error){
    die("Error de conexión");
}

$usuario_id = $_SESSION['id'] ?? 0;
$rol = $_SESSION['rol'] ?? '';

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Agenda Médica</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet'>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
    background:#f4f7fb;
    font-family:'Segoe UI';
}

/* CONTENEDOR */
.card-agenda{
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

/* FULLCALENDAR */

.fc .fc-toolbar-title{
    font-size:24px;
    font-weight:bold;
    color:#1e3a8a;
}

.fc-event{
    border:none !important;
    border-radius:10px !important;
    padding:4px !important;
    font-size:12px;
    cursor:pointer;
}

/* PRIORIDADES */

.prioridad-alta{
    background:#ef4444 !important;
}

.prioridad-media{
    background:#f59e0b !important;
}

.prioridad-baja{
    background:#3b82f6 !important;
}

/* MODAL */

.modal-content{
    border-radius:20px;
}

.form-control,
.form-select{
    border-radius:10px;
}

/* LISTA ESPERA */

.lista-espera{
    background:white;
    border-radius:20px;
    padding:20px;
    margin-top:20px;
}

.badge-prioridad{
    padding:6px 12px;
    border-radius:20px;
    color:white;
    font-size:11px;
}

.alta{
    background:#ef4444;
}

.media{
    background:#f59e0b;
}

.baja{
    background:#3b82f6;
}

</style>

</head>

<body>

<div class="container-fluid mt-4">

    <div class="card-agenda">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2>Agenda Médica</h2>

            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalCita">
                Nueva Consulta
            </button>

        </div>

        <div id="calendar"></div>

    </div>

    <!-- LISTA DE ESPERA -->

    <div class="lista-espera">

        <h4 class="mb-3">Lista de Espera</h4>

        <table class="table table-hover">

            <thead>

                <tr>
                    <th>Paciente</th>
                    <th>Prioridad</th>
                    <th>Motivo</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

<?php

$sql_espera = "
SELECT
a.*,
p.nombre
FROM agenda_consultas a
INNER JOIN pacientes p
ON p.id = a.paciente_id
WHERE a.estado='EN_ESPERA'
ORDER BY FIELD(
a.prioridad,
'ALTA',
'MEDIA',
'BAJA'
)
";

$conn_espera = $conn->query($sql_espera);

while($row = $conn_espera->fetch_assoc()){

    $clase = strtolower($row['prioridad']);

    echo "
    <tr>

        <td>{$row['nombre']}</td>

        <td>
            <span class='badge-prioridad $clase'>
                {$row['prioridad']}
            </span>
        </td>

        <td>{$row['motivo']}</td>

        <td>

            <button class='btn btn-success btn-sm'>
                Asignar
            </button>

        </td>

    </tr>
    ";
}


?>

            </tbody>

        </table>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade" id="modalCita">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="formCita">

                <div class="modal-header bg-primary text-white">

                    <h5>Nueva Consulta</h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <!-- PACIENTE -->

                    <div class="mb-3">

                        <label>Paciente</label>

                        <select name="paciente_id"
                                class="form-select"
                                required>

                            <option value="">
                                Seleccionar paciente
                            </option>

<?php

$pacientes = $conn->query("
SELECT id,nombre
FROM pacientes
ORDER BY nombre ASC
");

while($p = $pacientes->fetch_assoc()){

    echo "
    <option value='{$p['id']}'>
        {$p['nombre']}
    </option>
    ";
}

?>

                        </select>

                    </div>

                    <!-- MEDICO -->

                    <div class="mb-3">

                        <label>Médico</label>

                        <select name="medico_id"
                                class="form-select"
                                required>

                            <option value="">
                                Seleccionar médico
                            </option>

<?php

$medicos = $conn->query("
SELECT id,nombre
FROM usuarios
WHERE rol='medico'
");

while($m = $medicos->fetch_assoc()){

    echo "
    <option value='{$m['id']}'>
        {$m['nombre']}
    </option>
    ";
}

?>

                        </select>

                    </div>

                    <div class="row">

                        <!-- FECHA -->

                        <div class="col-md-4 mb-3">

                            <label>Fecha</label>

                            <input type="date"
                                   name="fecha"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- HORA -->

                        <div class="col-md-4 mb-3">

                            <label>Hora Inicio</label>

                            <input type="time"
                                   name="hora_inicio"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- FIN -->

                        <div class="col-md-4 mb-3">

                            <label>Hora Fin</label>

                            <input type="time"
                                   name="hora_fin"
                                   class="form-control"
                                   required>

                        </div>

                    </div>

                    <!-- PRIORIDAD -->

                    <div class="mb-3">

                        <label>Prioridad</label>

                        <select name="prioridad"
                                class="form-select">

                            <option value="BAJA">
                                BAJA
                            </option>

                            <option value="MEDIA">
                                MEDIA
                            </option>

                            <option value="ALTA">
                                ALTA
                            </option>

                        </select>

                    </div>

                    <!-- ESTADO -->

                    <div class="mb-3">

                        <label>Estado</label>

                        <select name="estado"
                                class="form-select">

                            <option value="PROGRAMADA">
                                PROGRAMADA
                            </option>

                            <option value="CONFIRMADA">
                                CONFIRMADA
                            </option>

                            <option value="EN_ESPERA">
                                EN ESPERA
                            </option>

                        </select>

                    </div>

                    <!-- MOTIVO -->

                    <div class="mb-3">

                        <label>Motivo</label>

                        <textarea name="motivo"
                                  class="form-control"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">

                        Guardar Consulta

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener(
'DOMContentLoaded',
function(){

let calendarEl=
document.getElementById('calendar');

let calendar=
new FullCalendar.Calendar(
calendarEl,
{

locale:'es',

initialView:'timeGridWeek',

firstDay:1,

hiddenDays:[0],

slotMinTime:'08:00:00',

slotMaxTime:'20:00:00',

editable:true,

droppable:true,

selectable:true,

allDaySlot:false,

height:'auto',

headerToolbar:{
left:'prev,next today',
center:'title',
right:'timeGridWeek,timeGridDay'
},

events:'obtener_consultas.php',

eventDrop:function(info){

let datos=
new FormData();

datos.append(
'id',
info.event.id
);

datos.append(
'inicio',
info.event.startStr
);

datos.append(
'fin',
info.event.endStr
);

fetch(
'mover_cita.php',
{
method:'POST',
body:datos
});

},

eventResize:function(info){

let datos=
new FormData();

datos.append(
'id',
info.event.id
);

datos.append(
'inicio',
info.event.startStr
);

datos.append(
'fin',
info.event.endStr
);

fetch(
'mover_cita.php',
{
method:'POST',
body:datos
});

},

eventClick:function(info){

Swal.fire({

title:info.event.title,

html:`
<b>Inicio:</b><br>
${info.event.start.toLocaleString()}
`,

showCancelButton:true,

confirmButtonText:'Atendida',

cancelButtonText:'Cerrar'

});

}

});

calendar.render();

});

</script>
</body>
</html>