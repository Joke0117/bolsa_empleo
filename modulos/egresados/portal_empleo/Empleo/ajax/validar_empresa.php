<?php
session_start();

// Encabezado JSON para evitar errores de interpretación
header('Content-Type: application/json');

if (!isset($_SESSION["codigo_usuario"]) || !isset($_SESSION["RUTA_RAIZ"])) {
    echo json_encode(['resultado' => 0, 'message' => 'Sesión expirada o configuración no encontrada']);
    exit;
}

if (!file_exists($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php")) {
    echo json_encode(['resultado' => 0, 'message' => 'Clase API no encontrada']);
    exit;
}

require_once($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php");
$api = new apiWebinca();

$url = "admin/empresas/validar";
$datos = $_POST;
$datos['usuario_sistema'] = $_SESSION["codigo_usuario"];

$response = $api->sendRequest($url, "POST", $datos);
$api->close();

if ($response && isset($response['body'])) {
    $body = $response['body'];

    // LA SOLUCIÓN:
    // Si el body ya es un array (porque la clase API lo decodificó), lo volvemos a codificar.
    if (is_array($body) || is_object($body)) {
        echo json_encode($body);
    } else {
        // Si es texto (string JSON), lo imprimimos tal cual.
        echo $body;
    }
} else {
    // Si la API no respondió nada coherente
    echo json_encode([
        'resultado' => 0, 
        'message' => 'Error de comunicación con el API',
        'debug' => $response // Opcional: para ver qué llegó
    ]);
}
?>