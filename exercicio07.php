<?php

$valor_compra = 250.00;

if ($valor_compra >= 200) {
    echo "O valor da sua compra foi R$ {$valor_compra}. <b> <br/> Resultado: Frete grátis!</b>";
} else {
    echo "O valor da sua compra foi R$ {$valor_compra}. <b> <br/> Resultado: Frete pago.</b>";
}
?>