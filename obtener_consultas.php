<?php

$conn = new mysqli("localhost","root","","historia_clinicaa");

$sql = "
SELECT
a.*,
p.nombre
FROM agenda a
INNER JOIN pacientes p
ON p.id=a.paciente_id
";

$res = $conn->query($sql);

$eventos=[];

while($row=$res->fetch_assoc()){

    switch($row['prioridad']){

        case 'ALTA':
            $color='#ef4444';
        break;

        case 'MEDIA':
            $color='#f59e0b';
        break;

        default:
            $color='#3b82f6';
    }

    $eventos[]=[
        'id'=>$row['id'],
        'title'=>$row['nombre'],
        'start'=>$row['fecha_inicio'],
        'end'=>$row['fecha_fin'],
        'backgroundColor'=>$color,
        'borderColor'=>$color
    ];
}

echo json_encode($eventos);