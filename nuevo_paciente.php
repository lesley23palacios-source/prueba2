<?php
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fecha = $_POST['fecha'];
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $edad_actual = $_POST['edad_actual'];
    $genero = $_POST['genero'];
    $tipo_sangre = $_POST['tipo_sangre'];
    $alergias = $_POST['alergias'];
    $tbf  =$_POST['tbf'];
    
    // PADRE
    $papa = $_POST['papa'];
    $fecha_pa = $_POST['fecha_pa'];
    $telefono_pa = $_POST['telefono_pa'];
    $correo_pa = $_POST['correo'];
    $ocupacion_pa = $_POST['ocupacion_pa'];

    // MADRE
    $mama = $_POST['mama'];
    $fecha_mama = $_POST['fecha_mama'];
    $telefono_ma = $_POST['telefono'];
    $correo_ma = $_POST['correo_mama'];
    $ocupacion_ma = $_POST['ocupacion_mama'];
    $domicilio = $_POST['domicilio'];
    

    // ANTECEDENTES
    $AGO = $_POST['AGO'];
    $G = $_POST['G'];
    $P = $_POST['P'];
    $A = $_POST['A'];
    $C = $_POST['C'];

    $consultas_embarazo = $_POST['consultas_embarazo'];
    $inicio_vitaminas = $_POST['inicio_vitaminas'];
    $usg = $_POST['usg'];

    // VACUNAS EMBARAZO
    $tt = isset($_POST['tt']) ? 1 : 0;
    $influenza = isset($_POST['influenza']) ? 1 : 0;
    $covid = isset($_POST['covid']) ? 1 : 0;
    $usr = isset($_POST['usr']) ? 1 : 0;

    // COMPLICACIONES
    $amenaza_aborto = $_POST['amenaza_aborto'];
    $infecciones_vaginales = $_POST['infecciones_vaginales'];
    $amenaza_parto = $_POST['amenaza_parto'];
    $infecciones_urinarias = $_POST['infecciones_urinarias'];
    $otros = $_POST['otros'];

    // NACIMIENTO
    $nace_privado = isset($_POST['nace_privado']) ? 1 : 0;
    $nace_institucional = isset($_POST['nace_institucional']) ? 1 : 0;
    $cual = $_POST['cual'];
    $cesaria = isset($_POST['cesaria']) ? 1: 0;
    $parto = isset($_POST['parto']) ? 1: 0;
    $porque= $_POST['porque']; 
    $semanas = $_POST['semanas'];
    $llora_respira = $_POST['llora_respira'];

    // DATOS AL NACER
    $peso = $_POST['peso'];
    $talla = $_POST['talla'];
    $apgar = $_POST['apgar'];
    $onfalorexis = $_POST['onfalorexis'];
    $observaciones = $_POST['observaciones'];

    // TAMIZ
    $t_metabolico = isset($_POST['t_metabolico']) ? 1 : 0;
    $t_cardiaco = isset($_POST['t_cardiaco']) ? 1 : 0;
    $t_oftalmologico = isset($_POST['t_oftalmologico']) ? 1 : 0;
    $t_cadera = isset($_POST['t_cadera']) ? 1 : 0;
    $t_auditivo = isset($_POST['t_auditivo']) ? 1 : 0;
    $t_testicular = isset($_POST['t_testicular']) ? 1 : 0;
    $t_observaciones = $_POST['t_observaciones'];

    $sql = "INSERT INTO pacientes (
        fecha, nombre, fecha_nacimiento, edad_actual, genero, tipo_sangre,
        alergias, papa, fecha_pa, telefono_pa, correo, ocupacion,
        mama, fecha_mama, telefono, correo_mama, ocupacion_mama, domicilio, tbf,
        AGO, G, P, A, C,
        consultas_embarazo, inicio_vitaminas, usg,
        tt, influenza, covid, usr,
        amenaza_aborto, infecciones_vaginales, amenaza_parto, infecciones_urinarias, otros,
        nace_privado, nace_institucional, cual, cesaria, parto, porque, semanas, llora_respira,
        peso, talla, apgar, onfalorexis, observaciones,
        t_metabolico, t_cardiaco, t_oftalmologico, t_cadera, t_auditivo, t_testicular, t_observaciones
    ) VALUES (
        '$fecha','$nombre','$fecha_nacimiento','$edad_actual','$genero','$tipo_sangre',
        '$alergias','$papa','$fecha_pa','$telefono_pa','$correo_pa','$ocupacion_pa',
        '$mama','$fecha_mama','$telefono_ma','$correo_ma','$ocupacion_ma','$domicilio', '$tbf',
        '$AGO','$G','$P','$A','$C',
        '$consultas_embarazo','$inicio_vitaminas','$usg',
        '$tt','$influenza','$covid','$usr',
        '$amenaza_aborto','$infecciones_vaginales','$amenaza_parto','$infecciones_urinarias','$otros',
        '$nace_privado','$nace_institucional','$cual','$cesaria', '$parto', '$porque','$semanas','$llora_respira',
        '$peso','$talla','$apgar','$onfalorexis','$observaciones',
        '$t_metabolico','$t_cardiaco','$t_oftalmologico','$t_cadera','$t_auditivo','$t_testicular', '$t_observaciones'
    )";

   if ($conn->query($sql)) {

    $id_paciente = $conn->insert_id;

    echo "<script>
        alert('Paciente registrado correctamente');
        window.location.href='ver_paciente.php?id=$id_paciente';
    </script>";

    exit();

} else {
    echo "Error: " . $conn->error;
}
}

