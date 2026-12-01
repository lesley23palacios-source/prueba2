<?php
include("conexion.php");

$paciente_id = intval($_GET['paciente_id']);
$tipo = $_GET['tipo'];

$sql = "SELECT * FROM graficas_puntos WHERE paciente_id = $paciente_id AND tipo_grafica = '$tipo'";
$res = $conn->query($sql);

$puntos = [];
while ($row = $res->fetch_assoc()) {
    $puntos[] = $row;
}

echo json_encode($puntos);
?>
