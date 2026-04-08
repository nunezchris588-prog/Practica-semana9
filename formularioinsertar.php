<?php
$conexion = mysqli_connect("localhost","root","","pruebaseman8") or die("hay problema viejo");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>
</head>
<body>
    <form action="insertar.php" method="POST">
        <fieldset>
            <legend>
                <div>
                    <label for="">nombre:</label>
                    <input type="text" name="nombre" required>
                </div>
                <br>
                <div>
                    <label for="">apellido:</label>
                    <input type="text" name="apellido" required>
                </div>
                <br>
                <div>
                    <label for="">correo:</label>
                    <input type="text" name="correo" required>
                </div>
                <br>
                <div>
                    <label for="">telefono:</label>
                    <input type="text" name="telefono" required>
                </div>
                <br>
                <div>
                    <label for="">matricula:</label>
                    <input type="text" name="matricula" required>
                </div>
                <br>
                <button type="submit">Enviar</button>
            </legend>
        </fieldset>
    </form>
</body>
</html>