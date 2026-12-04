<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar fichero</title>
</head>
<body>
    Leer fichero alumnos2.txt
     <form method="post" action="fichero4.php">
        <input type="submit" name="enviar" value="Mostrar datos del fichero alumnos2.txt">
    </form>
    

<?php
if (isset($_POST['enviar']))
{

    $fichero = fopen("alumnos2.txt","r");
    $numFilas = 0;
    echo "<h2>Listado de alumnos </h2>";
    echo " <table>";
    echo"<tr>";
    echo "<th> Nombre </th><th>Apellido 1 </th><th>Apellido 2 </th><th>Fecha nacimiento </th><th>Localidad </th>" ;
    echo "</tr>";
    $linea = fgets($fichero);
    while($linea != false)
    {
        $partes = explode("##",$linea);
        $nombre = $partes[0];
        $apellido1 = $partes[1];
        $apellido2 = $partes[2];
        $fecha = $partes[3];
        $localidad = $partes[4];

    
        echo"<tr>";

        echo"<td>".$nombre."</td>";
        echo"<td>".$apellido1. "</td>";
        echo"<td>".$apellido2 ."</td>"; 
        echo"<td>".$fecha. "</td>"; 
        echo"<td>".$localidad ."</td>";
        echo"</tr>";
        $numFilas = $numFilas + 1;
        $linea = fgets($fichero);
        
    
    }
    echo " </table>";
    fclose($fichero);

    echo"Número de filas: ",$numFilas;
}
?>

</body>
</html>