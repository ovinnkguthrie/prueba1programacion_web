<?php
session_start();

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';
$respuestaCaptcha = $_POST['captcha'] ?? '';
$resultadoCaptcha = $_SESSION['captcha'] ?? null;

// Cada CAPTCHA se puede usar una sola vez.
unset($_SESSION['captcha']);

if ($resultadoCaptcha !== null && $respuestaCaptcha !== '' && (int)$respuestaCaptcha === (int)$resultadoCaptcha && $usuario === 'userupla' && $password === 'upla123') {
    session_regenerate_id(true);
    $_SESSION['usuario'] = $usuario;
    $_SESSION['api_usuario'] = $usuario;
    $_SESSION['id'] = rand(1, 5000);
    header('Location: panel.php');
    exit;
}

header('Location: index.php?error=1');
exit;
