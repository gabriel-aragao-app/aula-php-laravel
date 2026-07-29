<?php
/*
Crie um programa que contenha um array com as seguintes notas:

-João: 8
-Pedro: 5
-Maria: 9
-Carlos: 4
-júlia: 7

1. deve percorrer o um laço de repetição FOR / WHILE / FOREACH

2.usar if else para verificar condição
    - nota maior ou igual a 7 exibir  APROVADOR
    - caso contrario exibir REPROVADO
    - nome + nota
3. informar quantos alunos foram reprovados
- quantos alunos foram aprovador
- media de notas da turma
*/

$alunos_notas = [
    "João" => "8",
    "Pedro" => "5",
    "Maria" => "9",
    "Carlos" => "4",
    "Júlia" => "7"
];

$aprovados = 0;
$reprovados = 0;

foreach ($alunos_notas as $aluno => $nota) {

    if ($nota >= 7) {
        $aprovados++; 
    } else {
        $reprovados++;
    }
    
    $status;

    if ($nota > 7) {
        $status = "Aprovado";
    }else {
        $status = "Reprovado";
    };

    echo "<br>
    Aluno: $aluno<br>
    Nota: $nota<br>
    Status: $status
    <br>";
    
}

echo "<br><strong>Total aprovados:</strong> $aprovados<br><strong>Total reprovados:</strong> $reprovados<br>";

?>