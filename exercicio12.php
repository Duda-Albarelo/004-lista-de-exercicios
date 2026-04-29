<?php

$valor_compra = 150.00;
$eh_vip = true; // true para Sim, false para Não

if ($valor_compra >= 200 || $eh_vip == true) {
    $desconto = $valor_compra * 0.15;
    $valor_final = $valor_compra - $desconto;
    echo "Desconto de 15% aplicado!<br> <b>Valor final: R$ {$valor_final}</b>   ";

} elseif ($valor_compra >= 100) {
    $desconto = $valor_compra * 0.10;
    $valor_final = $valor_compra - $desconto;
    echo "Desconto de 10% aplicado!<br> <b>Valor final: R$ {$valor_final}</b>";

} else {
    // Regra 3: Sem desconto
    $valor_final = $valor_compra;
    echo "Sem desconto aplicado.<br> <b>Valor final: R$ {$valor_final}</b>";
}

?>