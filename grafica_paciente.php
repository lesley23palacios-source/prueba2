<?php
$conn = new mysqli("localhost","root","","historia_clinicaa");

$paciente_id = intval($_GET['id'] ?? 0);

// GUARDAR
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edad = intval($_POST['edad']);
    $circ = floatval($_POST['circ']);

    // LMS simple (puedes mejorar luego)
    function getLMS($edad){
        $tabla = [
            0=>[1,34.5,0.04],
            6=>[1,43,0.035],
            12=>[1,46,0.03],
            24=>[1,48,0.028],
            36=>[1,50,0.027]
        ];

        $keys = array_keys($tabla);
        $closest = $keys[0];
        foreach($keys as $k){
            if(abs($edad-$k) < abs($edad-$closest)){
                $closest = $k;
            }
        }
        return $tabla[$closest];
    }

    list($L,$M,$S) = getLMS($edad);

    function erf($x) {
    $sign = ($x >= 0) ? 1 : -1;
    $x = abs($x);

    $a1 = 0.254829592;
    $a2 = -0.284496736;
    $a3 = 1.421413741;
    $a4 = -1.453152027;
    $a5 = 1.061405429;
    $p  = 0.3275911;

    $t = 1.0 / (1.0 + $p * $x);
    $y = 1.0 - (((((($a5 * $t + $a4) * $t) + $a3) * $t + $a2) * $t + $a1) * $t * exp(-$x * $x));

    return $sign * $y;
}
    $z = (pow($circ/$M,$L)-1)/($L*$S);
    $percentil = round((1 + erf($z/sqrt(2))) / 2 * 100);

    $stmt = $conn->prepare("INSERT INTO crecimiento 
        (paciente_id, edad_meses, circunferencia, percentil, zscore)
        VALUES (?,?,?,?,?)");

    $stmt->bind_param("iidid",$paciente_id,$edad,$circ,$percentil,$z);
    $stmt->execute();
}

// obtener datos
$res = $conn->query("SELECT * FROM crecimiento WHERE paciente_id=$paciente_id ORDER BY edad_meses ASC");

$datos = [];
while($r = $res->fetch_assoc()){
    $datos[] = ["x"=>$r['edad_meses'],"y"=>$r['circunferencia']];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { background:#f4f7fb; font-family:Arial; padding:20px;}
.box { background:#fff; padding:20px; border-radius:10px; max-width:900px; margin:auto;}
input { padding:8px; margin:5px;}
</style>
</head>

<body>

<div class="box">
<h2>📊 Seguimiento de Crecimiento</h2>

<form method="POST">
    <input type="number" name="edad" placeholder="Edad (meses)" required>
    <input type="number" step="0.1" name="circ" placeholder="Circunferencia (cm)" required>
    <button>Guardar</button>
</form>

<canvas id="grafica"></canvas>

</div>

<script>
const datosPaciente = {
    label:'Paciente',
    data: <?= json_encode($datos) ?>,
    borderColor:'red',
    backgroundColor:'red',
    tension:0.3
};

const chart = new Chart(document.getElementById('grafica'),{
    type:'line',
    data:{datasets:[datosPaciente]},
    options:{
        scales:{
            x:{type:'linear',min:0,max:36,title:{display:true,text:'Edad (meses)'}},
            y:{min:34,max:56,title:{display:true,text:'Circunferencia (cm)'}}
        }
    }
});
</script>

</body>
</html>