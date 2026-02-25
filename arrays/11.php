<?php

/* 
 * Peça para o usuário digitar uma data. Exiba separadamente o dia, o mês e o ano. 
 */

$data=$_POST['data'];

echo 'Dia: '.$data[0].$data[1];
echo '<br>';
echo 'Mês: '.$data[3].$data[4];
echo '<br>';
echo 'Ano: '.$data[6].$data[7].$data[8].$data[9];