<?php

$conn=new mysqli(
"localhost",
"root",
"",
"historia_clinicaa"
);

$id=$_POST['id'];
$inicio=$_POST['inicio'];
$fin=$_POST['fin'];

$stmt=$conn->prepare("
UPDATE agenda
SET
fecha_inicio=?,
fecha_fin=?
WHERE id=?
");

$stmt->bind_param(
"ssi",
$inicio,
$fin,
$id
);

$stmt->execute();

echo "OK";