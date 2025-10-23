<?php
include "cors.php";
include "conexion.php";

$info = json_decode(file_get_contents("php://input"), true); 
$id = $info["id"]; //asocia el id con la variable

    $stmt = $conexion->prepare("DELETE FROM alumnos WHERE id=?"); // prepara la instrucción de borrar
$stmt->bind_param("i", $id);
$stmt->execute();
echo json_encode(["estado" => "Usuario eliminado"]);
$stmt->close();
?>
