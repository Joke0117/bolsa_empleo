<?php
session_start();

// 1. Validar sesión básica
if (!isset($_SESSION["RUTA_RAIZ"]) || !isset($_SESSION['codigo_usuario'])) {
    header('Content-Type: application/json');
    echo json_encode(["resultado" => 0, "mensaje" => "Sesión inválida o no autorizado."]);
    exit;
}

// 2. Validar existencia de la API
if (!file_exists($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php")) {
    header('Content-Type: application/json');
    echo json_encode(["resultado" => 0, "mensaje" => "Error interno: No se encuentra la clase API."]);
    exit;
}

require_once($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php");

$api = new apiWebinca();
$postfields = array();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // ============================================================
    // 🔥 CORRECCIÓN: USAR EL ID DE LA SESIÓN O DEL GET
    // ============================================================
    
    // El JS envía 'codigo_empresa', pero por seguridad validamos contra la sesión
    $codigoEmpresaSolicitado = $_GET['codigo_empresa'] ?? 0;
    $codigoEmpresaSesion = $_SESSION['codigo_origen'] ?? 0;

    // Si estamos en modo emulación o producción, deben coincidir
    if ($codigoEmpresaSolicitado != $codigoEmpresaSesion) {
        // Opcional: Si eres admin (tipo 1) podrías permitir ver cualquier empresa,
        // pero para el flujo normal, forzamos el de la sesión.
        $codigoEmpresaFinal = $codigoEmpresaSesion;
    } else {
        $codigoEmpresaFinal = $codigoEmpresaSolicitado;
    }

    if ($codigoEmpresaFinal == 0) {
        echo json_encode(["resultado" => 0, "mensaje" => "No se identificó la empresa en la sesión."]);
        exit;
    }
    // ============================================================

    // Endpoint en Laravel
    $urlApi = "empresa/dashboard"; 
    $requestType = "GET";

    // Enviamos el ID dinámico a Laravel
    $queryString = http_build_query(['codigo_empresa' => $codigoEmpresaFinal]);

    $response = $api->sendRequest($urlApi . "?" . $queryString, $requestType, $postfields);
    $api->close();

    // (El resto del código de respuesta queda igual, solo procesamos la salida)
    if ($response && isset($response["http_code"])) {
        $httpCode = $response["http_code"];
        $rawBody = $response["body"] ?? null;
        
        $jsonBody = null;
        if (is_string($rawBody)) {
            $jsonBody = json_decode($rawBody, true);
        } elseif (is_array($rawBody)) {
            $jsonBody = $rawBody;
        }

        if ($httpCode == 200 && isset($jsonBody["data"])) {
            echo json_encode([
                "resultado" => 1,
                "mensaje" => "Dashboard cargado correctamente",
                "data" => $jsonBody["data"]
            ]);
        } else {
            $msgLaravel = $jsonBody["message"] ?? "Error desconocido";
            echo json_encode([
                "resultado" => 0,
                "mensaje" => "Error API ({$httpCode}): " . $msgLaravel,
                "debug" => $jsonBody
            ]);
        }
    } else {
        echo json_encode(["resultado" => 0, "mensaje" => "No se recibió respuesta de la API."]);
    }
} else {
    echo json_encode(["resultado" => 0, "mensaje" => "Método no permitido."]);
}
?>
