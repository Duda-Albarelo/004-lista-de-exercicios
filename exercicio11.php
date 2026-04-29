<?php

$nota = 7.5;
$frequencia = 80;

if ($nota >= 6 && $frequencia >= 75) {
    echo "Nota: {$nota} | Frequência: {$frequencia}%. <b> <br/> Resultado: O aluno está aprovado!</b>";
} elseif ($nota >= 6 && $frequencia < 75) {
    echo "Nota: {$nota} | Frequência: {$frequencia}%. <b> <br/> Resultado: O aluno está reprovado por falta.</b>";
} else {
    echo "Nota: {$nota} | Frequência: {$frequencia}%. <b> <br/> Resultado: O aluno está reprovado por nota.</b>";
}

?>