<?php

require_once "GestorArchivos.php";

// Crear el objeto gestor
$gestor = new GestorArchivos();

// Verificar que se recibió el nombre del archivo
if (isset($_GET["archivo"])) {

    // Intentar eliminar el archivo
    if ($gestor->eliminar($_GET["archivo"])) {

        $mensaje = "Archivo eliminado correctamente.";

    } else {

        $mensaje = "No fue posible eliminar el archivo.";

    }

} else {

    $mensaje = "No se especificó ningún archivo.";

}

// Regresar al inicio mostrando el mensaje
header("Location: index.php?mensaje=" . urlencode($mensaje));

exit;