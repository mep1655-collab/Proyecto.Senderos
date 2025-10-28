<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    echo json_encode(["ok" => true, "nombre" => $_SESSION['usuario_nombre']]);
} else {
    echo json_encode(["ok" => false]);
}
?>