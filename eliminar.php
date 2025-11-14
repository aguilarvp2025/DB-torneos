<?php

include_once("modulos/db.php");

$id = $_GET["id"];
$resultado = $con->query("DELETE FROM jugadores where id = $id");

if ($resultado ){
    header("location:index.php?eliminado=$id");
}else{
    echo "el judador $id no se eliminó correctamente";
}

/* -----URL-----
dominio:https://pagina.com -- http://localhost
archivo: /carpeta/index/.php
parametros: ?nombre=valor & nombre2=valor2 

https://localhost/torneos/eliminar.php?id=5

*/
?>