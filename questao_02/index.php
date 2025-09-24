<?php
$numeros = [];

// Pedir para o usuario digitar 10 números, um por um
for ($i = 1; $i <= 10; $i++) {
    $num = (int)readline("Digite o número $i: ");
    $numeros[] = $num;
}

// Dois arrays diferentes
$pares = [];
$impares = [];

// Separar os numeros em pares e impares, se for divisivel por 2 sem sobrar resto, é par.
foreach ($numeros as $num) {
    if ($num % 2 === 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

// Imprime os asrrays no terminal
echo "\nNúmeros pares: ";
if (!empty($pares)) {
    echo implode(", ", $pares);
} else {
    echo "Nenhum número par";
}

echo "\nNúmeros ímpares: ";
if (!empty($impares)) {
    echo implode(", ", $impares);
} else {
    echo "Nenhum número ímpar";
}

echo "\n";
?>
