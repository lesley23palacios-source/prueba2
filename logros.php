
<?php
$conn = new mysqli("localhost","root","","historia_clinicaa");
if ($conn->connect_error) {
    die("Error de conexión");
}

$paciente_id = intval($_GET['id'] ?? 0);
if ($paciente_id <= 0) {
    die("Paciente inválido");
}


/* ===============================
   EDADES (CLAVE => TEXTO)
================================ */
$edades = [
  'RN'  => 'Recién Nacido',
  '2M'  => '2 meses',
  '4M'  => '4 meses',
  '6M'  => '6 meses',
  '9M'  => '9 meses',
  '12M' => '1 año',
  '18M' => '1.5 años',
  '24M' => '2 años',
  '36M' => '3 años'
];

/* ===============================
   CONTENIDO POR EDAD
================================ */
$contenido = [
  "RN" => [
    "control_cabeza"=>"No hay control de su cabeza",
    "vision"=>"Frunce los párpados al cambio de luz y ve borroso",
    "reflejos"=>"Reflejo natural de succión y extrusión",
    "motricidad"=>"Consigue mover sus brazos, sigue objetos",
    "social"=>"Interacción mamá-hijo. Cambios rápidos de inquieto a feliz",
    "comunicacion"=>"Se comunica a través del llanto. Sonríe indistintamente",
    "sueno"=>"Duerme gran parte del tiempo",
    "evacuaciones"=>"Evacúa 2 a 8 veces al día (por lo general despues de comer)."
  ],
  "2M" => [
    "control_cabeza"=>"Mueve y levanta su cabeza",
    "vision"=>"Fija la mirada y reconoce a su mamá",
    "reflejos"=>"Toma el pecho con confianza",
    "motricidad"=>"Mueve sus manos golpea con la palma y cierra el puño",
    "social"=>"Sonrie a la gente sin ser selecctivo. demuestra interes en el exterior",
    "comunicacion"=>"Emite uno que otro sonido. Hay risas.",
    "sueno"=>"Se inicia la informacion del habito para no despertar en la noche.",
    "evacuaciones"=>"No hay control de retención-expulsión"
  ],
  "4M" => [
    "control_cabeza"=>" De panza se empuja con los brazos",
    "vision"=>"Distingue colores y sonríe al mirance al espejo. Se sienta con ayuda.",
    "reflejos"=>"Puede mover su lengua hacía adelante y atras. Abre la boca y se inclina hacia delante.",
    "motricidad"=>"Explora con manos y boca. Se estira para alcanzar los objetos.",
    "social"=>"No le gusta estar solo. Demuestra llanto o risa para llamar la atención.",
    "comunicacion"=>"Balbucea con mayor frecuencia.",
    "sueno"=>"Sonrie, hace muecas y puja cuando esta dormido.",
    "evacuaciones"=>"No hay control aún"
  ],
  "6M" => [
    "control_cabeza"=>"Se sienta solo y juega con sus pies.",
    "vision"=>"Encuentra objetos un poco escondidos.",
    "reflejos"=>"chupa la cuchara mordisquea, mueve su lengua lateralmente y sella sus labios.",
    "motricidad"=>"Toma objetos con ambas manos y los transfiere.",
    "social"=>"molestia ante extraños. Muestra angustia desconocida. Responde a las emociones.",
    "comunicacion"=>"Repite sonidos con vovales e inicia con silabas.",
    "sueno"=>"Despierta Facilmente por algo que lo incomode.",
    "evacuaciones"=>"Sus heces cambian de color y textura por el cambio en su alimentación"
  ],
  "9M" => [
    "control_cabeza"=>"Aprende a gatear y se para apoyado",
    "vision"=>"Saluda y se despide con la mano.",
    "reflejos"=>"Empieza a triturar la comida y mueve la lengua a los lados.",
    "motricidad"=>"Movimiento de pinza más duro.",
    "social"=>"Molestia por la marcha de la madre y maestro de la atención. Se vuelve curioso. ",
    "comunicacion"=>"Pronuncia sílabas no repetidas dirigido a quien conoce.",
    "sueno"=>"Sabe que sillora no se queda solo y es cargado y no se queda solo.",
    "evacuaciones"=>"Persibe que ha evacuado y siente incomodidad"
  ],
  "12M" => [
    "control_cabeza"=>"Empieza a caminar con apoyo. ayuda a vestirse",
    "vision"=>"Pone atencion a imagenes impresas y las relaciona con su nombre. marca el telefono y escucha.",
    "reflejos"=>"Da mordidas a la comida. Bebe de una ytaza y utiliza sus molares.",
    "motricidad"=>"Comienza a utilizar cubiertos y suelta objetos voluntariamnete.",
    "social"=>"Responde a su nombre Inicia con juegos de fantasia y desarrolla emociones con la pena y el orgullo.",
    "comunicacion"=>"Dice dos a tres palabras ademas de Mamá y Papá ",
    "sueno"=>"A veces se resiste a dormir.",
    "evacuaciones"=>"Percibe que ha evacuado y los transmite a sus padres."
  ],
  "18M" => [
    "control_cabeza"=>" Camina solo y de espaldas. Corre.",
    "vision"=>"Responde a estímulos artisticos. Hace garabato con crayones.",
    "reflejos"=>"Muerde una variedad de texturas y tamaños.",
    "motricidad"=>"Sostiene la cuchara horizontalmente y usa el tenedor.",
    "social"=>"Es conciente de el como individuo y desarrolla su personalidad. Anticipa consecurencias.",
    "comunicacion"=>"Ya puede decir 6 a 10 palabras. enseña las partes de su cuerpo.",
    "sueno"=>" Puede mantener el sueño profundo.",
    "evacuaciones"=>"Inicia con el control de esfinteres"
  ],
  "24M" => [
    "control_cabeza"=>"Sube y baja las escaleras, salta y pedalea",
    "vision"=>"Acomoda por figuras y colores. Ha desarrollado su memoria a corto plazo.",
    "reflejos"=>"Modifica y adapta su mordida al tamaño y textura de la comida.",
    "motricidad"=>"Hace torres de hasta 8 cubos y dobla su muñeca para usar la cuchara.",
    "social"=>"Juega con otros niños Inicia la relación autonomia- dependencia. Imita a los adultos.",
    "comunicacion"=>"Sigue instrucciones sensillas. Arma frases simples.",
    "sueno"=>"Desaparece la siesta matutina.",
    "evacuaciones"=>"Se familiariza con el inodoro. "
  ],
  "36M" => [
    "control_cabeza"=>"se para en un pie sube escaleras alternando los pies",
    "vision"=>"Relaciona imagenes y objetos. Resuelve rompecabezas sencillos.",
    "reflejos"=>"Refina los movimientos de masticacion.",
    "motricidad"=>"Puede armar un puente y seguir un modelo. Logra dibujar círculos.",
    "social"=>"Muestra afecto y corrige malos entendidos. juega interactivamente, aprende a esperar su turno.",
    "comunicacion"=>"Habla constantemente y articula frases de 4 palabras.",
    "sueno"=>" Ocurren los llamados Miedos nocturnos.",
    "evacuaciones"=>"Permanece seco durante la noche."
  ]
];

