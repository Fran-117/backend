<?php
// CORS headers — deben ir antes de cualquier salida
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Responder preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    echo "Preflight OK";
    exit;
}

include "conexion.php";

// Leer JSON del body
$info = json_decode(file_get_contents("php://input"), true);
$nombres = $info["nombres"] ?? null;
$apellidos = $info["apellidos"] ?? null;
$matricula = $info["matricula"] ?? null;

// Validar datos
if ($nombres && $apellidos && is_numeric($matricula)) {
    $stmt = $conexion->prepare("INSERT INTO alumnos (Nombres, Apellidos, Matrícula) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nombres, $apellidos, $matricula);
    $ok = $stmt->execute();
    $stmt->close();

    echo json_encode(["estado" => $ok ? "Usuario creado" : "Error en inserción"]);
} else {
    echo json_encode(["estado" => "Faltan datos"]);
}
?>
