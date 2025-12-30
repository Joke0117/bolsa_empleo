<?php
session_start();

if (!isset($_SESSION["RUTA_RAIZ"]) || !isset($_SESSION['codigo_usuario'])) {
    header('Content-Type: application/json');
    echo json_encode(["resultado" => 0, "mensaje" => "Configuración inicial no encontrada."]);
    exit;
}

if (!file_exists($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php")) {
    header('Content-Type: application/json');
    echo json_encode(["resultado" => 0, "mensaje" => "Error interno: No se encuentra la clase API."]);
    exit;
}

require_once($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php");

$api = new apiWebinca();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $urlApi = "empresa/registro"; 
    $requestType = "POST";
    $postfields = $_POST;

    if (!isset($postfields['usuario_sistema']) && isset($_SESSION['codigo_usuario'])) {
         $postfields['usuario_sistema'] = $_SESSION['codigo_usuario'];
    }
    
    if (isset($postfields['politica_tratamiento_aceptada']) && $postfields['politica_tratamiento_aceptada'] === 'on') {
        $postfields['politica_tratamiento_aceptada'] = '1';
    } else if (!isset($postfields['politica_tratamiento_aceptada'])){
         $postfields['politica_tratamiento_aceptada'] = '0';
    }

    $response = $api->sendRequest($urlApi, $requestType, $postfields);
    $api->close();

    if ($response && isset($response["http_code"])) {
        if ($response["http_code"] == 201) {
            echo json_encode([
                "resultado" => 1,
                "mensaje" => $response["body"]["message"] ?? "Empresa registrada exitosamente.",
                "data" => $response["body"]["data"] ?? null
            ]);
        } else {
            $httpCode = $response["http_code"];
            $rawBody = $response["body"] ?? null;
            $jsonBody = null;
            
            if (is_string($rawBody)) { 
                $jsonBody = json_decode($rawBody, true); 
            } elseif (is_array($rawBody)) { 
                $jsonBody = $rawBody; 
            }

            $errorMessage = "Error API ({$httpCode}): ";
            if ($jsonBody && isset($jsonBody["message"])) {
                $errorMessage .= $jsonBody["message"];
            } else {
                $errorMessage .= "Error desconocido al registrar.";
            }

            $finalResponse = [
                "resultado" => 0,
                "mensaje" => $errorMessage,
                "respuesta_api_cruda" => $rawBody
            ];

            if ($jsonBody && isset($jsonBody["errors"])) {
                 $finalResponse["detalles_validacion"] = $jsonBody["errors"];
            }

            echo json_encode($finalResponse);
        }
    } else {
        echo json_encode(["resultado" => 0, "mensaje" => "No se recibió respuesta de la API al intentar registrar."]);
    }

} else {
     echo json_encode(["resultado" => 0, "mensaje" => "Método no permitido."]);
}
?>