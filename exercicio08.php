<?php

// 1. Usar variáveis ($)
$valor_compra = 250.00;

// 2. Usar operações matemáticas e condicionais
if ($valor_compra >= 200) {
    // 3. Exibir mensagens completas com interpolação
    echo "O valor da compra é R$ {$valor_compra}. <b> <br/> Resultado: Frete grátis!</b>";
} else {
    echo "O valor da compra é R$ {$valor_compra}. <b> <br/> Resultado: Frete pago.</b>  ";
}

?>