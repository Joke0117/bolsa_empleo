<?php
/**
 * AJAX PROXY: Listar Empresas Pendientes
 * Solución al error "Array"
 */
session_start();

// Validar sesión
if (!isset($_SESSION["codigo_usuario"])) {
    echo json_encode(['resultado' => 0, 'message' => 'Sesión expirada']);
    exit;
}

require_once($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php");
$api = new apiWebinca();

// Ruta en Laravel
$url = "admin/empresas/pendientes"; 

$response = $api->sendRequest($url, "GET", []);

// --- CORRECCIÓN CLAVE ---
if (is_array($response)) {
    // Si 'body' existe y ya es un array/objeto, lo codificamos a JSON string
    if (isset($response['body'])) {
        echo is_string($response['body']) ? $response['body'] : json_encode($response['body']);
    } else {
        // Si no tiene body, devolvemos todo el array codificado
        echo json_encode($response);
    }
} else {
    // Si no es array (es string), lo imprimimos directo
    echo $response;
}
?>