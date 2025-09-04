<?php

$servidor = "localhost";
$usuario = "root";
$contraseña = "";

$bases_datos = "tareas_db";
$conexion = new mysqli($servidor,$usuario,$contraseña,$bases_datos);
if($conexion->connect_error){

    die("Error de conexión: ". $conexion->connect_error);
    }else{
        echo "Conexión exitosa a la base datos.";
}
?>