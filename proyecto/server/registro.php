<?php
header('Content-Type: application/json; charset=utf-8');

/* === CONFIGURACIÓN DE CONEXIÓN A LA BASE DE DATOS === */
$host = "127.0.0.1";
$port = "3306";
$user = "ecosenderos_user";       // si creaste este usuario
$pass = "Walter.-25";   // la contraseña que elegiste
$db   = "ecosenderos";

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["ok" => false, "msg" => "Error de conexión con la base de datos"]);
    exit;
}

/* === VALIDAR DATOS DEL FORMULARIO === */
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($nombre) || empty($email) || empty($password)) {
    echo json_encode(["ok" => false, "msg" => "Campos incompletos"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["ok" => false, "msg" => "Correo electrónico no válido"]);
    exit;
}

/* === EVITAR DUPLICADOS === */
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["ok" => false, "msg" => "Este correo ya está registrado"]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

/* === INSERTAR NUEVO USUARIO === */
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $email, $hash);

if ($stmt->execute()) {
    echo json_encode(["ok" => true, "msg" => "Usuario registrado correctamente"]);
} else {
    echo json_encode(["ok" => false, "msg" => "Error al guardar el usuario"]);
}

$stmt->close();
$conn->close();
?>
