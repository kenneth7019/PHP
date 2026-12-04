<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siete y Media</title>
</head>
<body>
    <?php
    $palos = ["corazones","diamantes","treboles","picas"];
    $numeros =["A",2,3,4,5,6,7,"J","Q","K"];
    function ValorCartas($numero):float
    {
        if($numero ==="A")
        {
            return 1;
        }
        if($numero >=2 || <=7)
        {
            return $numero;
        }
        return 0.5;
    }
    function crearBaraja(array $palos, array $numeros):array
    {
        $baraja = [];
        foreach($palos as $palo)
        {
            foreach($numeros as $numero)
            {
                $baraja = ["palo"=>$palo , "numero"=> $numero, "valor"=> ValorCartas($numero),]
            }
        }
        return $baraja;
    }
    $baraja = crearBaraja($palos,$numeros);
    
    function mezclarBaraja($baraja)
    {
       return shuffle($baraja);
    }
    ?>


</body>
</html>