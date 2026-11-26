<?php

    $produtos = [
        ["nome" => "notebook", "proco" => 3200, "estoque" => 5],
        ["nome" => "mouse", "preco" => 120, "estoque" => 30],
        ["nome" => "teclado", "preco" => 250, "estoque" => 15],
    ];

    foreach ($produtos as $produto) {
        echo "produto: {$produto['nome']} | ";
        echo "preço: R$ {$produto['preco']} | ";
        echo "estoque: {$produto['estoque']} <br> ";
    }
?>