<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$numeros=array(1,8,9,10,5);
$y=$numeros[0];
for ($i = 0; $i < 5; $i++) {
    if ($numeros[$i] > $y) {
     $y=$numeros[$i];
    }
    
}
 echo "Maior: ".$y. "<br>" ; 
 
 
echo "Maior valor do array=".MAX($numeros);
 
 ?>