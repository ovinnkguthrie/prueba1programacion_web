<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/verificar_sesion.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$archivoJson = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'participantes.json';
$participantes = [];

if (is_file($archivoJson)) {
    $datos = json_decode(file_get_contents($archivoJson), true);
    if (is_array($datos)) {
        $participantes = $datos;
    }
}

if ($metodo === 'GET') {
    echo json_encode($participantes, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($metodo !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Use GET o POST.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = [];
}

$nombre = trim((string)($input['nombre'] ?? $_POST['nombre'] ?? ''));
$apellido = trim((string)($input['apellido'] ?? $_POST['apellido'] ?? ''));
$numeroRifaRaw = $input['numero_rifa'] ?? $_POST['numero_rifa'] ?? null;
$numeroRifa = filter_var($numeroRifaRaw, FILTER_VALIDATE_INT);

if ($nombre === '' || $apellido === '' || $numeroRifa === false || $numeroRifa === null || $numeroRifa < 1) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Campos obligatorios: nombre, apellido y numero_rifa (entero positivo).']);
    exit;
}

$ids = array_map(static fn($participante) => (int)($participante['id'] ?? 0), $participantes);
$nuevoParticipante = [
    'id' => empty($ids) ? 1 : max($ids) + 1,
    'nombre' => $nombre,
    'apellido' => $apellido,
    'numero_rifa' => $numeroRifa
];

// Estos datos adicionales los usa el formulario web; la API acepta al menos los campos exigidos.
foreach (['dni', 'comprobante'] as $campo) {
    if (isset($input[$campo]) || isset($_POST[$campo])) {
        $nuevoParticipante[$campo] = trim((string)($input[$campo] ?? $_POST[$campo]));
    }
}

$participantes[] = $nuevoParticipante;
$contenido = json_encode($participantes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
if ($contenido === false || file_put_contents($archivoJson, $contenido . PHP_EOL, LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'No fue posible guardar el participante.']);
    exit;
}

http_response_code(201);
echo json_encode([
    'status' => 'success',
    'message' => 'Participante registrado correctamente.',
    'data' => $nuevoParticipante
], JSON_UNESCAPED_UNICODE);
