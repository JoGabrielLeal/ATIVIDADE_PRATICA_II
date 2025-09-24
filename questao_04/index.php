<?php
// Função para ler uma matriz 3x3 do usuario
function lerMatriz($nomeMatriz) {
    $matriz = [];
    echo "Digite os números da matriz $nomeMatriz (3x3):\n";
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $matriz[$i][$j] = (int)readline("Elemento [$i][$j]: ");
        }
    }
    return $matriz;
}

// Ler as duas matrizes
$matriz1 = lerMatriz("A");
$matriz2 = lerMatriz("B");

// Somar as matrizes
$matrizResultante = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matrizResultante[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
}

// Exibir a matriz resultante
echo "\nMatriz resultante da soma:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo str_pad($matrizResultante[$i][$j], 5, " ", STR_PAD_LEFT);
    }
    echo "\n";
}
?>
