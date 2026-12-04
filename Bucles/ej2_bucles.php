<HTML>
<HEAD><TITLE> EJ2 Bucles – Tabla multiplicar </TITLE></HEAD>
<BODY>
<?php
 $num = 8;
echo "<table border= 1>";

echo "<tr>";
echo "<th>Operación </th><th>Resultado</th>";
echo "</tr>";
 for($i = 1;$i <= 10;$i++)
{
    echo "<tr>";
    echo "<td>".$num," x " ,$i."</td>";
    echo "<td>".$num * $i ."</td>"; 
    echo "</tr>";
}

?>
</BODY>
</HTML>