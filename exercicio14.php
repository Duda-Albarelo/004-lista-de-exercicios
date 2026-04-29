<?php

$salario_base = 3000.00;
$anos_empresa = 6;
$atingiu_meta = true;

if ($anos_empresa >= 5 && $atingiu_meta == true) {
    $bonus = $salario_base * 0.20; // 20%
} elseif ($anos_empresa >= 2 && $atingiu_meta == true) {
    $bonus = $salario_base * 0.10; // 10%
} else {
    $bonus = 0;
}

$salario_final = $salario_base + $bonus;

echo "Com {$anos_empresa} anos de empresa, o bônus foi de R$ {$bonus}. O salário final é R$ {$salario_final}";

?>