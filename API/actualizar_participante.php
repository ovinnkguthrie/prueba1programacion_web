<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/verificar_sesion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Método no permitido. Use POST."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? $_POST['id'] ?? null;
$nombre = trim((string)($input['nombre'] ?? $_POST['nombre'] ?? ''));
$apellido = trim((string)($input['apellido'] ?? $_POST['apellido'] ?? ''));
$numeroRifa = $input['numero_rifa'] ?? $_POST['numero_rifa'] ?? null;

if (!is_numeric($id) || (int)$id < 1) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Se requiere el ID del participante."]);
    exit;
}

$numeroRifaValidado = $numeroRifa === null ? null : filter_var($numeroRifa, FILTER_VALIDATE_INT);
if ($numeroRifa !== null && ($numeroRifaValidado === false || $numeroRifaValidado < 1)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "numero_rifa debe ser un entero positivo."]);
    exit;
}

if ($nombre === '' && $apellido === '' && $numeroRifa === null) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Indique al menos un campo para actualizar."]);
    exit;
}

$archivoJson = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'participantes.json';
$participantes = file_exists($archivoJson) 
    ? json_decode(file_get_contents($archivoJson), true) ?? [] 
    : [];

$encontrado = false;

foreach ($participantes as &$p) {
    if ((int)$p['id'] === (int)$id) {
        if ($nombre !== '') $p['nombre'] = $nombre;
        if ($apellido !== '') $p['apellido'] = $apellido;
        if ($numeroRifaValidado !== null) $p['numero_rifa'] = $numeroRifaValidado;
        $encontrado = true;
        break;
    }
}
unset($p);

if ($encontrado) {
    $contenido = json_encode($participantes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($contenido === false || file_put_contents($archivoJson, $contenido . PHP_EOL, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "No fue posible guardar los cambios."]);
        exit;
    }
    echo json_encode(["status" => "success", "message" => "Participante actualizado correctamente."]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Participante no encontrado."]);
}
?>
