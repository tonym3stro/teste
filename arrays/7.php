<?php

$nomefamilia = array('Barbara', 'Nilo', 'Silvia');

$eu = strlen($nomefamilia[0]);

$pai = strlen($nomefamilia[1]);

$mae = strlen($nomefamilia[2]);

$soma = $eu + $pai + $mae;

echo '<strong>Exercício 7</strong><br>';

echo '<br>';

echo 'Barbara + Nilo + Silvia<br>';
echo 'Total de caracteres dos nomes acima = <strong>' . $soma . '</strong><br>';

echo '<br>';

echo '<a href="index.html">Página Inicial</a>';

?>