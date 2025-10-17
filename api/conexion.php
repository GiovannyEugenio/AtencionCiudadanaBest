<?php
header("Content-Type: application/json; charset=UTF-8");

// --- DATOS DE CONEXIÓN HOSTINGER ---
$servidor = "localhost";
$nombre_db = "u455301875_atencionc";
$usuario_db = "u455301875_adminatencion";
$password_db = '3He$M1UYW?'; // Con comillas simples

// --- CÓDIGO DE CONEXIÓN PARA MYSQL ---
$conexion_str = "mysql:host=$servidor;dbname=$nombre_db;charset=utf8mb4";

try {
    $conexion = new PDO($conexion_str, $usuario_db, $password_db);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si la conexión falla, se envía un error genérico.
    http_response_code(500);
    echo json_encode(["error" => "No se pudo conectar a la base de datos."]);
    exit();
}
?>