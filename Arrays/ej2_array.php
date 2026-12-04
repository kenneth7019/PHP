<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
     $temperaturas = array(18,21,24,25,22,20,26,23,21);
    
     $cont = 0;
     $indice = 0;
     $tempMaxima = 0;
     $difDiaAnterior = 0;
     while($cont < count($temperaturas))
    {
        if($temperaturas[$indice] > $tempMaxima)
        {
            $tempMaxima = $temperaturas[$indice];
            $diaMax = $indice;
        }
        if($indice < count($temperaturas))
        {
            if($temperaturas[$indice + 1] > $temperaturas[$indice])
            {
                $tempMinima = $temperaturas[$indice];
                $diaMin = $indice;
            }
        }else
        {
            if($temperaturas[$indice]< $temperaturas[$indice - 1])
            {
                $tempMinima = $temperaturas[$indice];
                $diaMin = $indice;
            }
        }
        
        $indice++;
        $cont++;
        $sumatorio += $temperaturas[$indice];
    }
    echo"<table border = 1>";
    echo"<tr> <th>Dia</th> <th>Temperatura</th><th>Diferencia dia anterior</th></tr>";
    for($i = 0; $i < count($temperaturas);$i++)
    {
        if($i != 0)
        {
            echo"<tr>";
            $difDiaAnterior = $temperaturas[$i] - $temperaturas[$i -1];
            echo"<td>$i</td> <td>$temperaturas[$i]</td><td>$difDiaAnterior</td>";
            echo "</tr>";
        }else{
            echo"<tr>";
            echo"<td>$i</td> <td>$temperaturas[$i]</td><td>$difDiaAnterior</td>";
            echo "</tr>";
        }
    }

    echo "</table>";
    $tempMedia = $sumatorio / count($temperaturas);
    echo "Temperatura maxima: $tempMaxima<br>"; 
    echo "Temperatura mínima: $tempMinima<br>"; 
    echo "Temperatura media: $tempMedia<br>"; 

    for($i = 0 ;$i < count($temperaturas);$i++)
    {
        if($temperaturas[$i]> $tempMedia)
            {
                $numDias +=1 ;
            }
    }
    echo "Número de dias por encima de la media: $numDias<br>"; 
    
    ?>
</body>
</html>