<?php

header('Content-Type: application/json');

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "historia_clinicaa"
);


if ($conn->connect_error) {

    echo json_encode([
        "status" => "error",
        "msg" => "Error de conexión"
    ]);

    exit;

}


$paciente_id =
    intval(
        $_GET["paciente_id"] ?? 0
    );


$stmt = $conn->prepare("
    SELECT
        id,
        vacuna,
        dosis,
        fecha_aplicacion,
        lote
    FROM vacunas_aplicadas
    WHERE paciente_id = ?
    ORDER BY vacuna ASC, dosis ASC
");


$stmt->bind_param(
    "i",
    $paciente_id
);


$stmt->execute();


$result =
    $stmt->get_result();


$vacunas = [];


while (
    $row =
        $result->fetch_assoc()
) {

    $vacunas[] =
        $row;

}


$stmt->close();

$conn->close();


echo json_encode([
    "status" => "ok",
    "vacunas" => $vacunas
]);

?>