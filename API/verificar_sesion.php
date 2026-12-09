<?php
session_start();

if (!isset($_SESSION['api_usuario'])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "Acceso denegado. Debe iniciar sesión."
    ]);
    exit;
}
?>
