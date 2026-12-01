<?php

$conn = new mysqli("localhost","root","","historia_clinicaa");

$paciente_id=$_POST['paciente_id'];
$medico_id=$_POST['medico_id'];

$fecha_inicio=
$_POST['fecha'].' '.$_POST['hora_inicio'].':00';

$fecha_fin=
$_POST['fecha'].' '.$_POST['hora_fin'].':00';

$titulo='Consulta';

$descripcion=$_POST['motivo'];

$prioridad=$_POST['prioridad'];

$estado=$_POST['estado'];

$validar=$conn->prepare("
SELECT id
FROM agenda
WHERE medico_id=?
AND fecha_inicio < ?
AND fecha_fin > ?
");

$validar->bind_param(
"iss",
$medico_id,
$fecha_fin,
$fecha_inicio
);

$validar->execute();

$r=$validar->get_result();

if($r->num_rows>0){

    echo "OCUPADO";
    exit;
}

$stmt=$conn->prepare("
INSERT INTO agenda
(
paciente_id,
medico_id,
titulo,
descripcion,
fecha_inicio,
fecha_fin,
prioridad,
estado
)
VALUES
(?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"iissssss",
$paciente_id,
$medico_id,
$titulo,
$descripcion,
$fecha_inicio,
$fecha_fin,
$prioridad,
$estado
);

$stmt->execute();

echo "OK";