<?php

$vetor = array(2,3,5,7,11,13,17,19,23,29);

$soma = $vetor[9] + $vetor[5];
$sub = $vetor[8] - $vetor[4];

$produto = 1;

for($i=0;$i<=9;$i++){
$produto = $produto * $vetor[$i];
}f

echo "SOMA= ".$soma . "<br>";
echo "SUBTRAÇÃO= ".$sub . "<br>";
echo "MULTIPLICAÇÃO= ".$produto . "<br>";
?>