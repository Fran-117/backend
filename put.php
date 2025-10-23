<?php
include "cors.php";
include "conexion.php";

$info = json_decode(file_get_contents("php://input"), true);
$id = $info["id"];
$nombres = $info["Nombres"];
$apellidos = $info["Apellidos"];
$matricula = $info["Matrícula"];

$stmt = $conexion->prepare("UPDATE alumnos SET nombres=?, apellidos=?, matricula=? WHERE id=?"); // Prepara la instrucción de actualizar los datos
$stmt->bind_param("sssi", $nombres, $apellidos, $matricula, $id);
$stmt->execute();
echo json_encode(["estado" => "Usuario actualizado"]);
$stmt->close();
?>
