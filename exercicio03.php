<?php
$valor_compra = 100.00;

if ($valor_compra >= 100) {
    // Cálculo
    $valor_desconto = $valor_compra * 0.10;
    $valor_final = $valor_compra - $valor_desconto;
    
    echo "Obrigado por comprar em nossa loja! Você recebeu 10% de desconto! O valor original era R$ {$valor_compra} e o Valor final é: R$ {$valor_final}";

} else {
    $valor_final = $valor_compra;
    
    echo "Obrigado por comprar em nossa loja! Infelizmente, querido usuário, compras abaixo de R$ 100 não têm desconto. Valor final: R$ {$valor_final}";

}

?>