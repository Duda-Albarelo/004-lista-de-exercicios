<?php

$idade = 18;
$nivel = 2;
$bloqueado = false; 

if ($bloqueado == true) {
    echo "Status: Usuário bloqueado. <br/> <b>Resultado: Acesso negado</b>";

} elseif ($nivel == 3) {
    echo "Nível: Administrador. <br/> <b>Resultado: Acesso total</b>";

} elseif ($nivel == 2 && $idade >= 18) {
    echo "Nível: Moderador | Idade: {$idade}. <br/> <b>Resultado: Acesso parcial</b>";

} else {
    echo "Nível: {$nivel} | Idade: {$idade}. <br/> <b>Resultado: Acesso limitado</b>";
}

?>