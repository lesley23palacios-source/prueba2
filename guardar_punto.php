<?php
include("seguridad.php");
include("conexion.php"); // tu conexión MySQL

$paciente_id = intval($_POST['paciente_id']);
$tipo = $_POST['tipo'];
$x = floatval($_POST['x']);
$y = floatval($_POST['y']);
$edad = isset($_POST['edad']) ? floatval($_POST['edad']) : null;
$medida = isset($_POST['medida']) ? floatval($_POST['medida']) : null;
$fecha = date("Y-m-d");

$sql = "INSERT INTO graficas_puntos (paciente_id, tipo_grafica, x, y, edad_meses, medida, fecha_registro)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isdddss", $paciente_id, $tipo, $x, $y, $edad, $medida, $fecha);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "ERROR: " . $conn->error;
}
?>
