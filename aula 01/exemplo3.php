<?php 

$cardapio = [
    "frango grelhado" => 32.90,
    "salada" => 24.50,
    "suco de laranja" => 9.90,
    "Pudim" => 12.00
];

echo "<h2>Itens do Cardápio <br></h2>";

foreach ($cardapio as $prato => $valor) {
    echo "$prato - R$ $valor<br>";
}