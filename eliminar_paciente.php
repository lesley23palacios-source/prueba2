<?php

include("seguridad.php");
verificarRol(['admin']);

$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

if (!isset($_GET['id'])) {
    die("Paciente no encontrado");
}
$id = intval($_GET['id']);

// Confirmación antes de borrar
if (isset($_POST['confirmar'])) {
    $sql = "DELETE FROM pacientes WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: listar_pacientes.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Paciente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <div class="alert alert-danger">
        <h4>Confirmación de eliminación</h4>
        <p>¿Estás seguro de que deseas eliminar este paciente? Esta acción <b>no se puede deshacer</b>.</p>
    </div>

    <form method="POST">
        <button type="submit" name="confirmar" class="btn btn-danger">Sí, eliminar</button>
        <a href="ver_paciente.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a>
    </form>

</body>
</html>