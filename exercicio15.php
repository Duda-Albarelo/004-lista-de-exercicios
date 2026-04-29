<?php

$temperatura = 27;

if ($temperatura < 15) {
    echo "A temperatura atual é {$temperatura}°C. <br/> <b>Status: Frio</b>";

} elseif ($temperatura >= 15 && $temperatura <= 25) {
    echo "A temperatura atual é {$temperatura}°C. <br/> <b>Status: Agradável</b>    ";

} elseif ($temperatura > 25 && $temperatura <= 35) {
    echo "A temperatura atual é {$temperatura}°C. <br/> <b>Status: Quente</b>";

} else {
    echo "A temperatura atual é {$temperatura}°C. <br/> <b>Status: Muito quente</b>";
}

?>