<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>

<body>
    <form name='calculadora' action='calculadora.php' method='POST'>
        <h1>CALCULADORA</h1>
        Operando 1:</br>
        <input type='number' name='number1' size='2'> </br>
        Operando 2:</br>
        <input type='number' name='number2' size='2'> </br>
        Selecciona Operación: </br>
        <input type='radio' name='operacion' value='suma'>Suma</br>
        <input type='radio' name='operacion' value='resta'>Resta</br>
        <input type='radio' name='operacion' value='producto'>Producto</br>
        <input type='radio' name='operacion' value='division'>División</br>
        <input type='submit' value="Enviar">
        <input type='reset' value="Borrar">
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']=='POST')
    {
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
    }
    ?>

</body>
</html>