<?php
//include es apra incluir el archivo en esa linea 
//como si fuera parte del codigo

include_once("modulos/db.php");

/* es diferente al import (el include es como pegar 
todo el codigo y el import es tener que instanciarlo)*/

$resultado = $con->query("SELECT * FROM jugadores");
$con->close();

$rows="";

while($jugador= $resultado->fetch_assoc()){
   $rows.=
    "<tr>
        <th> $jugador[id]</th>
        <td> $jugador[nombre]</td>
        <td> $jugador[correo]</td>
        <td> $jugador[edad]</td>
        <td>
            <a class='btn btn-ligth btn-sm' href='editar.php?id=$jugador[id]'> <i class='bi bi-screwdriver'></i> </a>
            /
            <a class='btn btn-ligth btn-sm' href='eliminar.php?id=$jugador[id]'><i class='bi bi-trash'></i> </a>
    </tr>";
}

?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content = "width=device-width, initial-scale=1.0">
        <tittle> Hellou </tittle>
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css'>
</head>
<body>

<h2>JUGADORES</h2>

<?php if(isset($_GET["eliminado"])){ ?>
 <div class="alert alert-warning" role="alert">
  EL USUARIO FUE ELIMINADO
</div>

<?php } ?>

 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

 <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">nombre</th>
      <th scope="col">correo</th>
      <th scope="col">edad</th>
      <th scope="col">acciones</th>
    </tr>
  </thead>
  <tbody>
        <?= $rows; ?>
  </tbody>
</table>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>