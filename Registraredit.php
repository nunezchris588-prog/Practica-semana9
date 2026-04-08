<?php
$conexion = mysqli_connect("localhost","root","","pruebaseman8") or die("hay problema viejo");
$id = $_GET['id'];
$reg = mysqli_query($conexion, "SELECT * FROM estudiante WHERE id = $id") or die ("ERROR MI HERMANO" . mysqli_error($conexion));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <form action="actualizar.php" method="POST">
        <fieldset>
            <legend>
                <input type="hidden" name="id" value="<?php echo $row['nombre'];?>">
                <?php if($row = mysqli_fetch_array($reg)){?>
                <div>
                    <label for="">nombre:</label>
                    <input type="text" name="nombre" required value="<?php echo $row['nombre']; ?>">
                </div>
                <br>
                <div>
                    <label for="">apellido:</label>
                    <input type="text" name="apellido" required value="<?php echo $row['apellido']; ?>">
                </div>
                <br>
                <div>
                    <label for="">correo:</label>
                    <input type="text" name="correo" required value="<?php echo $row['correo']; ?>">
                </div>
                <br>
                <div>
                    <label for="">telefono:</label>
                    <input type="text" name="telefono" required value="<?php echo $row['telefono']; ?>">
                </div>
                <br>
                <div>
                    <label for="">matricula:</label>
                    <input type="text" name="matricula" required value="<?php echo $row['matricula']; ?>">
                </div>
                <br>
                <?php }?>
            </legend>
        </fieldset>    
        <button type="submit">Enviar</button>
    </form>
</body>
</html>