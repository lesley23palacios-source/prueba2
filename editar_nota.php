<?php
include("seguridad.php");
verificarRol(['admin','medico']);

$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

if (!isset($_GET['id']) || !isset($_GET['paciente'])) {
    die("Nota no encontrada.");
}

$id_nota = intval($_GET['id']);
$id_paciente = intval($_GET['paciente']);

// --- Obtener datos actuales de la nota ---
$sql = "SELECT * FROM notas_evolucion WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_nota);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Nota no encontrada.");
}

$nota = $result->fetch_assoc();

// --- Guardar cambios ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = $_POST['fecha'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $talla = $_POST['talla'];
    $temperatura = $_POST['temperatura'];
    $saturacion = $_POST['saturacion'];
    $fc = $_POST['fc'];
    $fr = $_POST['fr'];
    $pc = $_POST['pc'];
    $fa = $_POST['fa'];
    $diagnostico = $_POST['diagnostico'];
    $notas = $_POST['notas'];

    $sql = "UPDATE notas_evolucion SET fecha=?, edad=?, peso=?, talla=?, temperatura=?, saturacion=?, fc=?, fr=?, pc=?, fa=?, diagnostico=?, notas=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssi", $fecha, $edad, $peso, $talla, $temperatura, $saturacion, $fc, $fr, $pc, $fa, $diagnostico, $notas, $id_nota);

    if ($stmt->execute()) {
        header("Location: ver_notas.php?id=$id_paciente");
        exit();
    } else {
        $error = "Error al guardar los cambios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Nota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="listar_pacientes.php">🏥 Dr. Marcos R. Vazquez Chavarria</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="ver_notas.php?id=<?php echo $id_paciente; ?>">Volver</a></li>
    </ul>
  </div>
</nav>

<div class="container">
  <h3 class="mb-3 text-primary">Editar Nota de Evolución</h3>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="row mb-3">
      <div class="col-md-3">
        <label class="form-label">Fecha:</label>
        <input type="date" name="fecha" value="<?php echo htmlspecialchars($nota['fecha']); ?>" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Edad:</label>
        <input type="text" name="edad" value="<?php echo htmlspecialchars($nota['edad']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Peso (kg):</label>
        <input type="number" step="0.01" name="peso" value="<?php echo htmlspecialchars($nota['peso']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Talla (cm):</label>
        <input type="number" step="0.1" name="talla" value="<?php echo htmlspecialchars($nota['talla']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Temp (°C):</label>
        <input type="number" step="0.1" name="temperatura" value="<?php echo htmlspecialchars($nota['temperatura']); ?>" class="form-control">
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-2">
        <label class="form-label">Sat (%):</label>
        <input type="number" step="0.1" name="saturacion" value="<?php echo htmlspecialchars($nota['saturacion']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">FC:</label>
        <input type="number" name="fc" value="<?php echo htmlspecialchars($nota['fc']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">FR:</label>
        <input type="number" name="fr" value="<?php echo htmlspecialchars($nota['fr']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">PC (cm):</label>
        <input type="number" step="0.1" name="pc" value="<?php echo htmlspecialchars($nota['pc']); ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">FA (cm):</label>
        <input type="number" step="0.1" name="fa" value="<?php echo htmlspecialchars($nota['pc']); ?>" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Vacunacion:</label>
      <textarea name="diagnostico" class="form-control" rows="2"><?php echo htmlspecialchars($nota['vacunacion']); ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Crecimiento y Desarrollo:</label>
      <textarea name="notas" class="form-control" rows="5"><?php echo htmlspecialchars($nota['crecimiento']); ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Alimentacion:</label>
      <textarea name="notas" class="form-control" rows="5"><?php echo htmlspecialchars($nota['alimentacion']); ?></textarea>
    </div>

    <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
    <a href="ver_notas.php?id=<?php echo $id_paciente; ?>" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
</body>
</html>
