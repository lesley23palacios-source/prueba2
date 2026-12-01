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


$data = json_decode(
    file_get_contents("php://input"),
    true
);


$paciente_id =
    intval(
        $data["paciente_id"] ?? 0
    );


$vacuna =
    trim(
        $data["vacuna"] ?? ""
    );


$dosis =
    intval(
        $data["dosis"] ?? 1
    );


$fecha =
    $data["fecha"] ?? "";


$lote =
    trim(
        $data["lote"] ?? ""
    );


if (
    $paciente_id <= 0 ||
    empty($vacuna) ||
    empty($fecha) ||
    empty($lote)
) {

    echo json_encode([
        "status" => "error",
        "msg" => "Completa todos los datos."
    ]);

    exit;

}


if ($dosis < 1 || $dosis > 3) {

    echo json_encode([
        "status" => "error",
        "msg" => "La dosis debe ser 1, 2 o 3."
    ]);

    exit;

}


$stmt = $conn->prepare("
    INSERT INTO vacunas_aplicadas
    (
        paciente_id,
        vacuna,
        dosis,
        fecha_aplicacion,
        lote
    )
    VALUES (?, ?, ?, ?, ?)
");


$stmt->bind_param(
    "isiss",
    $paciente_id,
    $vacuna,
    $dosis,
    $fecha,
    $lote
);


if ($stmt->execute()) {

    echo json_encode([
        "status" => "ok"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "msg" => "No se pudo guardar la vacuna."
    ]);

}


$stmt->close();

$conn->close();

?>