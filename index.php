<?php
$conexion = mysqli_connect("localhost","root","","pruebaseman8") or die("hay problema viejo");

$reg = mysqli_query($conexion, "SELECT * FROM estudiante") or die ("ERROR MI HERMANO" . mysqli_error($conexion));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muestra de datos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    

</head>
<body>
  <div class="container">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">NOMBRE</th>
      <th scope="col">APELLIDO</th>
      <th scope="col">CORREO</th>
      <TH scope="col">TELEFONO</TH>
      <TH scope="col">MATRICULA</TH>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    while($row = mysqli_fetch_array($reg)){
    ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['nombre']; ?></td>
      <td><?php echo $row['apellido']; ?></td>
      <td><?php echo $row['correo']; ?></td>
      <td><?php echo $row['telefono']; ?></td>
      <td><?php echo $row['matricula']; ?></td>
      <td><a href="Registraredit.php?id=<?php echo $row['id']; ?>;">editar</a></td>
    </tr>
  </tbody>
  <?php
    }
    ?>
</table>
<a href="formularioinsertar.php"><button type="button" class="btn btn-success">Success</button></a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>