<?php

// Configurar la zona horaria de Ecuador
date_default_timezone_set('America/Guayaquil');

class GestorArchivos
{
    // Carpeta donde se almacenan los archivos
    private $directorio;

    // Archivo que almacena la información de los archivos
    private $registro;

    // Extensiones permitidas
    private $extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png'];

    // Tipos MIME permitidos
    private $mimesPermitidos = [
        'application/pdf',
        'image/jpeg',
        'image/png'
    ];

    // Tamaño máximo permitido (5 MB)
    private $tamanoMaximo = 5 * 1024 * 1024;

    public function __construct($directorio = "uploads/")
    {
        $this->directorio = $directorio;
        $this->registro = $this->directorio . "registro.json";

        // Crear la carpeta uploads si no existe
        if (!is_dir($this->directorio)) {
            mkdir($this->directorio, 0777, true);
        }

        // Crear el archivo registro.json si no existe
        if (!file_exists($this->registro)) {
            file_put_contents($this->registro, json_encode([], JSON_PRETTY_PRINT));
        }
    }

    // Subir un archivo
    public function subir($archivo)
    {
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return "Error al subir el archivo.";
        }

        // Validar tamaño
        if ($archivo['size'] > $this->tamanoMaximo) {
            return "El archivo supera el tamaño máximo permitido (5 MB).";
        }

        // Obtener la extensión del archivo
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

        // Validar la extensión
        if (!in_array($extension, $this->extensionesPermitidas)) {
            return "Tipo de archivo no permitido.";
        }

        // Validar el tipo MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $archivo['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $this->mimesPermitidos)) {
            return "El tipo MIME no es válido.";
        }

        // Generar un nombre único para evitar archivos duplicados
        $nuevoNombre = uniqid("archivo_", true) . "." . $extension;

        $rutaDestino = $this->directorio . $nuevoNombre;

        if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {

            // Leer el registro actual
            $registros = json_decode(file_get_contents($this->registro), true);

            if (!is_array($registros)) {
                $registros = [];
            }

            // Guardar la información del archivo
            $registros[] = [
                "nombre_original" => $archivo['name'],
                "nombre_guardado" => $nuevoNombre,
                "tamano" => round($archivo['size'] / 1024, 2) . " KB",
                "fecha_subida" => date("d/m/Y H:i:s")
            ];

            // Actualizar el archivo registro.json
            file_put_contents(
                $this->registro,
                json_encode($registros, JSON_PRETTY_PRINT)
            );

            return "Archivo subido correctamente.";
        }

        return "No fue posible guardar el archivo.";
    }

    // Obtener la lista de archivos registrados
    public function listar()
    {
        $registros = json_decode(file_get_contents($this->registro), true);

        if (!is_array($registros)) {
            return [];
        }

        return $registros;
    }

    // Eliminar un archivo y su registro
    public function eliminar($nombreArchivo)
    {
        // Evita ataques Path Traversal
        $nombreArchivo = basename($nombreArchivo);

        $ruta = $this->directorio . $nombreArchivo;

        if (!file_exists($ruta)) {
            return false;
        }

        // Eliminar el archivo físico
        unlink($ruta);

        // Leer el registro actual
        $registros = json_decode(file_get_contents($this->registro), true);

        $nuevoRegistro = [];

        foreach ($registros as $registro) {

            if ($registro["nombre_guardado"] !== $nombreArchivo) {
                $nuevoRegistro[] = $registro;
            }
        }

        // Guardar nuevamente el registro sin el archivo eliminado
        file_put_contents(
            $this->registro,
            json_encode($nuevoRegistro, JSON_PRETTY_PRINT)
        );

        return true;
    }

    // Obtener la ruta del directorio
    public function getDirectorio()
    {
        return $this->directorio;
    }
}