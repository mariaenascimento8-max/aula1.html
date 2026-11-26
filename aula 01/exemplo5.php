<?php

$turma = [
    ["nome" => "ana", "nota" => 9.0],
    ["nome" => "bruno", "nota" => 5.5],
    ["nome" => "carla", "nota" => 7.8],
    ["nome" => "diego", "nota" => 4.0],
    ["nome" => "elena", "nota" => 8.2],
];

$aprovados = [];

foreach ($turma as $aluno) {
    if ($aluno["nota"] >= 7.0) {
        $aprovados[] = $aluno["nome"];
    }
}

echo "Aprovados: " . implode(", ", $aprovados);
// Aprovados: Ana, Carla, Elena