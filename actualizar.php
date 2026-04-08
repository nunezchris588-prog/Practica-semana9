<?php
$conexion = mysqli_connect("localhost","root","","pruebaseman8") or die("hay problema viejo");
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$matricula = $_POST['matricula'];

mysqli_query ($conexion, "UPDATE estudiante set nombre = '$nombre', 
apellido = '$apellido', 
correo = '$correo', 
telefono = '$telefono', 
matricula = '$matricula' where estudiante.id = $id") or die ("ERROR MI HERMANO" . mysqli_error($conexion));
 
mysqli_close($conexion);
header("location: index.php");