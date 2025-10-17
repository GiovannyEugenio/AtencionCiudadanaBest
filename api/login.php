<?php
session_start();

// Incluimos la conexión (que ahora también activa el log de errores)
include 'conexion.php';

// Si $conexion no se creó en el archivo anterior, algo falló.
if (!isset($conexion)) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error crítico: no se pudo establecer la conexión con la base de datos."]);
    exit();
}

// Leemos los datos JSON que nos envía JavaScript
$data = json_decode(file_get_contents("php://input"));

// Verificamos que los datos se recibieron correctamente
if (!$data || !isset($data->username) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Datos incompletos."]);
    exit();
}

$usuario_form = $data->username;
$password_form = $data->password;

try {
    // Preparamos la consulta
    $stmt = $conexion->prepare("SELECT id, password, nombre_completo FROM usuarios WHERE usuario = :usuario");
    $stmt->execute([':usuario' => $usuario_form]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password_form, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['user_name'] = $admin['nombre_completo'];
        echo json_encode(["success" => true, "message" => "Inicio de sesión exitoso."]);
    } else {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Usuario o contraseña incorrectos."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error de base de datos: " . $e->getMessage()]);
}

$conexion = null;
?>