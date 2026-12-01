<?php
session_start();
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");


// Verifica sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
// Contar pacientes
$sqlPacientes = "SELECT COUNT(*) as total FROM pacientes";
$resPacientes = $conn->query($sqlPacientes);
$totalPacientes = $resPacientes->fetch_assoc()['total'];


// Último paciente registrado
$sqlUltimo = "SELECT id, nombre, fecha FROM pacientes ORDER BY id DESC LIMIT 1";
$resUltimo = $conn->query($sqlUltimo); 

$ultimoPaciente = null;
if ($resUltimo && $resUltimo->num_rows > 0) {
    $ultimoPaciente = $resUltimo->fetch_assoc();
}


// Contar usuarios (solo si es admin)
$totalUsuarios = 0;
if ($_SESSION['rol'] == 'admin') {
    $sqlUsuarios = "SELECT COUNT(*) as total FROM usuarios";
    $resUsuarios = $conn->query($sqlUsuarios);
    $totalUsuarios = $resUsuarios->fetch_assoc()['total'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Menú Principal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="menu.css" rel="stylesheet">
  <style>
    body {
      padding-top: 70px;
      background-color: #f8f9fa;
    }
    .menu-card, .stats-card {
      transition: transform 0.2s ease-in-out;
      cursor: pointer;
      border-radius: 15px;    }
    .menu-card:hover, .stats-card:hover {
      transform: scale(1.05);
      background-color: #e9f2ff;
    }
    .stats-card {
      background: linear-gradient(135deg, #063b8aff, #00b4d8);
      color: white;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <!-- Navbar fijo -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color:#0d6efd;">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="menu.php">🏥 Dr. Marcos R. Vazquez Chavarria</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-white" href="logout.php">Cerrar Sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Resumen rápido -->
  <div class="container mt-4">
    <div class="row g-4 mb-4">
      <!-- Pacientes -->
      <div class="col-md-4">
        <div class="card stats-card shadow text-center p-4">
          <h2>👶 <?php echo $totalPacientes; ?></h2>
          <p class="mb-0">Pacientes Registrados</p>
        </div>
      </div>

      <!-- Último paciente (clicable) -->
      <div class="col-md-4">
        <?php if ($ultimoPaciente): ?>
          <a href="ver_paciente.php?id=<?php echo $ultimoPaciente['id']; ?>" class="stats-card d-block text-center shadow p-4 text-decoration-none">
            <h4>🕒 Último Paciente</h4>
            <p class="fw-bold mb-1"><?php echo $ultimoPaciente['nombre']; ?></p>
            <small><?php echo date("d/m/Y", strtotime($ultimoPaciente['fecha'])); ?></small>
          </a>
        <?php else: ?>
          <div class="stats-card shadow text-center p-4">
            <h4>🕒 Último Paciente</h4>
            <p class="mb-0">No hay registros</p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Usuarios (solo admin) -->
      <?php if ($_SESSION['rol'] == 'admin'): ?>
      <div class="col-md-4">
        <div class="card stats-card shadow text-center p-4">
          <h2>👨‍⚕️ <?php echo $totalUsuarios; ?></h2>
          <p class="mb-0">Usuarios Activos</p>
        </div>
      </div>
      <?php endif; ?>
    </div>

   <!-- Menú principal -->
<div class="row g-4">
  <div class="col-md-4">
    <a href="nuevo_paciente.php" class="text-decoration-none">
      <div class="card menu-card shadow text-center p-4">
        <h4>➕ Agregar Paciente</h4>
        <p>Registrar un nuevo paciente en el sistema.</p>
      </div>
    </a>
  </div>

  <div class="col-md-4">
    <a href="listar_pacientes.php" class="text-decoration-none">
      <div class="card menu-card shadow text-center p-4">
        <h4>📋 Listar Pacientes</h4>
        <p>Ver, editar o eliminar pacientes registrados.</p>
      </div>
    </a>
  </div>

  <?php if ($_SESSION['rol'] == 'admin'): ?>
  <div class="col-md-4">
    <a href="usuarios.php" class="text-decoration-none">
      <div class="card menu-card shadow text-center p-4">
        <h4>👥 Usuarios</h4>
        <p>Administrar usuarios del sistema.</p>6
      </div>
    </a>
  </div>

   
  <div class="col-md-4">
    <a href="agenda.php" class="text-decoration-none">
      <div class="card menu-card shadow text-center p-4">
        <h4>Agenda</h4>
        <p>Citas y Horarios disponibles</p>
      </div>
    </a>
  </div>


  <div class="col-md-4">
    <a href="grafica_enfermedades.php" class="text-decoration-none">
      <div class="card menu-card shadow text-center p-4">
        <h4>📊 Ver gráfica de enfermedades</h4>
        <p>Visualiza los diagnósticos más frecuentes y filtra por fechas.</p>
      </div>
    </a>
  </div>

  
  <?php endif; ?>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
