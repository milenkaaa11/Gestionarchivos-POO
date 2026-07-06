<?php

require_once "GestorArchivos.php";

// Crear el objeto gestor de archivos
$gestor = new GestorArchivos();

// Obtener la lista de archivos registrados
$archivos = $gestor->listar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <!-- Permite adaptar la página a dispositivos móviles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestor de Archivos</title>

    <link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

    <h1>Sistema de Gestión de Archivos</h1>

</header>

<nav>

    <p>Programación Web - PHP Orientado a Objetos</p>

</nav>

<section>

    <h2>Subir Archivo</h2>

    <!-- Formulario para subir archivos -->
    <form action="subir.php" method="POST" enctype="multipart/form-data">

        <input
            type="file"
            name="archivo"
            accept=".pdf,.jpg,.jpeg,.png"
            required>

        <button type="submit">

            Subir Archivo

        </button>

    </form>

    <!-- Mostrar mensajes del sistema -->
    <?php

    if (isset($_GET["mensaje"])) {

        echo "<strong>" . htmlspecialchars($_GET["mensaje"]) . "</strong>";

    }

    ?>

</section>

<section>

    <h2>Archivos Registrados</h2>

    <!-- Contenedor para hacer la tabla responsiva -->
    <div class="tabla-responsive">

        <table>

            <thead>

                <tr>

                    <th>Nombre</th>
                    <th>Tamaño</th>
                    <th>Fecha de subida</th>
                    <th>Descargar</th>
                    <th>Eliminar</th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($archivos)): ?>

                    <?php foreach ($archivos as $archivo): ?>

                        <tr>

                            <td>

                                <?php echo htmlspecialchars($archivo["nombre_original"]); ?>

                            </td>

                            <td>

                                <?php echo $archivo["tamano"]; ?>

                            </td>

                            <td>

                                <?php echo $archivo["fecha_subida"]; ?>

                            </td>

                            <td>

                                <a href="descargar.php?archivo=<?php echo urlencode($archivo["nombre_guardado"]); ?>">

                                    Descargar

                                </a>

                            </td>

                            <td>

                                <!-- Confirmación antes de eliminar -->
                                <a
                                    href="eliminar.php?archivo=<?php echo urlencode($archivo["nombre_guardado"]); ?>"
                                    onclick="return confirm('¿Está seguro de eliminar este archivo?');">

                                    Eliminar

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5">

                            No existen archivos registrados.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<footer>

    <p>

        © 2026 - Sistema de Gestión de Archivos desarrollado en PHP con Programación Orientada a Objetos.

    </p>

</footer>

</body>

</html>