<?php
include("seguridad.php");
verificarRol(['admin','medico']);

$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

if (!isset($_GET['id'])) {
    die("Paciente no encontrado");
}
$id = intval($_GET['id']);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ----------------------------
    // Desarrollo
    // ----------------------------
    $seno_materno   = isset($_POST['seno_materno']) ? 1 : 0;
    $formula        = isset($_POST['formula']) ? 1 : 0;
    $cual           =$_POST['CUAL'];
    $reflujo        = $_POST['reflujo'];
    $evacuaciones   = $_POST['evacuaciones'];
    $ablactacion    = $_POST['ablactacion'];
    $dieta_actual   = $_POST['dieta_actual'];
    $mirada_fija    = isset($_POST['mirada_fija']) ? 1 : 0;
    $sonrisa_social = isset($_POST['sonrisa_social']) ? 1 : 0;
    $sedestacion    = isset($_POST['sedestacion']) ? 1 : 0;
    $balbuceo       = isset($_POST['balbuceo']) ? 1 : 0;
    $gateo          = isset($_POST['gateo']) ? 1 : 0;
    $bipedestacion  = isset($_POST['bipedestacion']) ? 1 : 0;
    $camina         = isset($_POST['camina']) ? 1 : 0;
    $palabras       = $_POST['palabras'];

    $check = $conn->query("SELECT id FROM desarrollo WHERE paciente_id=$id");
    if ($check->num_rows > 0) {
        $sql = "UPDATE desarrollo SET seno_materno='$seno_materno', formula='$formula', cual='$cual', reflujo='$reflujo',
                evacuaciones='$evacuaciones', ablactacion='$ablactacion', dieta_actual='$dieta_actual',
                mirada_fija='$mirada_fija', sonrisa_social='$sonrisa_social', sedestacion='$sedestacion',
                balbuceo='$balbuceo', gateo='$gateo', bipedestacion='$bipedestacion', camina='$camina',
                palabras='$palabras' WHERE paciente_id='$id'";
    } else {
        $sql = "INSERT INTO desarrollo (paciente_id, seno_materno, formula, cual, reflujo, evacuaciones, ablactacion, dieta_actual,
                mirada_fija, sonrisa_social, sedestacion, balbuceo, gateo, bipedestacion, camina, palabras)
                VALUES ('$id','$seno_materno','$formula', '$cual','$reflujo','$evacuaciones','$ablactacion','$dieta_actual',
                '$mirada_fija','$sonrisa_social','$sedestacion','$balbuceo','$gateo','$bipedestacion','$camina','$palabras')";
    }
    $conn->query($sql);

    // ----------------------------
    // Antecedentes Familiares
    // ----------------------------
    $mama             = $_POST['mama'];
    $papa             = $_POST['papa'];
    $hermanos         = $_POST['hermanos'];
    $abuelos_paternos = $_POST['abuelos_paternos'];
    $abuelos_maternos = $_POST['abuelos_maternos'];
    $tios             = $_POST['tios'];
    $primos           = $_POST['primos'];
    $muertes_jovenes  = $_POST['muertes_jovenes'];
    $otros            = $_POST['otros'];

    $check = $conn->query("SELECT id FROM antecedentes_familiares WHERE paciente_id=$id");
    if ($check->num_rows > 0) {
        $sql = "UPDATE antecedentes_familiares SET mama='$mama', papa='$papa', hermanos='$hermanos',
                abuelos_paternos='$abuelos_paternos', abuelos_maternos='$abuelos_maternos', tios='$tios',
                primos='$primos', muertes_jovenes='$muertes_jovenes', otros='$otros'
                WHERE paciente_id='$id'";
    } else {
        $sql = "INSERT INTO antecedentes_familiares (paciente_id,mama,papa,hermanos,abuelos_paternos,abuelos_maternos,tios,primos,muertes_jovenes,otros)
                VALUES ('$id','$mama','$papa','$hermanos','$abuelos_paternos','$abuelos_maternos','$tios','$primos','$muertes_jovenes','$otros')";
    }
    $conn->query($sql);

    // ----------------------------
    // Antecedentes Personales
    // ----------------------------
    $fracturas                 = $_POST['fracturas'];
    $fracturas_donde           = $_POST['fracturas_donde'];
    $alergias                  = $_POST['alergias'];
    $alergias_cuales           = $_POST['alergias_cuales'];
    $cirugias                  = $_POST['cirugias'];
    $cirugias_cuales           = $_POST['cirugias_cuales'];
    $hospitalizaciones         = $_POST['hospitalizaciones'];
    $hospitalizaciones_motivo  = $_POST['hospitalizaciones_motivo'];
    $transfusiones             = $_POST['transfusiones'];
    $transfusiones_cuantas     = $_POST['transfusiones_cuantas'];
    $exantematicas             = $_POST['exantematicas'];
    $exantematicas_cuantas     = $_POST['exantematicas_cuantas'];
    $varicela                  = $_POST['varicela'];
    $varicela_edad             = $_POST['varicela_edad'];
    $combe                     = $_POST['combe'];

    $check = $conn->query("SELECT id FROM antecedentes_personales WHERE paciente_id=$id");
    if ($check->num_rows > 0) {
        $sql = "UPDATE antecedentes_personales SET fracturas='$fracturas', fracturas_donde='$fracturas_donde',
                alergias='$alergias', alergias_cuales='$alergias_cuales',
                cirugias='$cirugias', cirugias_cuales='$cirugias_cuales',
                hospitalizaciones='$hospitalizaciones', hospitalizaciones_motivo='$hospitalizaciones_motivo',
                transfusiones='$transfusiones', transfusiones_cuantas='$transfusiones_cuantas',
                exantematicas='$exantematicas', exantematicas_cuantas='$exantematicas_cuantas',
                varicela='$varicela', varicela_edad='$varicela_edad', combe='$combe'
                WHERE paciente_id='$id'";
    } else {
        $sql = "INSERT INTO antecedentes_personales (paciente_id,fracturas,fracturas_donde,alergias,alergias_cuales,cirugias,cirugias_cuales,
                hospitalizaciones,hospitalizaciones_motivo,transfusiones,transfusiones_cuantas,exantematicas,exantematicas_cuantas,varicela,varicela_edad,combe)
                VALUES ('$id','$fracturas','$fracturas_donde','$alergias','$alergias_cuales','$cirugias','$cirugias_cuales',
                '$hospitalizaciones','$hospitalizaciones_motivo','$transfusiones','$transfusiones_cuantas',
                '$exantematicas','$exantematicas_cuantas','$varicela','$varicela_edad','$combe')";
    }
    $conn->query($sql);

    // ----------------------------
    // Habitación / Contexto
    // ----------------------------
    $casa_propia = $_POST['casa_propia'];
    $servicios   = $_POST['servicios'];
    $zoonosis    = $_POST['zoonosis'];
    $notas       = $_POST['notas'];

    $check = $conn->query("SELECT id FROM habitacion_contexto WHERE paciente_id=$id");
    if ($check->num_rows > 0) {
        $sql = "UPDATE habitacion_contexto SET casa_propia='$casa_propia', servicios='$servicios',
                zoonosis='$zoonosis', notas='$notas' WHERE paciente_id='$id'";
    } else {
        $sql = "INSERT INTO habitacion_contexto (paciente_id,casa_propia,servicios,zoonosis,notas)
                VALUES ('$id','$casa_propia','$servicios','$zoonosis','$notas')";
    }
    $conn->query($sql);

    // ----------------------------
    // Redirección final
    // ----------------------------
    header("Location: ver_paciente.php?id=$id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Desarrollo</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f6f8fa; }
        .card-soft { border: 0; border-radius: 12px; box-shadow: 0 6px 18px rgba(20,30,40,0.06); }
        .section-header { background: linear-gradient(90deg, #9abae0ff 0%, #f7faf5 100%); }
        label.form-label { font-weight: 600; color:#39424a; }
        input[readonly], textarea[readonly] { background-color: #fff; }
        .vacuna-aplicada { background-color: #a2e7b8ff !important; }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <center><h3>Registar Desarrollo</h3></center>

          
            <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Alimentacion</h5></div>
        <div class="card-body">
            <div class="row g-3">
   

<form method="POST">
           <div class="row g-3">
            
            
         <div class="col-md-3">
  <label>Lactancia Humana:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="seno_materno" value="Si" onclick="toggleCampoSi('seno_materno')">
    <label class="form-check-label">Sí</label>
    </div>
    <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="seno_materno" value="No" onclick="toggleCampoNo('seno_materno')">
    <label class="form-check-label">No</label>
  </div>
  </div>


      <div class="col-md-4">
  <label>Formula:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="formula" value="Si" onclick="toggleCampoSi('formula')">
    <label class="form-check-label">Sí</label>
    </div>
    <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="formula" value="No" onclick="toggleCampoNo('formula')">
    <label class="form-check-label">No</label>
  </div>
  </div>

  <div class="col-md-4">
            <label>¿Cual?</label>
            <input type="text" name="cual" class="form-control">
        </div>
          
            <div class="col-md-6">
            <label>Reflujo:</label>
            <input type="text" name="reflujo" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Evacuaciones:</label>
            <input type="text" name="evacuaciones" class="form-control">
        </div>
       <div class="mb-2">
            <label>Dieta Complementaria:</label>
            <textarea name="ablactacion" class="form-control"></textarea>
        </div>

        <div class="mb-2">
            <label>Dieta Actual:</label>
            <textarea name="dieta_actual" class="form-control"></textarea>
        </div>

        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Crecimiento y Desarrollo</h5></div>
        <div class="card-body">
            <div class="row g-3">
        <hr>
        
          <div class="col-md-4">
          <input class="form-check-input" type="checkbox" name="mirada_fija"> Mirada Fija</div>

        <div class="col-md-6">
          <input class="form-check-input" type="checkbox" name="sonrisa_social"> Sonrisa Social</div>
          
        <div class="col-md-4">
          <input class="form-check-input" type="checkbox" name="sedestacion"> Sedestación</div>

        <div class="col-md-6">
          <input class="form-check-input" type="checkbox" name="balbuceo"> Balbuceo</div>

        <div class="col-md-4">
          <input class="form-check-input" type="checkbox" name="gateo"> Gateo</div>

        <div class="col-md-6">
          <input class="form-check-input" type="checkbox" name="bipedestacion"> Bipedestación</div>

       <div class="col-md-4">
          <input class="form-check-input" type="checkbox" name="camina"> Camina</div>
       <div class="col-md-6">
            <label>Habla Cuantas palabras dice:</label>
            <input type="text" name="palabras" class="form-control">
        </div>

        <hr>

        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">AHF:</h5></div>
        <div class="card-body">
            <div class="row g-3">
        <hr>

<div class="col-md-6">
  <label>Mamá:</label><input type="text" name="mama" class="form-control"></div>
<div class="col-md-6">
  <label>Abuelos Maternos:</label><input type="text" name="abuelos_maternos" class="form-control"></div>
<div class="col-md-6">
  <label>Papá:</label><input type="text" name="papa" class="form-control"></div>
<div class="col-md-6">
  <label>Tíos:</label><input type="text" name="tios" class="form-control"></div>
<div class="col-md-6">
  <label>Hermanos:</label><input type="text" name="hermanos" class="form-control"></div>
<div class="col-md-6">
  <label>Primos:</label><input type="text" name="primos" class="form-control"></div>
<div class="col-md-6">
  <label>Abuelos Paternos:</label><input type="text" name="abuelos_paternos" class="form-control"></div>
<div class="col-md-6">
  <label>Muertes Jóvenes en la Familia:</label><input type="text" name="muertes_jovenes" class="form-control"></div>
<div class="col-md-6">
  <label>Otros:</label><textarea name="otros" class="form-control"></textarea></div>
<hr>
 <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">APP:</h5></div>
        <div class="card-body">
            <div class="row g-3">
<style>

  .form-check-inline {
    margin-right: 10px;
  }
</style>

<script>
  function toggleCampoSi(nombreCampo) {
    const campoSi = document.querySelector(`input[name="${nombreCampo}"]:checked`);
    const campoExtra = document.getElementById(nombreCampo + "_extra");

    if (campoSi && campoSi.value === "Si") {
      campoExtra.style.display = "block";
    } else {
      campoExtra.style.display = "none";
      // Limpia el valor si se oculta
      const input = campoExtra.querySelector("input");
      if (input) input.value = "";
    }
  }
</script>

<div class="col-md-5">
  <label>Fracturas:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="fracturas" value="Si" onclick="toggleCampoSi('fracturas')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="fracturas" value="No" onclick="toggleCampoSi('fracturas')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-4">
  <label>¿Dónde?</label> <input type="text" name="fracturas_donde" class="form-control">
</div>


<div class="col-md-5">
  <label>Alergias:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="alergias" value="Si" onclick="toggleCampoSi('alergias')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="alergias" value="No" onclick="toggleCampoSi('alergias')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-4">
  <label>¿Cuáles?</label><input type="text" name="alergias_cuales" class="form-control">
</div>

<div class="col-md-5">
  <label>Cirugías:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="cirugias" value="Si" onclick="toggleCampoSi('cirugias')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="cirugias" value="No" onclick="toggleCampoSi('cirugias')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-4">
  <label>¿Cuáles?</label><input type="text" name="cirugias_cuales" class="form-control">
</div>

<div class="col-md-5">
  <label>Hospitalizaciones:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="hospitalizaciones" value="Si" onclick="toggleCampoSi('hospitalizaciones')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="hospitalizaciones" value="No" onclick="toggleCampoSi('hospitalizaciones')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-4">
  <label>¿Motivo?</label><input type="text" name="hospitalizaciones_motivo" class="form-control">
</div>

<div class="col-md-5">
  <label>Transfusiones:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="transfusiones" value="Si" onclick="toggleCampoSi('transfusiones')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="transfusiones" value="No" onclick="toggleCampoSi('transfusiones')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-4">
  <label>¿Cuántas?</label><input type="text" name="transfusiones_cuantas" class="form-control">
</div>

<div class="col-md-5">
  <label>Exantemáticas:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="exantematicas" value="Si" onclick="toggleCampoSi('exantematicas')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="exantematicas" value="No" onclick="toggleCampoSi('exantematicas')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-4">
  <label>¿Cuántas?</label><input type="text" name="exantematicas_cuantas" class="form-control">
</div>

<div class="col-md-5">
  <label>Varicela:</label><br>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="varicela" value="Si" onclick="toggleCampoSi('varicela')">
    <label class="form-check-label">Sí</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="varicela" value="No" onclick="toggleCampoSi('varicela')">
    <label class="form-check-label">No</label>
  </div>
</div>
<div class="col-md-3">
  <label>Edad:</label>
  <input type="text" name="varicela_edad" class="form-control">
</div>

<div class="col-md-3">
  <label>Combe:</label>
  <input type="text" name="combe" class="form-control">
</div>


<hr>

        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Habitación:</h5></div>
        <div class="card-body">
            <div class="row g-3">
        <hr>

<div class="mb-2"><label>Casa propia:</label><input type="text" name="casa_propia" class="form-control"></div>
<div class="mb-2">
    <label class="form-label">¿Cuenta con todos los servicios?</label><br>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="servicios" id="servicios_si" value="Sí">
        <label class="form-check-label" for="servicios_si">Sí</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="servicios" id="servicios_no" value="No">
        <label class="form-check-label" for="servicios_no">No</label>
    </div>
</div>

<div class="mb-2"><label>Zoonosis:</label><input type="text" name="zoonosis" class="form-control"></div>
<div class="mb-2"><label>Notas Adicionales:</label><textarea name="notas" class="form-control"></textarea></div>

        <div class="col-md-3">
<button type="submit" class="btn btn-info">Guardar</button>
<a href="ver_paciente.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a>
</form>


</body>
</html>