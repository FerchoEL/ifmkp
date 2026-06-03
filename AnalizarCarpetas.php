<?php

function obtenerTamañoCarpeta($ruta) {
    $tamaño = 0;
    $archivos = scandir($ruta);

    foreach ($archivos as $archivo) {
        if ($archivo === '.' || $archivo === '..') continue;

        $rutaCompleta = $ruta . DIRECTORY_SEPARATOR . $archivo;

        if (is_file($rutaCompleta)) {
            $tamaño += filesize($rutaCompleta);
        } elseif (is_dir($rutaCompleta)) {
            $tamaño += obtenerTamañoCarpeta($rutaCompleta);
        }
    }

    return $tamaño;
}

// Ruta base a analizar (carpeta "fotos" dentro del mismo directorio del script)
$carpetaFotos = __DIR__ . '/fotos';

if (!is_dir($carpetaFotos)) {
    echo "❌ La carpeta 'fotos' no existe en el mismo directorio del script." . PHP_EOL;
    exit(1);
}

$subcarpetas = array_filter(glob($carpetaFotos . '/*'), 'is_dir');
$totalSubcarpetas = count($subcarpetas);

echo "📁 Total de subcarpetas en 'fotos': $totalSubcarpetas" . PHP_EOL . PHP_EOL;

$pesos = [];

foreach ($subcarpetas as $subcarpeta) {
    $tamaño = obtenerTamañoCarpeta($subcarpeta);
    $pesos[basename($subcarpeta)] = $tamaño;
}

// Ordenar de mayor a menor peso
arsort($pesos);

reset($pesos);
$carpetaMasPesada = key($pesos);
$tamañoMasPesadoMB = round($pesos[$carpetaMasPesada] / 1024 / 1024, 2);

echo "📦 Carpeta más pesada: $carpetaMasPesada ({$tamañoMasPesadoMB} MB)" . PHP_EOL . PHP_EOL;

echo "📋 Lista de subcarpetas y su peso:" . PHP_EOL;
foreach ($pesos as $nombre => $tamaño) {
    $mb = round($tamaño / 1024 / 1024, 2);
    echo "   - $nombre: {$mb} MB" . PHP_EOL;
}