/* ==========================
   OBTENER LOGROS GUARDADOS
========================== */
$sql = "
SELECT 
    edad_codigo,
    control_cabeza,
    vision,
    reflejos,
    motricidad,
    social,
    comunicacion,
    sueno,
    evacuaciones
FROM desarrollo_nino
WHERE paciente_id = ?
";


$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en prepare: ".$conn->error);
}

$stmt->bind_param("i", $paciente_id);
$stmt->execute();

$res = $stmt->get_result();

/* ==========================
   ARMAR ARRAY POR EDAD
========================== */
$logros = [];
while ($row = $res->fetch_assoc()) {
    $logros[$row['edad_codigo']] = $row;
}

/* FUNCIÓN PARA MARCAR CHECKS */
function chk($edad, $campo, $logros) {
    return !empty($logros[$edad][$campo]);
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Desarrollo del Niño</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<style>
.celda-check{
background-color:#34495e !important;
}


/* ===== TABLA ===== */
table{
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

/* ===== ENCABEZADOS ===== */
table th{
    background:#f4f6f9 !important;
    color:#34495e !important;
    font-size:14px;
    text-align:center;
    vertical-align:middle;
}

/* ===== COLUMNAS COLORES PASTEL ===== */

/* Edad */
table tbody td:nth-child(1){
    background:#E8F5E9 !important;
    font-weight:bold;
}

/* Motricidad Gruesa */
table tbody td:nth-child(2){
    background:#FCE4EC !important;
}

/* Despertar Sensorial */
table tbody td:nth-child(3){
    background:#F3E5F5 !important;
}

/* Despertar Oral */
table tbody td:nth-child(4){
    background:#FFF3E0 !important;
}

/* Motricidad Fina */
table tbody td:nth-child(5){
    background:#E3F2FD !important;
}

/* Relación Social */
table tbody td:nth-child(6){
    background:#FFF3E0 !important;
}

/* Lenguaje */
table tbody td:nth-child(7){
    background:#FCE4EC !important;
}

/* Sueño */
table tbody td:nth-child(8){
    background:#F3E5F5 !important;
}

/* Esfínteres */
table tbody td:nth-child(9){
    background:  #E8F5E9 !important;
}

/* ===== CELDA MARCADA ===== */
.celda-check{
    background:#A5D6A7 !important;
    border:2px solid #66BB6A !important;
    transition:.2s;
}

/* ===== EFECTO HOVER ===== */
table tbody tr:hover td{
    filter:brightness(0.98);
    transition:0.2s;
}

/* ===== CHECKBOX ===== */
input[type="checkbox"]{
    transform:scale(1.15);
    margin-right:8px;
    cursor:pointer;
}

/* ===== TEXTO ===== */
table td{
    font-size:15px;
    vertical-align:middle;
    padding:13px !important;
}

</style>



</head>

<body class="container-fluid mt-4">

<h3 class="text-center mb-4">Desarrollo del Niño</h3>

<?php if(isset($_GET['ok'])): ?>
<div class="alert alert-success text-center">
  ✔ Se han guardado los logros correctamente
</div>
<?php endif; ?>

<form method="POST" action="guardar_logros.php">

<input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<table class="table table-bordered align-middle">
<thead class="table-light text-center">
<tr>
  <th>Edad</th>
  <th>Motricidad Gruesa</th>
  <th>Despertar Sensorial</th>
  <th>Despertar Oral</th>
  <th>Motricidad Fina</th>
  <th>Relación Social</th>
  <th>Lenguaje</th>
  <th>Sueño</th>
  <th>Esfínteres</th>
</tr>
</thead>

<tbody>
<?php foreach($edades as $cod=>$edad): ?>
<?php if(!isset($contenido[$cod])) continue; // evita duplicados ?>
<tr>
  <td><b><?= $edad ?></b></td>

    <?php foreach($contenido[$cod] as $campo=>$texto): ?>
<td class="<?= chk($cod,$campo,$logros) ? 'celda-check' : '' ?>">

<input type="checkbox"
       class="logro"
       name="logros[<?= $cod ?>][<?= $campo ?>]"
       <?= chk($cod,$campo,$logros) ? 'checked' : '' ?>>

<?= $texto ?>

</td>

  <?php endforeach; ?>

</tr>
<?php endforeach; ?>
</tbody>
</table>


<div class="text-center">
  <button class="btn btn-primary px-5">Guardar</button>
</div>

<script>


document.querySelectorAll(".logro").forEach(function(cb){

    function pintar(){
        let td = cb.closest("td");

        if(cb.checked){
            td.classList.add("celda-check");
        }else{
            td.classList.remove("celda-check");
        }
    }

    cb.addEventListener("change", pintar);

    pintar();

});

</script>

</script>
</form>
</body>
</html>


    