<?php
$num1 = $_POST['number1'];
$num2 = $_POST['number2'];
$operacion = $_POST['operacion'];

switch($operacion)
{
    case 'suma':
        echo $num1, " + ", $num2, " = ", $num1 + $num2;
        break;
    case 'resta':
        echo $num1, " - ", $num2, " = ", $num1 - $num2;
        break;
    case 'producto':
        echo $num1, " x ", $num2, " = ", $num1 * $num2;
        break;
    case 'division':
        if($num2 == 0)
        {
            echo "No se puede dividir entre 0";
        }else{
            echo $num1, " / ", $num2, " = ", $num1 / $num2;
        }
}
?>