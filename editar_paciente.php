<?php
include("seguridad.php");
verificarRol(['admin','medico']);

$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

// Validar ID
if (!isset($_GET['id'])) {
    die("Paciente no encontrado");
}
$id = intval($_GET['id']);

// Obtener datos del paciente
$result = $conn->query("SELECT * FROM pacientes WHERE id = $id");
if ($result->num_rows == 0) {
    die("Paciente no encontrado en la base de datos");
}
$paciente = $result->fetch_assoc();

// Si se envía el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capturar y limpiar datos
    $nombre                = $conn->real_escape_string($_POST['nombre']);
    $fecha                 = $_POST['fecha'];
    $fecha_nacimiento      = $conn->real_escape_string($_POST['fecha_nacimiento']);
    $edad_actual           = intval($_POST['edad_actual']);
    $genero                = $conn->real_escape_string($_POST['genero']);
    $tipo_sangre           = $conn->real_escape_string($_POST['tipo_sangre']);
    $alergias              = $conn->real_escape_string($_POST['alergias']);
    $tbf                   = $conn->real_escape_string($_POST['tbf']);

    //PAPA
    $papa                  = $conn->real_escape_string($_POST['papa']);
    $fecha_pa              = $conn->real_escape_string($_POST['fecha_pa']);
    $telefono_pa           = $conn->real_escape_string($_POST['telefono_pa']);
    $correo                = $conn->real_escape_string($_POST['correo']);
    $ocupacion             = $conn->real_escape_string($_POST['ocupacion']);

    //mama
    $mama                  = $conn->real_escape_string($_POST['mama']);
    $fecha_mama            = $conn->real_escape_string( $_POST['fecha_mama']);
    $telefono              = $conn->real_escape_string($_POST['telefono']);
    $correo_mama             = $conn->real_escape_string($_POST['correo_mama']);
    $ocupacion_mama        = $conn->real_escape_string($_POST['ocupacion_mama']);
    $domicilio             = $conn->real_escape_string($_POST['domicilio']);

    //Antecedentes
    $AGO                   = $conn->real_escape_string($_POST['AGO']);
    $G                     = intval($_POST['G']);
    $P                     = intval($_POST['P']);
    $A                     = intval($_POST['A']);
    $C                     = intval($_POST['C']);

    $consultas_embarazo    = $conn->real_escape_string($_POST['consultas_embarazo']);
    $inicio_vitaminas      = $conn->real_escape_string($_POST['inicio_vitaminas']);
    $usg                   = $conn->real_escape_string($_POST['usg']);
    
    //VACUNAS EMBARAZO
    $tt                    = isset($_POST['tt']) ? 1: 0;
    $influenza             = isset($_POST['influenza']) ? 1: 0;
    $covid                 = isset($_POST['covid']) ? 1: 0;
    $usr                   = isset($_POST['usr']) ? 1 : 0;

    //complicaciones
    $amenaza_aborto        = $conn->real_escape_string($_POST['amenaza_aborto']);
    $infecciones_vaginales = $conn->real_escape_string($_POST['infecciones_vaginales']);
    $amenaza_parto         = $conn->real_escape_string($_POST['amenaza_parto']);
    $infecciones_urinarias = $conn->real_escape_string($_POST['infecciones_urinarias']);
    $otros                 = $conn->real_escape_string($_POST['otros']);

    //nacimiento 
    $nace_privado          = isset($_POST['nace_privado']) ? 1 : 0;
    $nace_institucional    = isset($_POST['nace_institucional']) ? 1 : 0;
    $cual                  = $conn->real_escape_string($_POST['cual']);
    $cesaria               = isset($_POST['cesaria']) ? 1: 0;
    $parto                 = isset($_POST['parto']) ? 1: 0;
    $porque                = $conn->real_escape_string($_POST['porque']);
    $semanas               = $conn->real_escape_string($_POST['semanas']);
    $llora_respira         = $conn->real_escape_string($_POST['llora_respira']);

    $peso                  = floatval($_POST['peso']);
    $talla                 = floatval($_POST['talla']);
    $apgar                 = $conn->real_escape_string($_POST['apgar']);
    $onfalorexis           = $conn->real_escape_string($_POST['onfalorexis']);
    $observaciones         = $conn->real_escape_string($_POST['observaciones']);

    //TAMIZ
    $t_metabolico          = isset($_POST['t_metabolico']) ? 1 : 0;
    $t_cardiaco            = isset($_POST['t_cardiaco']) ? 1 : 0;
    $t_oftalmologico       = isset($_POST['t_oftalmologico']) ? 1 : 0;
    $t_cadera              = isset($_POST['t_cadera']) ? 1 : 0;
    $t_auditivo            = isset($_POST['t_auditivo']) ? 1 : 0;
    $t_testicular          = isset($_POST['t_testicular']) ? 1 : 0;


    // Actualizar en la base de datos
    $sql = "UPDATE pacientes SET
        nombre='$nombre',
        fecha='$fecha',
        fecha_nacimiento='$fecha_nacimiento',
        edad_actual=$edad_actual,
        genero='$genero',
        tipo_sangre='$tipo_sangre',
        alergias='$alergias',
        tbf='$tbf',

     
        papa='$papa',
        fecha_pa='$fecha_pa',
        telefono_pa='$telefono_pa',
        correo ='$correo',
        ocupacion ='$ocupacion',      
        mama='$mama',
        fecha_mama='$fecha_mama',
        telefono ='$telefono',
        correo_mama='$correo_mama',

        ocupacion_mama ='$ocupacion_mama',
        domicilio='$domicilio',
        AGO='$AGO',
        G=$G,
        P=$P,
        A=$A,
        C=$C,
        consultas_embarazo='$consultas_embarazo',
        inicio_vitaminas='$inicio_vitaminas',
        usg='$usg',
        tt='$tt',
        influenza='$influenza',
        covid='$covid',
        usr='$usr',
        amenaza_aborto='$amenaza_aborto',
        infecciones_vaginales='$infecciones_vaginales',
        amenaza_parto='$amenaza_parto',
        infecciones_urinarias='$infecciones_urinarias',
        otros='$otros',
        nace_privado=$nace_privado,
        nace_institucional=$nace_institucional,
        cual='$cual',
        cesaria='$cesaria',
        parto='$parto',
        porque='$porque',
        semanas='$semanas',
        llora_respira='$llora_respira',
        peso=$peso,
        talla=$talla,
        apgar='$apgar',
        onfalorexis='$onfalorexis',
        observaciones='$observaciones',
        t_metabolico='$t_metabolico',
        t_cardiaco='$t_cardiaco',
        t_oftalmologico='$t_oftalmologico',
        t_cadera='$t_cadera',
        t_auditivo='$t_auditivo',
        t_testicular='$t_testicular'
        WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: ver_paciente.php?id=$id");
        exit();
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Paciente</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f6f8fa}
.card-soft{border:0;border-radius:12px;box-shadow:0 6px 18px rgba(20,30,40,.08)}
.section-header{
    background:linear-gradient(90deg,#9abae0 0%,#f7faf5 100%);
    font-weight:600
}
label{font-weight:600}
</style>
</head>

<body class="p-4">

<form method="POST" class="container">
    
<form method="POST">

<center><h3>Editar Paciente  </h3></center>

<div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Datos Generales</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
    
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= $paciente['nombre'] ?>" class="form-control" required>
        </div>

    <div class="col-md-6">
    <label>Fecha:</label>
    <input type="date" name="fecha" id="fecha" class="form-control"value="<?php echo $paciente['fecha']; ?>"
           readonly>
</div>

        <div class="col-md-3">
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_nacimiento" value="<?= $paciente['fecha_nacimiento'] ?>" class="form-control">
        </div>
       <div class="col-md-3">
            <label>Edad Actual:</label>
            <input type="text" name="edad_actual" value="<?= $paciente['edad_actual'] ?>" class="form-control">
        </div>
        
       <div class="col-md-4">
            <label>Genero:</label>
            <input type="text" name="genero" value="<?= $paciente['genero'] ?>" class="form-control">
        </div>

         <div class="col-md-3">
            <label>Tipo De Sangre:</label>
            <input type="text" name="tipo_sangre" value="<?= $paciente['tipo_sangre'] ?>" class="form-control">
        </div>

        <div class="col-md-3">
            <label>TBF:</label>
            <input type="text" name="tbf" value="<?= $paciente['tbf'] ?>" class="form-control">
        </div>

         <div class="col-md-13">
            <label>Alergias:</label>
             <input type="text" name="alergias" value="<?= $paciente['alergias'] ?>" class="form-control">
        </div>
           

      <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Datos del Padre</h5></div>
        <div class="card-body">

         <div class="row g-3">
             <div class="col-md-4">
            <label>Papá:</label>
            <input type="text" name="papa" value="<?= $paciente['papa'] ?>" class="form-control">
        </div>

          <div class="col-md-4">
            <label>Fecha de nacimiento:</label>
            <input type="date" name="fecha_pa" value="<?= $paciente['fecha_pa'] ?>" class="form-control">
        </div>

          <div class="col-md-4">
            <label>telefono:</label>
            <input type="text" name="telefono_pa" value="<?= $paciente['telefono_pa'] ?>" class="form-control">
        </div>

        <div class="row g-3">
             <div class="col-md-4">
            <label> Correo:</label>
            <input type="text" name="correo" value="<?= $paciente['correo'] ?>" class="form-control">
        </div>

          <div class="col-md-4">
            <label>Ocupacion:</label>
            <input type="text" name="ocupacion" value="<?= $paciente['ocupacion'] ?>" class="form-control">
        </div>

        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Datos del la Madre</h5></div>
        <div class="card-body">

             <div class="row g-3">
    <div class="col-md-4">
            <label>Mamá:</label>
            <input type="text" name="mama" value="<?= $paciente['mama'] ?>" class="form-control">
        </div>

                 <div class="col-md-4">
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_mama" value="<?= $paciente['fecha_mama'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?= $paciente['telefono'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Correo:</label>
            <input type="text" name="correo_mama" value="<?= $paciente['correo_mama'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Ocupacion:</label>
            <input type="text" name="ocupacion_mama" value="<?= $paciente['ocupacion_mama'] ?>" class="form-control">
        </div>
        
        <div class="col-md-6 mb-3">
            <label>Domicilio:</label>
            <input type="text" name="domicilio" value="<?= $paciente['domicilio'] ?>" class="form-control">
        </div>
        
         <!-- ANTECEDENTES OBSTÉTRICOS -->
    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Antecedentes Obstétricos</h5></div>
        <div class="card-body">
            <!-- AGO, G, P, A, C en una sola línea -->
            <div class="d-flex flex-wrap gap-3 mb-3">
                <div>
<div class="d-flex flex-wrap gap-3 mb-3">
                <div><label class="from-label">AGO:</label>
            <input type="text" name="AGO" value="<?= $paciente['AGO'] ?>" class="form-control">
        </div>
 
        <div class="col"><label>G:</label><input type="text" name="G" value="<?= $paciente['G'] ?>" class="form-control"></div>
        <div class="col"><label>P:</label><input type="text" name="P" value="<?= $paciente['P'] ?>" class="form-control"></div>
        <div class="col"><label>A:</label><input type="text" name="A" value="<?= $paciente['A'] ?>" class="form-control"></div>
        <div class="col"><label>C:</label><input type="text" name="C" value="<?= $paciente['C'] ?>" class="form-control"></div>

         <div class="row g-3">
            <div class="col-md-4">
            <label>Consultas en el embarazo:</label><input type="text" name="consultas_embarazo" value="<?= $paciente['consultas_embarazo'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Inicio de vitaminas:</label>
            <input type="text" name="inicio_vitaminas" value="<?= $paciente['inicio_vitaminas'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>USG:</label>
            <input type="text" name="usg" value="<?= $paciente['usg'] ?>" class="form-control">
        </div>

        <div class="mb-4"><label>Vacunas en el embarazo</label>

      <div class="row g-3">
<div class="col-md-3">
            <input type="checkbox" name="tt" class="form-check-input" <?= $paciente['tt'] ? 'checked' : '' ?>>
            <label class="form-check-label">T.T</label>
        </div>

            <div class="col-md-3">
            <input type="checkbox" name="influenza" class="form-check-input" <?= $paciente['influenza'] ? 'checked' : '' ?>>
            <label class="form-check-label">Influenza</label>
        </div>

            <div class="col-md-3">
            <input type="checkbox" name="covid" class="form-check-input" <?= $paciente['covid'] ? 'checked' : '' ?>>
            <label class="form-check-label">Covid</label>
        </div>

        <div class="col-md-3">
            <input type="checkbox" name="usr" class="form-check-input" <?= $paciente['usr'] ? 'checked' : '' ?>>
            <label class="form-check-label">USR</label>
        </div>

        <div class="col-md-4">
            <label>Amenaza de aborto:</label><input type="text" name="amenaza_aborto" value="<?= $paciente['amenaza_aborto'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Infecciones vaginales:</label><input type="text" name="infecciones_vaginales" value="<?= $paciente['infecciones_vaginales'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Amenaza de parto:</label><input type="text" name="amenaza_parto" value="<?= $paciente['amenaza_parto'] ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Infecciones urinarias:</label><input type="text" name="infecciones_urinarias" value="<?= $paciente['infecciones_urinarias'] ?>" class="form-control">
        </div>

        <div class="col-md-8">
            <label>Otros:</label>
            <textarea name="otros" class="form-control"><?= $paciente['otros'] ?></textarea>
        </div>

        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Nacimiento</h5></div>
        <div class="card-body">
                <div class="row g-3">
        
        <div class="col-md-3">
            <input type="checkbox" name="nace_privado" class="form-check-input" <?= $paciente['nace_privado'] ? 'checked' : '' ?>>
            <label class="form-check-label">Nace en privado</label>
        </div>

        <div class="col-md-3">
            <input type="checkbox" name="nace_institucional" class="form-check-input" <?= $paciente['nace_institucional'] ? 'checked' : '' ?>>
            <label class="form-check-label">Nace en institucional</label>
        </div>

        <div class="col-md-6">
            <label>¿Cuál?:</label><input type="text" name="cual" value="<?= $paciente['cual'] ?>" class="form-control"></div>

        <div class="col-md-3">
            <input type="checkbox" name="cesaria" class="form-check-input" <?= $paciente['cesaria'] ? 'checked' : '' ?>>
            <label class="form-check-label">Cesaria</label>
        </div>

        <div class="col-md-3">
            <input type="checkbox" name="parto" class="form-check-input" <?= $paciente['parto'] ? 'checked' : '' ?>>
            <label class="form-check-label">Parto</label>
        </div>

        <div class="col-md-6">
            <label>¿Porque?</label><input type="text" name="porque" value="<?= $paciente['porque'] ?>" class="form-control">
        </div>
        <div class="col-md-6">
            <label>¿Cuantas semanas de nacimientos?</label><input type="text" name="semanas" value="<?= $paciente['semanas'] ?>" class="form-control">
        </div>
        <div class="col-md-6">
            <label>Llora y respira al nacer:</label><input type="text" name="llora_respira" value="<?= $paciente['llora_respira'] ?>" class="form-control">
        </div>

<div class="row g-3">

      <div class="col-md-4">
        <label>Peso (kg):</label><input type="number" step="0.001" name="peso" value="<?= $paciente['peso'] ?>" class="form-control">
    </div>

        <div class="col-md-4">
            <label>Talla (cm):</label><input type="number" step="0.01" name="talla" value="<?= $paciente['talla'] ?>" class="form-control">
        </div>
        <div class="col-md-4">
            <label>Apgar:</label><input type="text" name="apgar" value="<?= $paciente['apgar'] ?>" class="form-control">
        </div>

        <div class="col-md-13">
            <label>Onfalorexis:</label><input type="text" name="onfalorexis" value="<?= $paciente['onfalorexis'] ?>" class="form-control"></div>

       <div class="col-md-13">
            <label>Observaciones:</label>
            <textarea name="observaciones" class="form-control"><?= $paciente['observaciones'] ?></textarea>
        </div>
    </div>

    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Tamizaje</h5></div>
        <div class="card-body">
            <div class="row g-3">
        
        <hr>

    <div class="row g-3">
            <div class="col-md-3">
            <input type="checkbox" name="t_metabolico" class="form-check-input" <?= $paciente['t_metabolico'] ? 'checked' : '' ?>>
            <label class="form-check-label">Tamiz Metabolico</label>
        </div>

            <div class="col-md-3">
            <input type="checkbox" name="t_cardiaco" class="form-check-input" <?= $paciente['t_cardiaco'] ? 'checked' : '' ?>>
            <label class="form-check-label">Tamiz Cardiaco</label>
        </div>

         <div class="col-md-3">
            <input type="checkbox" name="t_oftalmologico" class="form-check-input" <?= $paciente['t_oftalmologico'] ? 'checked' : '' ?>>
            <label class="form-check-label">Tamiz Oftalmologico</label>
        </div>

         <div class="col-md-3">
            <input type="checkbox" name="t_cadera" class="form-check-input" <?= $paciente['t_cadera'] ? 'checked' : '' ?>>
            <label class="form-check-label">Tamiz Cadera</label>
        </div>

        <div class="col-md-3">
            <input type="checkbox" name="t_auditivo" class="form-check-input" <?= $paciente['t_auditivo'] ? 'checked' : '' ?>>
            <label class="form-check-label">Tamiz Auditivo</label>
        </div>

        <div class="col-md-3">
            <input type="checkbox" name="t_testicular" class="form-check-input" <?= $paciente['t_testicular'] ? 'checked' : '' ?>>
            <label class="form-check-label">Tamiz Testicular</label>
        </div>
        <hr>

    <div class="d-flex justify-content-end mb-4">
 <button type="submit" class="btn btn-primary"> Guardar Cambios</button>

 
<div class="col-md-4">
   <center> <a href="ver_paciente.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a></center>
</form>

</body>
</html>
