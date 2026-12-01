<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Prueba de archivos CDC</h2>";

$archivos = [
    'Peso' => 'datos_cdc/wtageinf.csv',
    'Talla' => 'datos_cdc/lenageinf.csv',
    'Perímetro cefálico' => 'datos_cdc/hcageinf.csv',
    'Estatura' => 'datos_cdc/statage.csv'
];

foreach ($archivos as $nombre => $archivo) {

    echo "<hr>";

    echo "<strong>$nombre</strong><br>";

    if (!file_exists($archivo)) {

        echo "<span style='color:red'>";
        echo "NO EXISTE: $archivo";
        echo "</span>";

        continue;
    }

    $tamano = filesize($archivo);

    echo "<span style='color:green'>";
    echo "OK — archivo encontrado";
    echo "</span><br>";

    echo "Tamaño: " . number_format($tamano) . " bytes<br>";

    $contenido = file_get_contents($archivo);

    if ($contenido === false) {

        echo "<span style='color:red'>";
        echo "No se pudo leer el archivo";
        echo "</span>";

        continue;
    }

    echo "<br><strong>Primeros datos:</strong><br>";

    echo "<pre>";
    echo htmlspecialchars(
        substr($contenido, 0, 500)
    );
    echo "</pre>";
}
?>