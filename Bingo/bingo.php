<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartón de Bingo</title>
    <style>
        table { border-collapse: collapse; }
        td { border: 1px solid #333; width: 40px; height: 40px; text-align: center; }
    </style>
</head>
<body>

<?php
$carton = [];

for ($columna = 0; $columna < 7; $columna++) {

    if ($columna == 6) {
        $carton[$columna] = [-1, 60, -1];

    } else {

        $min = ($columna * 10) + 1;
        $max = ($columna + 1) * 10;

       if($columna == 5){
        $max = 59;
       }

        $numerosColumna = [];

        while (count($numerosColumna) < 3) {
            $numero = rand($min, $max);

            if (!in_array($numero, $numerosColumna)) {
                $numerosColumna[] = $numero;
            }

        }
        $carton[$columna] = $numerosColumna;
    }
  }
$nulls = 0;

while ($nulls < 4) 
{
    $col = rand(0, 4);
    $fil = rand(0, 2);

    if ($carton[$col][$fil] !== -1) 
    {
        $carton[$col][$fil] = -1;
        $nulls++;
    }
}

var_dump($carton);

$lleno = false;
$contador = 0;
do{
    
    $bombo = rand(1,60);
    for ($fila = 0; $fila < 3; $fila++) 
        {
        for ($columna = 0; $columna < 7; $columna++) 
        {
            if ($bombo == $carton[$columna][$fila])
            {
                $carton[$columna][$fila] = 0;
                $contador++;
            }
        }
    }
    if($contador == 15){
        $lleno = true;
    }
}while($lleno !=true);

print "<table>";

for ($fila = 0; $fila < 3; $fila++) {

    print "<tr>";

    for ($columna = 0; $columna < 7; $columna++) {
        print "<td>" . $carton[$columna][$fila] . "</td>";
    }

    print "</tr>";
}
print "</table>";

if($lleno)
{
    print "Has ganado";
}
?>

</body>
</html>