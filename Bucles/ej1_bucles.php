<HTML>
<HEAD><TITLE> EJ1 Bucles – Estadística secuencia </TITLE></HEAD>
<BODY>
<?php
 $inicio = 1;
 $fin = 100;
$sumaTotal = 0;
$numPares = 0;
$numImpares = 0;
$multiplosDe3 = 0;
 for ($i = $inicio; $i <= $fin; $i++)
{
    if($i % 2 == 0)
    {
        $numPares = $numPares + 1;
    }else
    {
        $numImpares = $numImpares + 1;
    }
    if($i % 3 == 0)
    {
        $multiplosDe3 =$multiplosDe3 + 1;
    }
    $sumaTotal = $sumaTotal + $i;
}

echo"Números del 1 al 100 </br>";

echo "Cantidad de números:",$fin,"</br>";
echo "Números pares: ",$numPares ,"</br>";
echo "Números impares: ",$numImpares, "</br>";
echo "Multiplos de 3: ", $multiplosDe3 ,"</br>";
echo "Suma total: ", $sumaTotal;
?>
</BODY>
</HTML>