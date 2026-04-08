<?php
$conexion = mysqli_connect("localhost","root","","pruebaseman8") or die("hay problema viejo");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$matricula = $_POST['matricula'];

mysqli_query ($conexion, "INSERT INTO estudiante 
VALUES( NULL, '$nombre','$apellido','$correo','$telefono','$matricula')") 
or die ("ERROR MI HERMANO" . mysqli_error($conexion));
 
mysqli_close($conexion);
header("location: index.php");
?>