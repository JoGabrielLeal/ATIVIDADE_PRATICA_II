<?php
// Funcao Celsius para Fahrenheit
function celsiusParaFahrenheit($c) {
    return ($c * 9/5) + 32;
}

// Funcao Fahrenheit para Celsius
function fahrenheitParaCelsius($f) {
    return ($f - 32) * 5/9;
}

// Ler temperatura do usuario
$temperatura = (float)readline("Digite a temperatura: ");
$escala = strtoupper(readline("Digite a escala (C para Celsius, F para Fahrenheit): "));

if ($escala === "C") {
    $resultado = celsiusParaFahrenheit($temperatura);
    echo "$temperatura °C = " . number_format($resultado, 2) . " °F\n";
} elseif ($escala === "F") {
    $resultado = fahrenheitParaCelsius($temperatura);
    echo "$temperatura °F = " . number_format($resultado, 2) . " °C\n";
} else {
    echo "Escala inválida!\n";
}
?>
