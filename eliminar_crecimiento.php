<?php

session_start();

require_once 'conexion.php';


$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

$id_paciente = filter_input(
    INPUT_GET,
    'paciente',
    FILTER_VALIDATE_INT
);


if (!$id || !$id_paciente) {
    die("Datos no válidos.");
}


$sql = "
    DELETE FROM crecimiento
    WHERE id = ?
      AND id_paciente = ?
";


$stmt = $conn->prepare($sql);

if (!$stmt) {
    die(
        "Error al preparar eliminación: "
        . $conn->error
    );
}


$stmt->bind_param(
    "ii",
    $id,
    $id_paciente
);


if ($stmt->execute()) {

    $stmt->close();

    header(
        "Location: crecimiento.php?id="
        . $id_paciente
        . "&eliminado=1"
    );

    exit;

}


$error = $stmt->error;

$stmt->close();

die(
    "No se pudo eliminar la medición: "
    . $error
);