<?php
$num = $_POST['numero'];
$n = $num;
$numBinario='';

if($num == 0)
{
    echo "Número Decimal: ", $num;
    echo "Número Binario: 0";
}
while ($n > 0)
{
    $numBinario = ($n % 2). $numBinario;
    $n = floor($n / 2);
}
echo "Resultado de la conversión </br>";
echo "Número Decimal: " , $num ,"</br>";
echo "Número binario: ", $numBinario;

?>