<?php


echo "Digite o nome do aluno: ";
$nome = trim(fgets(STDIN));


$notas = [];


for ($i = 1; $i <= 3; $i++) {
    echo "Digite a nota $i: ";
    $nota = floatval(trim(fgets(STDIN)));
    $notas[] = $nota;
}


$media = array_sum($notas) / count($notas);


echo "\nAluno: $nome\n";
echo "Média: $media\n";

if ($media >= 7) {
    echo "Situação: Aprovado\n";
} elseif ($media >= 5 && $media < 7) {
    echo "Situação: Recuperação\n";
} else {
    echo "Situação: Reprovado\n";
}

?>