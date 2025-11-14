<?php
//se usa la base de datos del profesor
 $host = "pitalla.mx"; //"localhost"
 $usuario = "u45foplwxbgwy"; //"root"
 $password = "camaronesITSON"; //""
 $baseDatos = "db3b3p76lp779g"; //"torneospadeldb"

$con = new mysqli($host,$usuario,$password,$baseDatos);

if($con->connect_error){
    die("ERROR DE CONEXION: " .$con->connect_error);
}