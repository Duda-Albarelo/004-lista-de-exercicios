<?php

$usuario = "admin";
$senha = "dionisionota10";

// Verificação de acesso usando o operador lógico && (E)
if ($usuario == "admin" && $senha == "dionisionota10") {
    echo "Usuário: {$usuario}. <br/> <b>Status: Acesso permitido!</b>";
} else {
    echo "Usuário ou senha incorretos. <br/> <b>Status: Acesso negado.</b>";
}

?>