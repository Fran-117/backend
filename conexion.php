<?php
$conexion = new mysqli ("localhost", "root", "", "alumno");

if ($conexion -> connect_error){
    die("Error al conectar con la base de datos". $conexion ->connect_error );
}

?>
