<?php
include("conexion.php");

$id_paciente = $_POST['id_paciente'];
$fecha = $_POST['fecha'];
$edad = $_POST['edad'];
$peso = $_POST['peso'];
$talla = $_POST['talla'];
$temp = $_POST['temperatura'];
$sat = $_POST['saturacion'];
$fc = $_POST['fc'];
$fr = $_POST['fr'];
$pc = $_POST['pc'];
$fa = $_POST['fa'];
$idx = $_POST['idx']; 
$diagnostico = $_POST['diagnostico'];
$notas = $_POST['notas'];

$sql = "INSERT INTO notas_evolucion 
(id_paciente, fecha, edad, peso, talla, temperatura, saturacion, fc, fr, pc, fa, idx, diagnostico, notas)
VALUES 
('$id_paciente','$fecha','$edad','$peso','$talla','$temp','$sat','$fc','$fr','$pc','$fa', 'idx','$diagnostico','$notas')";

if (mysqli_query($conn, $sql)) {
    echo "ok";
} else {
    echo "error";
} 

$id_diagnostico = $_POST['id_diagnostico'];

$sql = "INSERT INTO notas_evolucion 
(id_paciente, fecha, edad, id_diagnostico) 
VALUES 
('$id_paciente', '$fecha', '$edad', '$id_diagnostico')";


$sql = "SELECT n.*, d.nombre AS diagnostico
        FROM notas_evolucion n
        LEFT JOIN diagnosticos d 
        ON n.id_diagnostico = d.id
        WHERE n.id_paciente = $id_paciente";

$result = $conn->query($sql);
?>
