
<?php

/* 
 9) Peça ao usuário para digitar várias idades.
 *  Exiba quantas pessoas são maior de idade 
 * (18 anos) e quantas são menores. 
 */

$idade = array();
$idade [0]= $_GET['p1'];
$idade [1]= $_GET['p2'];
$idade [2]= $_GET['p3'];
$idade [3]= $_GET['p4'];
$idade [4]= $_GET['p5'];

$maior=0;
$menor=0;

    
if($idade[0]>=18){
    echo "P1($idade[0]): maior de idade! <br>";
    $maior=$maior+1;
}
else {
    echo "P1($idade[0]): menor de idade! <br>";
    $menor=$menor+1;
}
//--------------------------------------------------------------------------------------------
if($idade[1]>=18){
    echo "P2($idade[1]): maior de idade! <br>";
    $maior=$maior+1;
}
else {
    echo "P2($idade[1]): menor de idade! <br>";
    $menor=$menor+1;
}
//--------------------------------------------------------------------------------------------

if($idade[2]>=18){
    echo "P3($idade[2]): maior de idade! <br>";
    $maior=$maior+1;
}
else {
    echo "P3($idade[2]): menor de idade! <br>";
    $menor=$menor+1;
}
//--------------------------------------------------------------------------------------------

if($idade[3]>=18){
    echo "P4($idade[3]): maior de idade! <br>";
    $maior=$maior+1;
}
else {
    echo "P4($idade[3]): menor de idade! <br>";
    $menor=$menor+1;
}
//--------------------------------------------------------------------------------------------

if($idade[4]>=18){
    echo "P5($idade[4]): maior de idade! <br><br>";
    $maior=$maior+1;
}
else {
    echo "P5($idade[4]): menor de idade! <br><br>";
    $menor=$menor+1;
}

//--------------------------------------------------------------------------------------------

echo "Maiores de idade: $maior <br>";
echo "Menores de idade: $menor";
?>