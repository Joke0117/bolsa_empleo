<?php
session_start();

// 1. Validar sesión básica
if (!isset($_SESSION["RUTA_RAIZ"]) || !isset($_SESSION['codigo_usuario'])) {
    header('Content-Type: application/json');
    echo json_encode(["resultado" => 0, "mensaje" => "Sesión inválida o no autorizado."]);
    exit;
}

// 2. Verificar clase API
if (!file_exists($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php")) {
    header('Content-Type: application/json');
    echo json_encode(["resultado" => 0, "mensaje" => "Error interno: No se encuentra la clase API."]);
    exit;
}
require_once($_SESSION["RUTA_RAIZ"] . "/php/apiWebinca.class.php");

$api = new apiWebinca();
header('Content-Type: application/json');

// 3. Validar datos requeridos (POST para procesar acciones)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo_postulacion'])) {

    $codigo_postulacion = $_POST['codigo_postulacion'];
    $usuario_sistema = $_SESSION['codigo_usuario'];

    /**
     * PASO A: Obtener los detalles de la postulación desde la API
     * Necesitamos: correo empresa, nombre vacante, nombre egresado y codigo_empresa.
     */
    $urlDetalle = "empleo/postulaciones/" . urlencode($codigo_postulacion) . "/detalles_reporte"; 
    $responseDetalle = $api->sendRequest($urlDetalle, "GET", array());

    if ($responseDetalle && $responseDetalle["http_code"] == 200) {
        $dataPostulacion = is_string($responseDetalle["body"]) ? json_decode($responseDetalle["body"], true) : $responseDetalle["body"];
        $info = $dataPostulacion['data'] ?? null;

        if (!$info) {
            echo json_encode(["resultado" => 0, "mensaje" => "No se encontró información detallada de la postulación."]);
            exit;
        }

        /**
         * PASO B: Crear la notificación genérica en la API
         * Usamos los datos obtenidos para alimentar tu tabla tbl_empleo_notificaciones
         */
        $urlNotif = "empleo/notificaciones/crear";
        $postfields = [
            'codigo_receptor'   => $info['codigo_empresa'],
            'tipo_receptor'     => 'Empresa',
            'tipo_entidad'      => 'Postulacion',
            'codigo_referencia' => $codigo_postulacion,
            'titulo'            => "Nuevo Reporte de Candidato",
            'mensaje'           => "Se ha remitido el perfil de " . $info['nombre_egresado'] . " para la vacante: " . $info['titulo_vacante'],
            'url_accion'        => "modulos/empresas/vacantes/detalle_postulacion.php?id=" . $codigo_postulacion,
            'usuario_sistema'   => $usuario_sistema
        ];

        $responseNotif = $api->sendRequest($urlNotif, "POST", $postfields);

        /**
         * PASO C: Disparar el envío del correo (Endpoint de Email)
         */
        $urlEmail = "sistema/notificaciones/enviar-email";
        $emailData = [
            'destinatario' => $info['email_contacto'],
            'asunto'       => "Reporte de Candidato - Portal de Empleo",
            'cuerpo'       => $postfields['mensaje'],
            'adjunto_id'   => $codigo_postulacion // ID para que la API genere el PDF del reporte
        ];
        $api->sendRequest($urlEmail, "POST", $emailData);

        $api->close();

        // Respuesta final exitosa
        echo json_encode([
            "resultado" => 1,
            "mensaje" => "Reporte procesado con éxito. Notificación enviada a la empresa y correo en cola."
        ]);

    } else {
        $httpCode = $responseDetalle["http_code"] ?? 'N/A';
        echo json_encode([
            "resultado" => 0, 
            "mensaje" => "Error al obtener datos de la postulación (HTTP $httpCode)."
        ]);
    }

} else {
    echo json_encode([
        "resultado" => 0, 
        "mensaje" => "Método no permitido o falta código de postulación."
    ]);
}
?>