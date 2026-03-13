<?php

$alunos = [];


for ($i = 1; $i <= 3; $i++) {

    echo "Digite o nome do aluno $i: ";
    $nome = trim(fgets(STDIN));

    $notas = [];

    for ($j = 1; $j <= 3; $j++) {
        echo "Digite a nota $j de $nome: ";
        $nota = floatval(trim(fgets(STDIN)));
        $notas[] = $nota;
    }

    $media = array_sum($notas) / count($notas);

    
    $alunos[$nome] = [
        "notas" => $notas,
        "media" => $media
    ];
}

$maiorMedia = -1;
$menorMedia = 11;
$alunoMaior = "";
$alunoMenor = "";


foreach ($alunos as $nome => $dados) {

    if ($dados["media"] > $maiorMedia) {
        $maiorMedia = $dados["media"];
        $alunoMaior = $nome;
    }

    if ($dados["media"] < $menorMedia) {
        $menorMedia = $dados["media"];
        $alunoMenor = $nome;
    }
}

echo "\nAluno com MAIOR média: $alunoMaior ($maiorMedia)\n";
echo "Aluno com MENOR média: $alunoMenor ($menorMedia)\n";

?>