<?php
session_start();
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "msg" => "Error de conexión"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $paciente_id = intval($_POST['paciente_id']);
    $vacunas = isset($_POST['vacunas']) ? $_POST['vacunas'] : [];
    $vacunas = $_POST['vacuna_nombre'] ?? [];
    $fechas  = $_POST['fecha_aplicacion'] ?? [];
    $lotes   = $_POST['lote'] ?? [];  

    // Limpiar registros anteriores del paciente
    $conn->query("DELETE FROM vacunas WHERE paciente_id = $paciente_id");

    // Insertar las nuevas
    if (!empty($vacunas)) {
       $stmt = $conn->prepare("
       INSERT INTO vacunas
      (paciente_id, vacuna, fecha_aplicacion, lote)
      VALUES (?, ?, ?, ?)
      ");

        foreach ($vacunas as $i => $vacuna) {

    $nombre = trim($vacuna);
    $fecha  = $fechas[$i] ?? null;
    $lote   = trim($lotes[$i] ?? '');

    $stmt->bind_param(
        "isss",
        $paciente_id,
        $nombre,
        $fecha,
        $lote
    );

    $stmt->execute();
}

    echo json_encode(["status" => "ok"]);
    exit();
}

echo json_encode(["status" => "error", "msg" => "Petición inválida"]);
?>
