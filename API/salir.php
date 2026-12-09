<?php
header("Content-Type: application/json; charset=UTF-8");
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Metodo no permitido. Use GET."]);
    exit;
}

unset($_SESSION['api_usuario']);

if (empty($_SESSION) && ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}

if (empty($_SESSION)) {
    session_destroy();
}

echo json_encode([
    "status" => "success",
    "message" => "Sesión cerrada correctamente"
]);
?>
