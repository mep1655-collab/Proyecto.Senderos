<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

$host = "127.0.0.1";
$user = "ecosenderos_user";   // tu usuario MySQL
$pass = "Walter.-25";         // tu contraseña MySQL
$db   = "ecosenderos";        // nombre de la base de datos

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["ok" => false, "msg" => "Error de conexión con la base de datos"]);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["ok" => false, "msg" => "Campos incompletos"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["ok" => false, "msg" => "Usuario no encontrado"]);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    echo json_encode(["ok" => false, "msg" => "Contraseña incorrecta"]);
    exit;
}

// ✅ Guardar datos en la sesión
$_SESSION['usuario_id'] = $user['id'];
$_SESSION['usuario_nombre'] = $user['nombre'];
$_SESSION['usuario_email'] = $user['email'];

// ✅ Respuesta JSON para login.js
echo json_encode([
    "ok" => true,
    "nombre" => $user['nombre'],
    "msg" => "Inicio de sesión exitoso"
]);

$stmt->close();
$conn->close();
?>