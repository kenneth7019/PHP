<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>

<body>
    <h1>Alta departamento </h1>
    <form name='formulario' action=mysql.php method='POST'>
        <input type='text' name='cod_dpto'placeholder='Codigo departamento'></br></br>
        <input type='text' name='nombre' placeholder='Nombre'></br></br>
        <button type='submit' name='boton'>Alta departamento</button>
    </form>
    
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{

    $nombre = $_POST['nombre'];
    $cod_dpto = $_POST['cod_dpto'];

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
        $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto, nom_dpto)VALUES (:cod_dpto, :nom_dpto)");

        // 4. Asociar parámetros
        $stmt->bindParam(':cod_dpto', $cod_dpto);
        $stmt->bindParam(':nom_dpto', $nombre);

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