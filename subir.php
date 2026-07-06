<?php

require_once "GestorArchivos.php";

// Crear objeto
$gestor = new GestorArchivos();

if (isset($_FILES["archivo"])) {

    $mensaje = $gestor->subir($_FILES["archivo"]);

} else {

    $mensaje = "No se seleccionó ningún archivo.";
}

// Redirigir al inicio con un mensaje
header("Location: index.php?mensaje=" . urlencode($mensaje));
exit;