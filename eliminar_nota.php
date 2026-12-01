<?php
include("seguridad.php");
verificarRol(['admin','medico']);

$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

if (!isset($_GET['id']) || !isset($_GET['paciente'])) {
    die("Petición inválida.");
}

$id_nota = intval($_GET['id']);
$id_paciente = intval($_GET['paciente']);

$sql = "DELETE FROM notas_evolucion WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_nota);

if ($stmt->execute()) {
    header("Location: ver_notas.php?id=$id_paciente");
    exit();
} else {
    echo "<script>alert('Error al eliminar la nota.'); window.location='ver_notas.php?id=$id_paciente';</script>";
}
?>