?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo Paciente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="nuevo.css">

</head>

<body class="p-4">

<form method="POST" class="container">

<center><h3>Historia Clinica </h3></center>

</head>
    <div class="card card-soft mb-4">
    <div class="card-header section-header">
        <h5 class="mb-0">Datos Generales</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

        <div class="card-body">
        <div class="row g-3">
            <div class="col-md-7">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

            <div class="col-md-4">
            <label>Fecha:</label>
            <input type="date" name="fecha" id="fecha" class="form-control" required>
        </div>

        
                               

        <div class="col-md-3">
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" required>
        </div>
       
        <div class="col-md-3">
            <label>Edad Actual:</label>
            <input type="text" name="edad_actual" id="edad_actual" class="form-control" readonly>
        </div>

          <div class="col-md-2">
            <label>Genero:</label>
            <input type="text" name="genero" class="form-control">
        </div>

           <div class="col-md-2">
            <label>Tipo De Sangre:</label>
            <input type="text" name="tipo_sangre"  class="form-control">
        </div>

         <div class="col-md-2">
            <label>TBF:</label>
            <input type="text" name="tbf" class="form-control">
        </div>

        <div class="col-md-13">
            <label>Alergias:</label>
            <textarea name="alergias" class="form-control"></textarea></div>


          <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Datos del Padre</h5></div>
        <div class="card-body">

        <div class="row g-3">
             <div class="col-md-7">
            <label>Papá:</label>
        <input type="text" name="papa" class="form-control"></div>


        <div class="col-md-4">
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_pa" id="fecha_pa" class="form-control"></div>

        <div class="col-md-4">
        <label>Teléfono:</label><input type="text" name="telefono_pa" class="form-control"></div>

        
        <div class="col-md-4">
            <label>Correo:</label>
            <input type="text" name="correo" class="form-control">
        </div>

            <div class="col-md-4">
           <label>Ocupacion:</label>
           <input type="text" name="ocupacion_pa" class="form-control"></div>

             <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Datos del la Madre</h5></div>
        <div class="card-body">

        <div class="row g-3">
             <div class="col-md-7">
              <label>Mamá:</label>
            <input type="text" name="mama" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_mama" id="fecha_mama" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Teléfono:</label>
            <input type="text" name="telefono" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Correo:</label>
            <input type="text" name="correo_mama" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Ocupacion:</label>
            <input type="text" name="ocupacion_mama" class="form-control">
        </div>

        <div class="col-mb-3">
            <label>Domicilio:</label>
            <input type="text" name="domicilio" class="form-control">
        </div>

        
        
        
        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Antecedentes Obstétricos</h5></div>
        <div class="card-body">
            <!-- AGO, G, P, A, C en una sola línea -->
            <div class="d-flex flex-wrap gap-3 mb-3">
                <div><label class="from-label">AGO:</label>
            <input type="text" name="AGO" class="form-control"> </div>
            <div class="col"><label>G:</label><input type="text" name="G" class="form-control"></div>
            <div class="col"><label>P:</label><input type="text" name="P" class="form-control"></div>
            <div class="col"><label>A:</label><input type="text" name="A" class="form-control"></div>
            <div class="col"><label>C:</label><input type="text" name="C" class="form-control"></div>
        </div>
                  <div class="row g-3">
            <div class="col-md-4">
            <label>Consultas en el embarazo:</label>
            <input type="text" name="consultas_embarazo" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Inicio de vitaminas:</label>
            <input type="text" name="inicio_vitaminas" class="form-control">
        </div>
         <div class="col-md-4">
            <label>USG:</label>
            <input type="text" name="usg" class="form-control">
        </div>

        <div class="mb-4"><label>Vacunas en el embarazo</label>

            <div class="row g-3">
            <div class="col-md-3">
               <input class="form-check-input" type="checkbox" name="tt"> T.T</div>

            <div class="col-md-3">
                <input class="form-check-input" type="checkbox" name="influenza"> Influenza</div>

            <div class="col-md-3">
               <input class="form-check-input" type="checkbox" name="covid"> Covid</div>

             <div class="col-md-3">
               <input class="form-check-input" type="checkbox" name="usr"> USR</div>

        <div class="col-md-4">
            <label>Amenazas de aborto:</label>
            <input type="text" name="amenaza_aborto" class="form-control">
        </div>

        <div class="col-md-4">
        <label>Infecciones vaginales:</label>
        <input type="text" name="infecciones_vaginales" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Amenaza de parto:</label>
             <input type="text" name="amenaza_parto" class="form-control">
          </div>
        <div class="col-md-4">
            <label>Infecciones urinarias:</label>
            <input type="text" name="infecciones_urinarias" class="form-control">
        </div>

        <div class="col-md-8">
        <label>Otros:</label>
        <textarea name="otros" class="form-control"></textarea></div>

    <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Nacimiento</h5></div>
        <div class="card-body">
                <div class="row g-3">
        
        
            <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="nace_privado" value="1"> <label class="form-check-label">Privado</label>
        </div>
        
            <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="nace_institucional" value="1">
            <label class="form-check-label">Institucional</label>
        </div>
        <div class="col-md-6"><label>¿Cuál?:</label><input type="text" name="cual" class="form-control">
    </div>
            <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="cesaria" value="1">
            <label class="form-check-label">Cesarea</label>
        </div>

            <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="parto" value="1">
            <label class="form-check-label">Parto</label>
        </div>
        
        <div class="col-md-6">
            <label>¿Porque?</label><input type="text" name="porque" class="form-control">
        </div>

        <div class="col-md-6">
            <label>¿Cuantas semanas al nacimientos?</label>
            <input type="text" name="semanas" class="form-control">
        </div>
        <div class="col-md-6">
            <label>Llora y respira al nacer:</label>
            <input type="text" name="llora_respira" class="form-control">
        </div>

    
       <div class="row g-3">

      <div class="col-md-4">
            <label>Peso (kg):</label>
            <input type="number" step="0.0001" name="peso" class="form-control" placeholder="Ej: 3.254">
        </div>
        <div class="col-md-4">
            <label>Talla (cm):</label>
            <input type="number" step="0.1" name="talla" class="form-control">
        </div>
        <div class="col-md-4"><label>Apgar:</label><input type="text" name="apgar" class="form-control"></div>
        <div class="col-md-13"><label>Onfalorexis:</label><input type="text" name="onfalorexis" class="form-control"></div>

        <div class="col-md-13"><label>Observaciones:</label><textarea name="observaciones" class="form-control"></textarea></div>

        <div class="card card-soft mb-4">
        <div class="card-header section-header"><h5 class="mb-0">Tamizaje</h5></div>
        <div class="card-body">
            <div class="row g-3">
        
        <hr>
        
            <div class="row g-3">
            <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="t_metabolico"> Tamiz Metabolico</div>
        <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="t_cardiaco"> Tamiz Cardiaco</div>
        <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="t_oftalmologico"> Tamiz Oftalmologico</div>
        <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="t_cadera"> Tamiz De Cadera </div>
       <div class="col-md-3">
        <input class="form-check-input" type="checkbox" name="t_auditovo"> Tamiz Auditivo</div>
        <div class="col-md-3">
            <input class="form-check-input" type="checkbox" name="t_testicular"> Tamiz Testicular</div>
        </div>

         <div class="col-md-13">
            <label class="form-label">Observaciones:</label>
            <textarea name="t_observaciones" class="form-control"></textarea></div>

        <hr>

