<?php
$nomes = array ($_POST["n1"],$_POST["n2"], $_POST["n3"], $_POST["n4"], $_POST["n5"]);

echo "Vetor original com os nomes:";
echo '<br>';
echo '<br>';
foreach ($nomes as $original){
	echo strrev($original)."<br>";
   // echo $original. "<br>";
}

echo '<br>';
echo '<br>';
echo "Vetor invertido com os nomes:";
echo '<br>';
echo '<br>';
for ($i=4; $i>=0; $i--){
   echo $nomes[$i]. "<br>";
}


?>