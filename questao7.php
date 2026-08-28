<?php

$valor = (float) readline("Digite o valor do produto: ");
$quantidade = (int) readline("Digite a quantidade: ");

$valortotal = $valor * $quantidade; 

echo "O valor total da compra é: R$ " . $valortotal . "\n";

?>
