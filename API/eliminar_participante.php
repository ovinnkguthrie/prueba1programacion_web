<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/verificar_sesion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Método no permitido. Use GET."]);
    exit;
}

$id = $_GET['id'] ?? null;

if (!is_numeric($id) || (int)$id < 1) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Se requiere el parámetro ID en la URL."]);
    exit;
}

$archivoJson = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'participantes.json';
$participantes = file_exists($archivoJson) 
    ? json_decode(file_get_contents($archivoJson), true) ?? [] 
    : [];

$inicialCount = count($participantes);
$participantes = array_values(array_filter($participantes, function($p) use ($id) {
    return (int)$p['id'] !== (int)$id;
}));

if (count($participantes) < $inicialCount) {
    $contenido = json_encode($participantes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($contenido === false || file_put_contents($archivoJson, $contenido . PHP_EOL, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "No fue posible guardar los cambios."]);
        exit;
    }
    echo json_encode(["status" => "success", "message" => "Participante eliminado correctamente."]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Participante no encontrado."]);
}
?>
