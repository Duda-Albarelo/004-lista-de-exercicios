<?php

$valor_compra = 250.00;

if ($valor_compra >= 200) {
    echo "O valor da compra é R$ {$valor_compra}. <b> <br/> Resultado: Frete grátis!</b>";
} else {
    echo "O valor da compra é R$ {$valor_compra}. <b> <br/> Resultado: Você precisa comprar mais para ter frete grátis.</b>      ";
}

?>