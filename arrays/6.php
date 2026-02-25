<?php
//6) Faça um programa em PhP que:
//a. Crie um array CIDADES, passando o nome de 5 cidades;
//b. Mostre todos os registros do array CIDADES na tela;
//c. Altere o nome da cidade contida no índice número 4 do array CIDADES;
//d. Mostre a posição 4 do array CIDADES na tela;
//e. Crie uma posição nova para o array CIDADES passando um novo valor para ele;
//f. Altere o nome da cidade contida na posição número 2 do array CIDADES;
//g. Mostre todos os registros do array CIDADES na tela.

$vetorA = array  ('urugauiana', 'itaqui', 'Salvador' ,' baia', 'uruguai');
echo $vetorA [0] . "<br>";
echo $vetorA [1] . "<br>";
echo $vetorA [2] . "<br>";
echo $vetorA [3] . "<br>";
echo $vetorA [4] . "<br>";
 
$vetorA[4]='italia';

echo $vetorA[4].'<br>';

$vetorA[5] = 'Porto Alegre';

echo $vetorA [5] . "<br>";


$vetorA[2]='gramado';


for($i=0; $i<=5; $i++){
	echo "POS[".$i."]= ".$vetorA[$i]. "<br>";
}

foreach($vetorA as $indice => $valor){
echo "POS2[".$indice."]=".$valor. "<br>";
	
}
   
?>