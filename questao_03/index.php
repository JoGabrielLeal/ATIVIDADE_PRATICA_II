<?php
$produtos = [];

// Pega 4 produtos, da linha de comando, informando quantidade preco e total
for ($i = 1; $i <= 4; $i++) {
    echo "Produto $i:\n";
    $nome = readline("Nome: ");
    $quantidade = (int)readline("Quantidade: ");
    $preco = (float)readline("Preço unitário: ");
    
    $produtos[] = [
        'nome' => $nome,
        'quantidade' => $quantidade,
        'preco' => $preco,
        'total' => $quantidade * $preco
    ];
    echo "\n";
}

// Mostrar em formato de tabela, com str_pad
echo str_pad("Produto", 15) . str_pad("Qtd", 10) . str_pad("Preço Unit.", 15) . str_pad("Total", 10) . "\n";
echo str_repeat("-", 50) . "\n";

foreach ($produtos as $p) {
    echo str_pad($p['nome'], 15)
       . str_pad($p['quantidade'], 10)
       . str_pad(number_format($p['preco'], 2, ',', '.'), 15)
       . str_pad(number_format($p['total'], 2, ',', '.'), 10)
       . "\n";
}
?>