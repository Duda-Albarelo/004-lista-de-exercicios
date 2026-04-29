<?php

$nota = 8.5;

if ($nota >= 8) {
    echo "Sua nota foi {$nota}. <b> <br/> Classificação: Excelente!</b>";
} elseif ($nota >= 6) {
    echo "Sua nota foi {$nota}. <b> <br/> Classificação: Bom.</b>";
} else {
    echo "Sua nota foi {$nota}. <b> <br/> Classificação: Reprovado.</b>";
}

?>