<div class="col-md-3">
        <button type="submit" class="btn btn-primary">Guardar</button>
       

    
    </form>

<script>
document.getElementById("fecha_nacimiento").addEventListener("change", calcularEdad);
document.getElementById("fecha").addEventListener("change", calcularEdad);

function calcularEdad() {
    const nacimiento = document.getElementById("fecha_nacimiento").value;
    const fechaConsulta = document.getElementById("fecha").value;
    if (!nacimiento || !fechaConsulta) return;

    const fNac = new Date(nacimiento);
    const fHoy = new Date(fechaConsulta);

    let años = fHoy.getFullYear() - fNac.getFullYear();
    let meses = fHoy.getMonth() - fNac.getMonth();
    let dias = fHoy.getDate() - fNac.getDate();

    if (dias < 0) {
        meses--;
        const mesAnterior = new Date(fHoy.getFullYear(), fHoy.getMonth(), 0);
        dias += mesAnterior.getDate();
    }
    if (meses < 0) {
        años--;
        meses += 12;
    }

    let edadTexto = "";

    if (años <= 0 && meses <= 0 && dias >= 0) {
        edadTexto = `${dias} Día${dias !== 1 ? "s" : ""}`;
    } 
    else if (años <= 0 && meses > 0) {
        edadTexto = `${meses} Mes${meses !== 1 ? "es" : ""}`;
    } 
    else if (años >= 1) {
        edadTexto = `${años} Año${años !== 1 ? "s" : ""}`;
        if (meses > 0) edadTexto += ` ${meses} Mes${meses !== 1 ? "es" : ""}`;
    }

    // Mayúscula inicial
    edadTexto = edadTexto.charAt(0).toUpperCase() + edadTexto.slice(1);
    document.getElementById("edad_actual").value = edadTexto;
}
</script>
