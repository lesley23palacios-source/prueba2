<?php
$conn = new mysqli("localhost","root","","historia_clinicaa");
if ($conn->connect_error) {
    die("Error de conexión");
}

$paciente_id = intval($_POST['paciente_id'] ?? 0);
if ($paciente_id <= 0) {
    die("Paciente inválido");
}

$edades = $_POST['logros'] ?? [];

/* ==========================
   BORRAR REGISTROS ANTERIORES
   (evita duplicados)
========================== */
$del = $conn->prepare("DELETE FROM desarrollo_nino WHERE paciente_id = ?");
$del->bind_param("i", $paciente_id);
$del->execute();

/* ==========================
   INSERTAR NUEVOS LOGROS
========================== */
$sql = "
INSERT INTO desarrollo_nino
(paciente_id, edad_codigo, control_cabeza, vision, reflejos, motricidad, social, comunicacion, sueno, evacuaciones)
VALUES (?,?,?,?,?,?,?,?,?,?)
";

$ins = $conn->prepare($sql);
if (!$ins) {
    die("Error en prepare: ".$conn->error);
}

foreach ($edades as $edad_codigo => $c) {

    $control_cabeza = isset($c['control_cabeza']) ? 1 : 0;
    $vision         = isset($c['vision']) ? 1 : 0;
    $reflejos       = isset($c['reflejos']) ? 1 : 0;
    $motricidad     = isset($c['motricidad']) ? 1 : 0;
    $social         = isset($c['social']) ? 1 : 0;
    $comunicacion   = isset($c['comunicacion']) ? 1 : 0;
    $sueno          = isset($c['sueno']) ? 1 : 0;
    $evacuaciones   = isset($c['evacuaciones']) ? 1 : 0;

    $ins->bind_param(
        "iiiiiiiiii",
        $paciente_id,
        $edad_codigo,
        $control_cabeza,
        $vision,
        $reflejos,
        $motricidad,
        $social,
        $comunicacion,
        $sueno,
        $evacuaciones
    );

    $ins->execute();
}

header("Location: logros.php?id=$paciente_id&ok=1");
exit;