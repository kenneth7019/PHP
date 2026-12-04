<HTML>
<HEAD><TITLE> EJ3 Bucles – Tablas multiplicar </TITLE></HEAD>
<BODY>
<?php
 $num1 = 3;
 $num2 = 7;

 for($i = $num1 ; $i <= $num2;$i++)
{
    echo "<table border= 1>";
    echo "<tr>";
    echo "<th>Operacion</th><th>Resultado</th>";
    echo "TABLA DEL ", $i, "</br>";
    for($j = 0 ; $j <= 10;$j++)
    {
        echo "<tr>";
        echo "<td>",$i, " x ", $j ,"</td>";
        echo "<td>", $i * $j, "</td>";
        echo"</tr>";
    }
    echo "</br>";
}
?>
</BODY>
</HTML>