<?php
session_start();

// 1. SEGURIDAD: Solo usuarios logueados
if (!isset($_SESSION['codigo_usuario'])) {
    die("Acceso denegado.");
}

// 2. RECIBIR LA RUTA DEL ARCHIVO
$rutaRelativa = $_GET['ruta'] ?? '';

// Evitar hackeos (Directory Traversal)
if (strpos($rutaRelativa, '..') !== false) {
    die("Ruta inválida.");
}

// 3. DEFINIR LA RUTA REAL EN EL DISCO
// Estamos en: modulos/egresados/portal_empleo/Empleo/ajax/
// Bajamos 5 niveles para llegar a la raíz y entrar a storage
$rutaBase = __DIR__ . '/../../../../../storage/app/public/';
$rutaCompleta = realpath($rutaBase . $rutaRelativa);

// 4. VERIFICAR Y MOSTRAR
if ($rutaCompleta && file_exists($rutaCompleta) && strpos($rutaCompleta, realpath($rutaBase)) === 0) {
    
    // Detectar tipo de archivo (PDF, JPG, PNG)
    $ext = strtolower(pathinfo($rutaCompleta, PATHINFO_EXTENSION));
    
    switch ($ext) {
        case 'pdf': $mime = 'application/pdf'; break;
        case 'jpg': $mime = 'image/jpeg'; break;
        case 'png': $mime = 'image/png'; break;
        default: $mime = 'application/octet-stream';
    }

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($rutaCompleta));
    
    // Leemos el archivo y lo enviamos al navegador
    readfile($rutaCompleta);
    exit;
} else {
    // Si no existe, mostramos una imagen o texto de error
    header("HTTP/1.0 404 Not Found");
    echo "El documento no existe en el servidor física: " . $rutaBase . $rutaRelativa;
}
?>