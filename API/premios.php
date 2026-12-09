<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/verificar_sesion.php';

$archivoJson = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'premios.json';
$premios = [];

if (is_file($archivoJson)) {
    $datos = json_decode(file_get_contents($archivoJson), true);
    if (is_array($datos)) {
        $premios = $datos;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode($premios, JSON_UNESCAPED_UNICODE);
    exit;
}

// El registro permite que el formulario del panel alimente la lista de premios.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = [];
    }

    $nombre = trim((string)($input['nombre_premio'] ?? $_POST['nombre_premio'] ?? ''));
    $descripcion = trim((string)($input['descripcion'] ?? $_POST['descripcion'] ?? ''));
    if ($nombre === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'El nombre del premio es obligatorio.']);
        exit;
    }

    $ids = array_map(static fn($premio) => (int)($premio['id'] ?? 0), $premios);
    $nuevoPremio = [
        'id' => empty($ids) ? 1 : max($ids) + 1,
        'nombre_premio' => $nombre,
        'descripcion' => $descripcion,
        'estado' => 'disponible'
    ];
    $premios[] = $nuevoPremio;

    $contenido = json_encode($premios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($contenido === false || file_put_contents($archivoJson, $contenido . PHP_EOL, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'No fue posible guardar el premio.']);
        exit;
    }

    http_response_code(201);
    echo json_encode(['status' => 'success', 'message' => 'Premio registrado correctamente.', 'data' => $nuevoPremio], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Use GET o POST.']);
