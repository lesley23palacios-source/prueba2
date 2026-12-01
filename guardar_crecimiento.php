<?php

session_start();

// Cargar la conexión PDO
require_once __DIR__ . '/conexion.php';

// Verificar que la conexión exista
if (!isset($pdo) || !($pdo instanceof PDO)) {
    die("Error: no se encontró una conexión PDO válida en \$pdo. Revisa conexion.php.");
}

// ========================================
// VERIFICAR MÉTODO
// ========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Solicitud no válida.");
}

// ========================================
// DATOS
// ========================================

$id_paciente = filter_input(
    INPUT_POST,
    'id_paciente',
    FILTER_VALIDATE_INT
);

$fecha = $_POST['fecha'] ?? '';
$edad_meses = $_POST['edad_meses'] ?? '';
$peso = $_POST['peso'] ?? null;
$talla = $_POST['talla'] ?? null;
$perimetro_cefalico = $_POST['perimetro_cefalico'] ?? null;
$observaciones = trim($_POST['observaciones'] ?? '');

// ========================================
// VALIDAR PACIENTE
// ========================================

if (!$id_paciente) {
    die("Paciente no válido.");
}

// ========================================
// VALIDAR FECHA
// ========================================

if (empty($fecha)) {
    die("La fecha es obligatoria.");
}

// ========================================
// VALIDAR EDAD
// ========================================

if (
    $edad_meses === '' ||
    !is_numeric($edad_meses) ||
    $edad_meses < 0
) {
    die("La edad en meses no es válida.");
}

// Convertir edad a número
$edad_meses = (float)$edad_meses;

// ========================================
// CONVERTIR CAMPOS OPCIONALES
// ========================================

$peso = (
    $peso !== '' &&
    $peso !== null
) ? (float)$peso : null;

$talla = (
    $talla !== '' &&
    $talla !== null
) ? (float)$talla : null;

$perimetro_cefalico = (
    $perimetro_cefalico !== '' &&
    $perimetro_cefalico !== null
) ? (float)$perimetro_cefalico : null;

// ========================================
// VERIFICAR QUE EXISTA EL PACIENTE
// ========================================

$sqlPaciente = "
    SELECT id
    FROM pacientes
    WHERE id = :id_paciente
    LIMIT 1
";

try {
    $stmtPaciente = $pdo->prepare($sqlPaciente);

    $stmtPaciente->execute([
        ':id_paciente' => $id_paciente
    ]);

    $resultPaciente = $stmtPaciente->fetch();

    if (!$resultPaciente) {
        die("El paciente no existe.");
    }

    // ========================================
    // INSERTAR MEDICIÓN
    // ========================================

    $sql = "
        INSERT INTO crecimiento (
            id_paciente,
            fecha,
            edad_meses,
            peso,
            talla,
            perimetro_cefalico,
            observaciones
        )
        VALUES (
            :id_paciente,
            :fecha,
            :edad_meses,
            :peso,
            :talla,
            :perimetro_cefalico,
            :observaciones
        )
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_paciente' => $id_paciente,
        ':fecha' => $fecha,
        ':edad_meses' => $edad_meses,
        ':peso' => $peso,
        ':talla' => $talla,
        ':perimetro_cefalico' => $perimetro_cefalico,
        ':observaciones' => $observaciones
    ]);

    // ========================================
    // GUARDAR
    // ========================================

    header(
        "Location: crecimiento.php?id="
        . $id_paciente
        . "&guardado=1"
    );

    exit;

} catch (PDOException $e) {

    die(
        "No se pudo guardar la medición: "
        . $e->getMessage()
    );
}
