<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de alumnos</title>
</head>
<body>
    <h1>Alta de alumnos</h1>

    <form method="post" action="fichero1.php">
        Nombre: <input type="text" name="nombre"><br><br>
        Apellido 1: <input type="text" name="apellido1"><br><br>
        Apellido 2: <input type="text" name="apellido2"><br><br>
        Fecha de nacimiento: <input type="text" name="fecha"><br><br>
        Localidad: <input type="text" name="localidad"><br><br>
        <input type="submit" name="enviar" value="Guardar alumno">
        <input type="reset" name="resetear" value="Limpiar">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre    = $_POST['nombre'];
    $apellido1 = $_POST['apellido1'];
    $apellido2 = $_POST['apellido2'];
    $fecha     = $_POST['fecha'];
    $localidad = $_POST['localidad'];

    $nombre    = str_pad(substr($nombre, 0, 40), 40);

    $apellido1 = str_pad(substr($apellido1, 0, 41), 41);

    $apellido2 = str_pad(substr($apellido2, 0, 42), 42);

    $fecha     = str_pad(substr($fecha, 0, 10), 10);

    $localidad = str_pad(substr($localidad, 0, 27), 27);

    $linea = $nombre . $apellido1 . $apellido2 . $fecha . $localidad . "\n";

    $fichero = fopen("alumnos1.txt", "a");
    fwrite($fichero, $linea);
    fclose($fichero);

    echo "Alumno guardado correctamente.";
}
?>
</body>
</html>