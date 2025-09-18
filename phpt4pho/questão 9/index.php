<?php
$valores = [10, 20, 30, 40];
$soma = 0;

for ($i = 0; $i < count($valores); $i++) {
    $soma += $valores[$i]; 
}

echo "A soma dos valores é: $soma";
?>