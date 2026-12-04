<?php
$num = $_POST['numero'];
$n = $num;
$operacion = $_POST['operacion'];
switch($operacion)
{
    case 'Binario':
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
        break;
    case 'Octal':
        $numOctal='';

        if($num == 0)
        {
            echo "Número Decimal: ", $num;
            echo "Número Octal: 0";
        }
        while ($n > 0)
        {
            $numOctal = ($n % 8). $numOctal;
            $n = floor($n / 8);
        }
        echo "Resultado de la conversión </br>";
        echo "Número Decimal: " , $num ,"</br>";
        echo "Número Octal: ", $numOctal;
        break;
    case 'Hexadecimal':
        $numHexa='';

        if($num == 0)
        {
            echo "Número Decimal: ", $num;
            echo "Número Hexadecimal: 0";
        }
        while ($n > 0)
        {
            $resto = $n % 16;
           
            if ($resto == 10) 
            {
                $resto = 'A';
            }
            if ($resto == 11) {
                $resto = 'B';
            }
            if ($resto == 12) {
                $resto = 'C';
            }
            if ($resto == 13) {
                $resto = 'D';
            }
            if ($resto == 14) {
                $resto = 'E';
            }
            if ($resto == 15) {
                $resto = 'F';
            }
            $numHexa = $resto. $numHexa;
            $n = floor($n / 16);
        }
        echo "Resultado de la conversión </br>";
        echo "Número Decimal: " , $num ,"</br>";
        echo "Número Hexadecimal: ", $numHexa;
        break;
    case 'Todos sistemas':
        $numBinario='';

        if($num == 0)
        {
           $numBinario = 0;
        }
        while ($n > 0)
        {
            $numBinario = ($n % 2). $numBinario;
            $n = floor($n / 2);
        }
        
        $n = $num;
        $numOctal='';

        if($num == 0)
        {
            $numOctal = 0;
        }
        while ($n > 0)
        {
            $numOctal = ($n % 8). $numOctal;
            $n = floor($n / 8);
        }
        
        $n = $num;
        $numHexa='';

        if($num == 0)
        {
            $numHexa = 0;
        }
        while ($n > 0)
        {
            $resto = $n % 16;
           
            if ($resto == 10) 
            {
                $resto = 'A';
            }
            if ($resto == 11) {
                $resto = 'B';
            }
            if ($resto == 12) {
                $resto = 'C';
            }
            if ($resto == 13) {
                $resto = 'D';
            }
            if ($resto == 14) {
                $resto = 'E';
            }
            if ($resto == 15) {
                $resto = 'F';
            }
            $numHexa = $resto. $numHexa;
            $n = floor($n / 16);
        }
        echo "Resultado de la conversión </br>";
        echo "Número Decimal: ", $num, "</br>";
        echo "Número Binario: ", $numBinario, "</br>";
        echo "Número Octal: ", $numOctal, "</br>";
        echo "Número Hexadecimal: ", $numHexa;
        break;
    default:
        echo'Operacion no válida';

}

?>