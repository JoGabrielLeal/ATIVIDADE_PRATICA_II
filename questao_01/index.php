<?php
// Aqui o array vazio
$frutas = [];

// Laço que pede que o usuário digite o nome das 5 frutas uma opr uma
for ($i = 1; $i <= 5; $i++) {
    $fruta = readline("Digite a fruta $i: ");
    $frutas[] = $fruta;
}

// Método que ordena o array em ordem alfabética
sort($frutas);

// Mostra as frutas digitadas e organizadas.
echo "\nFrutas em ordem alfabética: \n";
foreach ($frutas as $fruta) {
    echo "- $fruta\n";
}
?>
