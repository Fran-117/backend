<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "conexion.php";

// Activar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$resultado = $conexion->query("SELECT * FROM alumnos");
$alumnos = [];

$id = 1; // Generador temporal de ID
while ($fila = $resultado->fetch_assoc()) {
    $alumnos[] = [
        "id" => $id++, 
        "nombres" => $fila["Nombres"],     // ← correcto
        "apellidos" => $fila["Apellidos"], // ← correcto
        "matricula" => $fila["Matrícula"] // ← correcto
    ];
}

echo json_encode($alumnos);
?>
