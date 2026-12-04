<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>

<body>
    <h1>Alta empleado </h1>
    <form name='formulario' action=mysql.php method='POST'>
        <input type='text' name='dni'placeholder='DNI'></br></br>
        <input type='text' name='nombre' placeholder='Nombre'></br></br>
        <input type='date' name='fecha_ini'> </br> </br>
        <button type='submit' name='boton'>Alta empleado</button>
    </form>
    
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{

    $dni = $_POST['dni'];
    $nombre = $_POST['nombre'];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    try {
        // 1. Conexión
        $conn = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 2. Iniciar transacción
        $conn->beginTransaction();

        // 3. Preparar consulta
        $stmt = $conn->prepare("INSERT INTO empleado (dni, nombre)VALUES (:dni, :nombre)");

        // 4. Asociar parámetros
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':nombre', $nombre);

        // 5. Ejecutar consulta
        $stmt->execute();

        // 6. Confirmar transacción
        $conn->commit();


        echo "Departamento creado correctamente";

    } catch (PDOException $e) 
    {

        if (isset($conn) && $conn->inTransaction()) 
        {
            $conn->rollBack();
        }

        echo "Error: " . $e->getMessage();
    }

    $conn = null;
}
?>   
</body>

</html>