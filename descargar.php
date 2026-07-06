<?php

require_once "GestorArchivos.php";

// Crear el objeto gestor
$gestor = new GestorArchivos();

// Verificar que se recibió un archivo
if (!isset($_GET["archivo"])) {

    exit("No se especificó ningún archivo.");

}

// Evitar ataques Path Traversal
$nombreArchivo = basename($_GET["archivo"]);

// Ruta completa del archivo
$ruta = $gestor->getDirectorio() . $nombreArchivo;

// Verificar que el archivo exista
if (!file_exists($ruta)) {

    exit("El archivo no existe.");

}

// Obtener la extensión del archivo
$extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));

// Definir el tipo MIME para la descarga
switch ($extension) {

    case "pdf":
        $tipo = "application/pdf";
        break;

    case "jpg":
    case "jpeg":
        $tipo = "image/jpeg";
        break;

    case "png":
        $tipo = "image/png";
        break;

    default:
        $tipo = "application/octet-stream";

}

// Enviar las cabeceras necesarias para descargar el archivo
header("Content-Description: File Transfer");
header("Content-Type: " . $tipo);
header("Content-Disposition: attachment; filename=\"" . basename($ruta) . "\"");
header("Content-Length: " . filesize($ruta));
header("Cache-Control: no-cache");
header("Pragma: public");

// Enviar el archivo al navegador
readfile($ruta);

exit;